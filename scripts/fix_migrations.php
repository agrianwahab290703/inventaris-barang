<?php

// Database configuration - adjust these to match your environment
$host = 'localhost';
$dbname = 'inventaris_peminjaman';
$username = 'root';
$password = '';

try {
    // Create connection
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Check if migrations table exists
    $stmt = $pdo->query("SHOW TABLES LIKE 'migrations'");
    $migrationsTableExists = $stmt->rowCount() > 0;

    // Create migrations table if it doesn't exist
    if (!$migrationsTableExists) {
        echo "Creating migrations table...\n";
        $pdo->query("
            CREATE TABLE `migrations` (
                `id` int unsigned NOT NULL AUTO_INCREMENT,
                `migration` varchar(255) NOT NULL,
                `batch` int NOT NULL,
                PRIMARY KEY (`id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ");
    }

    // Get the batch number to use
    $stmt = $pdo->query("SELECT MAX(batch) as max_batch FROM migrations");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $batch = $result['max_batch'] ? $result['max_batch'] + 1 : 1;

    // Insert the custom user table migration as completed
    echo "Marking custom users table migration as completed...\n";
    $pdo->query("
        INSERT IGNORE INTO migrations (migration, batch)
        VALUES ('2024_01_01_000001_create_users_table', {$batch})
    ");

    // Mark other table migrations as completed
    $migrations = [
        '2024_01_01_000002_create_categories_table',
        '2024_01_01_000003_create_items_table',
        '2024_01_01_000004_create_borrowings_table',
        '2014_10_12_100000_create_password_reset_tokens_table',
        '2019_08_19_000000_create_failed_jobs_table',
        '2019_12_14_000001_create_personal_access_tokens_table',
    ];

    foreach ($migrations as $migration) {
        echo "Marking {$migration} as completed...\n";
        $pdo->query("
            INSERT IGNORE INTO migrations (migration, batch)
            VALUES ('{$migration}', {$batch})
        ");
    }

    echo "Migration status fixed successfully!\n";
    echo "You can now run 'php artisan migrate' safely.\n";

} catch (PDOException $e) {
    echo "Database Error: " . $e->getMessage() . "\n";
    exit(1);
}
