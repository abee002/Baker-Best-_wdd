<?php
// database_setup.php - Helper script to initialize the MySQL database for Baker Best Bakery

header('Content-Type: text/plain');
require_once __DIR__ . '/includes/db_connect.php';

echo "====================================================\n";
echo " Baker Best Bakery - Database Setup Utility\n";
echo "====================================================\n\n";

try {
    // 1. Connect to MySQL server without specifying database
    $mysql_dsn = "mysql:host=" . DB_HOST . ";charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_TIMEOUT            => 5
    ];
    
    echo "Connecting to MySQL server at " . DB_HOST . "...\n";
    $temp_pdo = new PDO($mysql_dsn, DB_USER, DB_PASS, $options);
    echo "Successfully connected to MySQL server!\n\n";
    
    // 2. Create the database if it does not exist
    echo "Creating database '" . DB_NAME . "' (if not exists)...\n";
    $temp_pdo->exec("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "Database created or already exists.\n\n";
    
    // 3. Reconnect to the database to execute queries
    echo "Reconnecting to MySQL database '" . DB_NAME . "'...\n";
    $mysql_db_dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    $db = new PDO($mysql_db_dsn, DB_USER, DB_PASS, $options);
    
    // 4. Load schema.sql and execute
    $schema_path = __DIR__ . '/schema.sql';
    if (!file_exists($schema_path)) {
        throw new Exception("schema.sql file not found at: " . $schema_path);
    }
    
    echo "Reading schema.sql...\n";
    $sql = file_get_contents($schema_path);
    
    echo "Running schema setup and seeding data...\n";
    // We can execute multiple statements in PDO if the driver supports it (which MySQL does)
    $db->exec($sql);
    echo "Database setup completed successfully! MySQL is now ready for use.\n\n";
    
} catch (PDOException $e) {
    echo "ERROR: Failed to set up MySQL database.\n";
    echo "Detail: " . $e->getMessage() . "\n\n";
    echo "Troubleshooting suggestions:\n";
    echo "1. Verify that your MySQL server is running (e.g. via XAMPP, WAMP, Docker or local service).\n";
    echo "2. Check your credentials in 'includes/db_connect.php'. Current settings:\n";
    echo "   Host: " . DB_HOST . "\n";
    echo "   User: " . DB_USER . "\n";
    echo "   Password: " . (DB_PASS === '' ? '(empty)' : '********') . "\n";
    echo "   DB Name: " . DB_NAME . "\n\n";
    echo "Note: The application has built-in SQLite auto-fallback. If MySQL is down,\n";
    echo "it will automatically use 'database.sqlite' in the project root.\n";
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}

echo "\nSQLite Status:\n";
if (file_exists(SQLITE_FILE)) {
    echo "SQLite database file exists at: " . realpath(SQLITE_FILE) . "\n";
    echo "SQLite size: " . filesize(SQLITE_FILE) . " bytes\n";
} else {
    echo "SQLite database file not yet created. It will initialize automatically on first page visit.\n";
}
echo "====================================================\n";
?>
