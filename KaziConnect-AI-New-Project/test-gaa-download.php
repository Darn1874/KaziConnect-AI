<?php

require __DIR__ . '/app/KenyaCollector.php';

try {

    $jobs = KenyaCollector::previewGAA();

    if (empty($jobs)) {
        throw new RuntimeException('No GAA advertisements found.');
    }

    $job = $jobs[1];

    echo "Testing GAA PDF download\n";
    echo "Advertisement: " . $job['title'] . "\n";
    echo "PDF URL: " . $job['pdf_url'] . "\n\n";

    $savedPath = KenyaCollector::downloadGAAPdf(
        $job['pdf_url']
    );

    echo "PDF downloaded successfully!\n";
    echo "Saved path: " . $savedPath . "\n";

} catch (Throwable $e) {

    echo "ERROR: " . $e->getMessage() . "\n";

}