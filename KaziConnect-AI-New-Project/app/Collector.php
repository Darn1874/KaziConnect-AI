
<?php

final class Collector
{
    
public static function run(): void
{
    $pdo = Database::conn();

    // 1. Collect existing RSS sources such as Jobiba.
    foreach (self::getSources($pdo) as $source) {
        self::collectFeed(
            $pdo,
            $source['name'],
            $source['feed_url']
        );
    }

    // 2. Collect Government Advertising Agency vacancies.
    require_once __DIR__ . '/KenyaCollector.php';

    try {
        $result = KenyaCollector::collectGAA();

        self::log(
            $pdo,
            'Government Advertising Agency',
            'success',
            $result['inserted'],
            'Discovered: ' . $result['discovered'] .
            '; inserted: ' . $result['inserted'] .
            '; duplicates: ' . $result['duplicates'] .
            '; failed: ' . $result['failed']
        );

    } catch (Throwable $e) {

        self::log(
            $pdo,
            'Government Advertising Agency',
            'error',
            0,
            $e->getMessage()
        );
    }

    // 3. Automatically expire published jobs past their deadline.
    $pdo->exec("
        UPDATE vacancies
        SET status = 'expired'
        WHERE deadline IS NOT NULL
          AND deadline < NOW()
          AND status = 'published'
    ");
}


    private static function getSources(PDO $pdo): array
    {
        $sources = [];

        // Sources saved in the database.
        try {
            $stmt = $pdo->query("
                SELECT name, feed_url
                FROM job_sources
                WHERE enabled = 1
            ");

            foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
                $sources[] = [
                    'name' => $row['name'],
                    'feed_url' => $row['feed_url']
                ];
            }
        } catch (Throwable $e) {
            // Continue with RSS_FEEDS if database sources cannot load.
        }

        // Sources configured in .env.
        $feeds = array_filter(
            array_map(
                'trim',
                explode(',', envv('RSS_FEEDS', '') ?? '')
            )
        );

        foreach ($feeds as $feed) {
            $parts = explode('|', $feed, 2);

            if (count($parts) === 2) {
                $name = trim($parts[0]);
                $url = trim($parts[1]);
            } else {
                $url = trim($parts[0]);
                $name = parse_url($url, PHP_URL_HOST) ?: 'RSS source';
            }

            $sources[] = [
                'name' => $name,
                'feed_url' => $url
            ];
        }

        // Remove duplicate feed URLs.
        $unique = [];

        foreach ($sources as $source) {
            $url = trim($source['feed_url'] ?? '');

            if (!filter_var($url, FILTER_VALIDATE_URL)) {
                continue;
            }

            $scheme = strtolower(parse_url($url, PHP_URL_SCHEME) ?? '');

            if (!in_array($scheme, ['http', 'https'], true)) {
                continue;
            }

            $unique[$url] = [
                'name' => trim($source['name'] ?: 'Job source'),
                'feed_url' => $url
            ];
        }

        return array_values($unique);
    }

    private static function collectFeed(
        PDO $pdo,
        string $sourceName,
        string $feedUrl
    ): void {
        $total = 0;
        $currentUrl = $feedUrl;
        $visited = [];

        try {
            // Limit pagination to avoid unlimited feed requests.
            for ($page = 0; $page < 5; $page++) {
                if (isset($visited[$currentUrl])) {
                    break;
                }

                $visited[$currentUrl] = true;

                $xml = self::fetchXml($currentUrl);

                if (!$xml) {
                    throw new RuntimeException('Feed could not be retrieved.');
                }

                libxml_use_internal_errors(true);

                $doc = simplexml_load_string($xml);

                if (!$doc) {
                    throw new RuntimeException('Invalid feed XML.');
                }

                $data = self::parseFeed($doc);

                if (!empty($data['publisher'])) {
                    $sourceName = $data['publisher'];
                }

                foreach ($data['items'] as $item) {
                    $job = self::normaliseItem($item);

                    if (!$job['title'] || !$job['application_url']) {
                        continue;
                    }

                    if (self::saveJob($pdo, $job, $sourceName)) {
                        $total++;
                    }
                }

                // Follow Jobiba's next-page link when available.
                $nextUrl = $data['next_url'] ?? null;

                if (!$nextUrl || !filter_var($nextUrl, FILTER_VALIDATE_URL)) {
                    break;
                }

                if (!in_array(
                    strtolower(parse_url($nextUrl, PHP_URL_SCHEME) ?? ''),
                    ['http', 'https'],
                    true
                )) {
                    break;
                }

                $currentUrl = $nextUrl;
            }

            self::log(
                $pdo,
                $sourceName,
                'success',
                $total,
                'Feed processed successfully.'
            );

        } catch (Throwable $e) {
            self::log(
                $pdo,
                $sourceName,
                'error',
                $total,
                $e->getMessage()
            );
        }
    }

    private static function fetchXml(string $url): string|false
    {
        $context = stream_context_create([
            'http' => [
                'timeout' => 25,
                'user_agent' => 'KaziConnectAI/1.0',
                'follow_location' => 1,
                'max_redirects' => 3
            ],
            'https' => [
                'timeout' => 25,
                'user_agent' => 'KaziConnectAI/1.0',
                'follow_location' => 1,
                'max_redirects' => 3
            ]
        ]);

        return @file_get_contents($url, false, $context);
    }

    private static function parseFeed(SimpleXMLElement $doc): array
    {
        $items = [];
        $nextUrl = null;
        $publisher = '';

        // Jobiba custom XML format: <source><job>...</job></source>
        if ($doc->getName() === 'source') {

            $publisher = trim((string) $doc->publisher);

            foreach ($doc->job as $job) {
                $items[] = [
                    'title' => (string) $job->title,
                    'link' => (string) $job->url,
                    'apply_url' => (string) $job->apply_url,
                    'company' => (string) $job->company,
                    'location' => (string) $job->location,
                    'description' => (string) $job->description,
                    'employment_type' => (string) $job->employment_type,
                    'remote_type' => (string) $job->remote_type,
                    'salary_min' => (string) $job->salary_min,
                    'salary_max' => (string) $job->salary_max,
                    'salary_currency' => (string) $job->salary_currency,
                    'salary_period' => (string) $job->salary_period,
                    'date_posted' => (string) $job->date_posted,
                    'expiry_date' => (string) $job->expiry_date
                ];
            }

            // Read the Atom pagination link.
            $atom = $doc->children('http://www.w3.org/2005/Atom');

            foreach ($atom->link as $link) {
                if ((string) $link['rel'] === 'next') {
                    $nextUrl = (string) $link['href'];
                    break;
                }
            }

        // Standard RSS format.
        } elseif (isset($doc->channel->item)) {

            foreach ($doc->channel->item as $item) {
                $items[] = [
                    'title' => (string) $item->title,
                    'link' => (string) $item->link,
                    'description' => (string) $item->description,
                    'date_posted' => (string) $item->pubDate
                ];
            }

        // Standard Atom format.
        } elseif (isset($doc->entry)) {

            $atom = $doc->children('http://www.w3.org/2005/Atom');

            foreach ($atom->entry as $entry) {
                $link = '';

                foreach ($entry->link as $entryLink) {
                    if (
                        (string) $entryLink['rel'] === 'alternate'
                        || !$link
                    ) {
                        $link = (string) $entryLink['href'];
                    }
                }

                $items[] = [
                    'title' => (string) $entry->title,
                    'link' => $link,
                    'description' => (string) $entry->summary,
                    'date_posted' => (string) $entry->updated
                ];
            }
        }

        return [
            'items' => $items,
            'next_url' => $nextUrl,
            'publisher' => $publisher
        ];
    }

    private static function normaliseItem(array $item): array
    {
        $title = self::clean($item['title'] ?? '');

        $sourceUrl = trim($item['link'] ?? '');

        $applicationUrl = trim(
            $item['apply_url'] ?? ''
        );

        if (!$applicationUrl) {
            $applicationUrl = $sourceUrl;
        }

        $location = self::clean($item['location'] ?? '');

        // Extract country from the end of a location such as:
        // New York City, New York, United States
        $country = 'Kenya';

        if ($location && str_contains($location, ',')) {
            $parts = array_map('trim', explode(',', $location));
            $country = end($parts) ?: 'Kenya';
        }

        $employmentType = strtoupper(
            trim($item['employment_type'] ?? '')
        );

        $employmentMap = [
            'FULL_TIME' => 'Full-time',
            'PART_TIME' => 'Part-time',
            'CONTRACT' => 'Contract',
            'TEMPORARY' => 'Temporary',
            'INTERNSHIP' => 'Internship',
            'FREELANCE' => 'Freelance'
        ];

        $employmentType = $employmentMap[$employmentType]
            ?? ($employmentType ? ucwords(strtolower(str_replace('_', ' ', $employmentType))) : 'Full-time');

        $remoteType = strtoupper(
            trim($item['remote_type'] ?? '')
        );

        $remoteMap = [
            'ONSITE' => 'On-site',
            'ON_SITE' => 'On-site',
            'REMOTE' => 'Remote',
            'HYBRID' => 'Hybrid'
        ];

        $remoteType = $remoteMap[$remoteType] ?? null;

        $published = self::formatDate(
            $item['date_posted'] ?? ''
        );

        $deadline = self::formatDate(
            $item['expiry_date'] ?? ''
        );

        return [
            'title' => $title,
            'company' => self::clean($item['company'] ?? '') ?: 'Not specified',
            'location' => $location,
            'country' => $country,
            'employment_type' => $employmentType,
            'remote_type' => $remoteType,
            'salary_min' => self::numberOrNull($item['salary_min'] ?? ''),
            'salary_max' => self::numberOrNull($item['salary_max'] ?? ''),
            'salary_currency' => strtoupper(trim($item['salary_currency'] ?? '')) ?: null,
            'salary_period' => strtoupper(trim($item['salary_period'] ?? '')) ?: null,
            'description' => self::clean($item['description'] ?? '') ?: $title,
            'application_url' => $applicationUrl,
            'source_url' => $sourceUrl ?: $applicationUrl,
            'published_at' => $published,
            'deadline' => $deadline
        ];
    }

    private static function saveJob(
        PDO $pdo,
        array $job,
        string $sourceName
    ): bool {
        if (
            !filter_var($job['application_url'], FILTER_VALIDATE_URL)
            || !in_array(
                strtolower(parse_url($job['application_url'], PHP_URL_SCHEME) ?? ''),
                ['http', 'https'],
                true
            )
        ) {
            return false;
        }

        $hash = hash(
            'sha256',
            strtolower(
                $job['title'] . '|' .
                $job['company'] . '|' .
                $job['location'] . '|' .
                $job['source_url']
            )
        );

        $status = filter_var(
            envv('AUTO_PUBLISH', 'false'),
            FILTER_VALIDATE_BOOLEAN
        ) ? 'published' : 'pending';

        $stmt = $pdo->prepare("
            INSERT IGNORE INTO vacancies (
                title,
                company,
                location,
                country,
                employment_type,
                remote_type,
                salary_min,
                salary_max,
                salary_period,
                salary_currency,
                description,
                application_url,
                source_url,
                source_name,
                published_at,
                deadline,
                status,
                trust_status,
                content_hash
            ) VALUES (
                ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'unreviewed', ?
            )
        ");

        $stmt->execute([
            $job['title'],
            $job['company'],
            $job['location'] ?: null,
            $job['country'],
            $job['employment_type'],
            $job['remote_type'],
            $job['salary_min'],
            $job['salary_max'],
            $job['salary_period'],
            $job['salary_currency'],
            $job['description'],
            $job['application_url'],
            $job['source_url'],
            $sourceName,
            $job['published_at'],
            $job['deadline'],
            $status,
            $hash
        ]);

        return $stmt->rowCount() > 0;
    }

    private static function clean(string $value): string
    {
        return trim(
            html_entity_decode(
                strip_tags($value),
                ENT_QUOTES | ENT_HTML5,
                'UTF-8'
            )
        );
    }

    private static function formatDate(string $value): ?string
    {
        if (!$value) {
            return null;
        }

        $timestamp = strtotime($value);

        return $timestamp
            ? date('Y-m-d H:i:s', $timestamp)
            : null;
    }

    private static function numberOrNull(string $value): ?float
    {
        if ($value === '' || !is_numeric($value)) {
            return null;
        }

        return (float) $value;
    }

    private static function log(
        PDO $pdo,
        string $source,
        string $status,
        int $count,
        string $message
    ): void {
        $stmt = $pdo->prepare("
            INSERT INTO collection_logs (
                source_name,
                status,
                items_found,
                message
            ) VALUES (?, ?, ?, ?)
        ");

        $stmt->execute([
            $source,
            $status,
            $count,
            $message
        ]);
    }
}
