
<?php

require __DIR__ . '/app/bootstrap.php';

$storage = __DIR__ . '/storage';

if (!is_dir($storage)) {
    mkdir($storage, 0750, true);
}

$lockFile = $storage . '/daily-collector.lock';
$lockHandle = fopen($lockFile, 'c');

if (!$lockHandle || !flock($lockHandle, LOCK_EX | LOCK_NB)) {
    echo "Another collection process is already running.\n";
    exit(0);
}

$logFile = $storage . '/daily-collection.log';

try {
    echo "Starting daily job collection...\n";

    Collector::run();

    $message = "Collection completed: " . date('Y-m-d H:i:s') . PHP_EOL;

    file_put_contents($logFile, $message, FILE_APPEND | LOCK_EX);

    echo $message;

} catch (Throwable $e) {

    $message = "Collection failed: " . date('Y-m-d H:i:s') . PHP_EOL;
    $message .= $e->getMessage() . PHP_EOL;

    file_put_contents($logFile, $message, FILE_APPEND | LOCK_EX);

    echo $message;
    exit(1);

} finally {
    flock($lockHandle, LOCK_UN);
    fclose($lockHandle);
}
