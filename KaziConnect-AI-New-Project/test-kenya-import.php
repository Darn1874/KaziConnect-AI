
<?php

require __DIR__ . '/app/bootstrap.php';
require __DIR__ . '/app/KenyaCollector.php';

echo "KAZICONNECT AI - GAA DATABASE IMPORT\n";
echo "====================================\n\n";

try {
    $result = KenyaCollector::collectGAA();

    echo "Advertisements discovered: " . $result['discovered'] . PHP_EOL;
    echo "Successfully inserted: " . $result['inserted'] . PHP_EOL;
    echo "Duplicates skipped: " . $result['duplicates'] . PHP_EOL;
    echo "Failed: " . $result['failed'] . PHP_EOL;

    if (!empty($result['errors'])) {
        echo "\nERROR DETAILS:\n";

        foreach ($result['errors'] as $error) {
            echo $error['title'] . ': ' . $error['error'] . PHP_EOL;
        }
    }

} catch (Throwable $e) {
    echo "IMPORT ERROR: " . $e->getMessage() . PHP_EOL;
}
