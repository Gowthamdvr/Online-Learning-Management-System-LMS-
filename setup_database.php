<?php
require_once 'includes/db.php';
require_once 'classes/Schema.php';

try {
    // 1. Connect without selecting a database
    $db = new Database(false);
    $pdo = $db->getConnection();
    $dbName = $db->getDbName();

    // 2. Initialize Schema class and create Database/Tables
    // Note: We use the connection that has NO database selected to create the database.
    // The Schema class handles USE `dbName` internally after creation if written that way,
    // OR we can rely on passing the dbName and handling it in one go.
    
    $schema = new Schema($pdo, $dbName);
    
    echo "Starting Database Setup...\n";
    $schema->createDatabase();
    $schema->createTables();
    $schema->seedData();
    
    echo "Database setup completed successfully.\n";

} catch (Exception $e) {
    die("Setup Error: " . $e->getMessage() . "\n");
}
?>
