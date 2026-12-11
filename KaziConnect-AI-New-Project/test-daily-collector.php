
<?php

require __DIR__ . '/app/bootstrap.php';
require_once __DIR__ . '/app/Collector.php';

echo "KAZICONNECT AI - INTEGRATED JOB COLLECTION\n";
echo "==========================================\n\n";

try {
    Collector::run();

    echo "Job collection process completed.\n";
    echo "Check collection_logs for individual source results.\n";

} catch (Throwable $e) {
    echo "COLLECTION ERROR: " . $e->getMessage() . PHP_EOL;
}
