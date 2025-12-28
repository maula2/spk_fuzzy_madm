<?php
// Setup database script
require_once 'config/database.php';

// Read the SQL file
$sql = file_get_contents('database_schema.sql');

// Split into individual statements
$statements = array_filter(array_map('trim', explode(';', $sql)));

// Execute each statement
foreach ($statements as $statement) {
    if (!empty($statement)) {
        if (mysqli_query($conn, $statement)) {
            echo "Executed: " . substr($statement, 0, 50) . "...<br>";
        } else {
            echo "Error executing: " . mysqli_error($conn) . "<br>";
        }
    }
}

echo "Database setup complete.";
?>
