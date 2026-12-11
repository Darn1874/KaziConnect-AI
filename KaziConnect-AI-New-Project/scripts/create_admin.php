
<?php
require_once __DIR__ . '/../app/bootstrap.php';

if (PHP_SAPI !== 'cli') {
    exit("Run this script from Command Prompt.\n");
}

$email = $argv[1] ?? '';

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    exit("Please provide a valid email address.\n");
}

echo "Enter a NEW admin password (minimum 12 characters): ";
$password = trim(fgets(STDIN));

if (strlen($password) < 12) {
    exit("Password must be at least 12 characters.\n");
}

echo "Confirm password: ";
$confirm = trim(fgets(STDIN));

if ($password !== $confirm) {
    exit("Passwords do not match.\n");
}

try {
    $pdo = Database::conn();

    $stmt = $pdo->prepare(
        "INSERT INTO users (name, email, password_hash, role, is_active)
         VALUES (?, ?, ?, 'admin', 1)"
    );

    $stmt->execute([
        'KaziConnect Administrator',
        strtolower(trim($email)),
        password_hash($password, PASSWORD_DEFAULT)
    ]);

    echo "\nAdministrator account created successfully!\n";

} catch (PDOException $e) {
    echo "\nDatabase error: " . $e->getMessage() . "\n";
}
