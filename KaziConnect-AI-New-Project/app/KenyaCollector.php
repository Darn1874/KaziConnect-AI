
<?php

final class KenyaCollector
{
    private const GAA_URL = 'https://www.gaa.go.ke/job-adverts';

    /**
     * Discover GAA advertisements.
     */
    public static function previewGAA(): array
    {
        $html = self::fetchPage(self::GAA_URL);

        if (!$html) {
            throw new RuntimeException(
                'Unable to retrieve the GAA job advertisements page.'
            );
        }

        libxml_use_internal_errors(true);

        $dom = new DOMDocument();

        if (!$dom->loadHTML($html, LIBXML_NONET)) {
            throw new RuntimeException(
                'Unable to parse the GAA page HTML.'
            );
        }

        $xpath = new DOMXPath($dom);
        $rows = $xpath->query('//table//tr');

        $advertisements = [];

        if (!$rows) {
            return [];
        }

        foreach ($rows as $row) {

            $cells = $xpath->query('./th | ./td', $row);

            if (!$cells || $cells->length < 4) {
                continue;
            }

            $title = self::clean($cells->item(0)->textContent);
            $agency = self::clean($cells->item(2)->textContent);
            $submissionDate = self::clean($cells->item(3)->textContent);

            $links = $xpath->query('.//a[@href]', $row);
            $pdfUrl = '';

            foreach ($links as $link) {

                $href = trim($link->getAttribute('href'));

                $absoluteUrl = self::absoluteUrl(
                    self::GAA_URL,
                    $href
                );

                if (
                    $absoluteUrl &&
                    preg_match('/\.pdf(?:\?|$)/i', $absoluteUrl)
                ) {
                    $pdfUrl = $absoluteUrl;
                    break;
                }
            }

            if (!$title || !$pdfUrl || !$agency) {
                continue;
            }

            $advertisements[] = [
                'title' => $title,
                'company' => $agency,
                'submission_date' => $submissionDate,
                'pdf_url' => $pdfUrl,
                'source_url' => self::GAA_URL,
                'country' => 'Kenya'
            ];
        }

        usort($advertisements, function ($a, $b) {

            $dateA = self::parseSubmissionDate(
                $a['submission_date']
            );

            $dateB = self::parseSubmissionDate(
                $b['submission_date']
            );

            return $dateB <=> $dateA;
        });

        return array_slice($advertisements, 0, 25);
    }

    /**
     * Discover, download and save GAA advertisements.
     *
     * Requires app/bootstrap.php to be loaded first.
     */
    public static function collectGAA(): array
    {
        $pdo = Database::conn();

        $advertisements = self::previewGAA();

        $result = [
            'discovered' => count($advertisements),
            'inserted' => 0,
            'duplicates' => 0,
            'failed' => 0,
            'errors' => []
        ];

        $check = $pdo->prepare("
            SELECT id
            FROM vacancies
            WHERE content_hash = ?
            LIMIT 1
        ");

        $insert = $pdo->prepare("
            INSERT IGNORE INTO vacancies (
                title,
                company,
                country,
                description,
                application_url,
                source_url,
                source_name,
                source_pdf_path,
                status,
                trust_status,
                content_hash
            ) VALUES (
                ?, ?, ?, ?, ?, ?, ?, ?, 'pending',
                'unreviewed', ?
            )
        ");

        foreach ($advertisements as $advertisement) {

            try {

                // Create a unique identifier for this advertisement.
                $contentHash = hash(
                    'sha256',
                    'gaa|' . strtolower($advertisement['pdf_url'])
                );

                // Skip advertisements already in the database.
                $check->execute([$contentHash]);

                if ($check->fetch()) {
                    $result['duplicates']++;
                    continue;
                }

                // Download the original advertisement PDF.
                $pdfPath = self::downloadGAAPdf(
                    $advertisement['pdf_url']
                );

                if (!$pdfPath) {
                    throw new RuntimeException(
                        'PDF download did not return a file path.'
                    );
                }

                // Store the advertisement in the vacancies table.
                $description =
                    "Official Government Advertising Agency job advertisement.\n\n" .
                    "Recruiting organisation: " .
                    $advertisement['company'] . "\n\n" .
                    "The original job advertisement is available in the attached PDF. " .
                    "Please open the advertisement to review job requirements, " .
                    "application instructions and the actual application deadline.\n\n" .
                    "GAA listing date: " .
                    $advertisement['submission_date'];

                $insert->execute([
                    $advertisement['title'],
                    $advertisement['company'],
                    'Kenya',
                    $description,
                    $advertisement['pdf_url'],
                    $advertisement['source_url'],
                    'Government Advertising Agency',
                    $pdfPath,
                    $contentHash
                ]);

                if ($insert->rowCount() > 0) {
                    $result['inserted']++;
                } else {
                    $result['duplicates']++;
                }

            } catch (Throwable $e) {

                $result['failed']++;

                $result['errors'][] = [
                    'title' => $advertisement['title'],
                    'error' => $e->getMessage()
                ];
            }
        }

        return $result;
    }

    /**
     * Retrieve a page using a limited HTTP request.
     */
    private static function fetchPage(string $url): string|false
    {
        $context = stream_context_create([
            'http' => [
                'timeout' => 30,
                'user_agent' => 'KaziConnectAI/1.0',
                'follow_location' => 1,
                'max_redirects' => 3
            ],
            'https' => [
                'timeout' => 30,
                'user_agent' => 'KaziConnectAI/1.0',
                'follow_location' => 1,
                'max_redirects' => 3
            ]
        ]);

        return @file_get_contents($url, false, $context);
    }

    /**
     * Convert relative links into absolute URLs.
     */
    private static function absoluteUrl(
        string $baseUrl,
        string $link
    ): ?string {

        if (!$link) {
            return null;
        }

        if (str_starts_with($link, '//')) {
            $link = 'https:' . $link;

        } elseif (!preg_match('#^https?://#i', $link)) {

            $base = parse_url($baseUrl);

            if (!$base || empty($base['host'])) {
                return null;
            }

            $origin = $base['scheme'] . '://' . $base['host'];

            if (str_starts_with($link, '/')) {
                $link = $origin . $link;

            } else {
                $directory = rtrim(
                    dirname($base['path'] ?? '/'),
                    '/'
                );

                $link = $origin . $directory . '/' . $link;
            }
        }

        $link = preg_replace(
            '#^(https://www\.gaa\.go\.ke)/index\.php(/sites/)#i',
            '$1$2',
            $link
        );

        $parts = parse_url($link);

        if (
            !$parts ||
            strtolower($parts['scheme'] ?? '') !== 'https' ||
            empty($parts['host']) ||
            strtolower($parts['host']) !== 'www.gaa.go.ke'
        ) {
            return null;
        }

        return $link;
    }

    /**
     * Convert GAA submission dates into timestamps.
     */
    private static function parseSubmissionDate(string $value): int
    {
        $value = trim($value);

        $value = preg_replace(
            '/\b(Monday|Tuesday|Wednesday|Thursday|Friday|Saturday|Sunday)\b,?\s*/i',
            '',
            $value
        );

        $value = preg_replace(
            '/(\d+)(st|nd|rd|th)\b/i',
            '$1',
            $value
        );

        $value = rtrim($value, " .");

        $date = DateTime::createFromFormat('!j F, Y', $value);

        if (!$date) {
            $date = DateTime::createFromFormat('!j F Y', $value);
        }

        if (!$date) {
            return 0;
        }

        $errors = DateTime::getLastErrors();

        if (
            $errors !== false &&
            (
                $errors['warning_count'] > 0 ||
                $errors['error_count'] > 0
            )
        ) {
            return 0;
        }

        return $date->getTimestamp();
    }

    /**
     * Clean extracted HTML text.
     */
    private static function clean(string $value): string
    {
        return trim(
            preg_replace(
                '/\s+/u',
                ' ',
                html_entity_decode(
                    strip_tags($value),
                    ENT_QUOTES | ENT_HTML5,
                    'UTF-8'
                )
            )
        );
    }

    /**
     * Download and securely store a GAA PDF advertisement.
     */
    public static function downloadGAAPdf(string $pdfUrl): ?string
    {
        $parts = parse_url($pdfUrl);

        if (
            !$parts ||
            strtolower($parts['scheme'] ?? '') !== 'https' ||
            strtolower($parts['host'] ?? '') !== 'www.gaa.go.ke' ||
            !preg_match('/\.pdf$/i', $parts['path'] ?? '')
        ) {
            throw new RuntimeException('Invalid GAA PDF URL.');
        }

        $context = stream_context_create([
            'http' => [
                'timeout' => 30,
                'user_agent' => 'KaziConnectAI/1.0',
                'follow_location' => 0
            ],
            'https' => [
                'timeout' => 30,
                'user_agent' => 'KaziConnectAI/1.0'
            ]
        ]);

        $content = @file_get_contents($pdfUrl, false, $context);

        if ($content === false || $content === '') {
            throw new RuntimeException(
                'Unable to download GAA PDF. Check the PDF URL or server response.'
            );
        }

        if (strlen($content) > 15 * 1024 * 1024) {
            throw new RuntimeException(
                'PDF exceeds the 15 MB download limit.'
            );
        }

        if (substr($content, 0, 5) !== '%PDF-') {
            throw new RuntimeException(
                'Downloaded file is not a valid PDF.'
            );
        }

        $directory = dirname(__DIR__) . '/storage/gaa-adverts';

        if (!is_dir($directory)) {
            if (
                !mkdir($directory, 0750, true) &&
                !is_dir($directory)
            ) {
                throw new RuntimeException(
                    'Unable to create PDF storage folder.'
                );
            }
        }

        if (!is_writable($directory)) {
            throw new RuntimeException(
                'PDF storage folder is not writable.'
            );
        }

        $filename = hash('sha256', $pdfUrl) . '.pdf';

        $filePath = $directory . '/' . $filename;

        if (is_file($filePath)) {
            return 'storage/gaa-adverts/' . $filename;
        }

        if (
            file_put_contents(
                $filePath,
                $content,
                LOCK_EX
            ) === false
        ) {
            throw new RuntimeException(
                'Unable to save downloaded PDF.'
            );
        }

        return 'storage/gaa-adverts/' . $filename;
    }
}
