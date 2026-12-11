
<?php

require __DIR__ . '/app/bootstrap.php';
require __DIR__ . '/app/KenyaCollector.php';

echo "KAZICONNECT AI - KENYA JOB DISCOVERY TEST\n";
echo "==========================================\n\n";

try {
    $jobs = KenyaCollector::previewGAA();

    echo "Advertisements discovered: " . count($jobs) . "\n\n";

    foreach ($jobs as $index => $job) {

        echo "ADVERTISEMENT " . ($index + 1) . "\n";
        echo "Title: " . $job['title'] . "\n";
        echo "Recruiting agency: " . $job['company'] . "\n";
        echo "Submission date: " . $job['submission_date'] . "\n";
        echo "PDF: " . $job['pdf_url'] . "\n";
        echo "Source: " . $job['source_url'] . "\n";

        echo "------------------------------------------\n";
    }

} catch (Throwable $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
