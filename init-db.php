<?php
/**
 * Database Initialization Script
 * Run this script once to set up the database
 */

include 'backend/config.php';

try {
    $schema = file_get_contents('database/schema.sql');
    
    // Split the schema into individual statements
    $statements = array_filter(
        array_map('trim', explode(';', $schema)),
        fn($s) => !empty($s)
    );
    
    foreach ($statements as $statement) {
        if ($conn->query($statement . ';') === TRUE) {
            echo "✓ Executed: " . substr($statement, 0, 50) . "...<br>";
        } else {
            echo "✗ Error: " . $conn->error . "<br>";
        }
    }
    
    echo "<br><strong>✓ Database initialization completed successfully!</strong><br>";
    echo "You can now access the system at: <a href='frontend/index.php'>Login Page</a><br><br>";
    
    // Display default credentials
    echo "<h3>Default Credentials:</h3>";
    echo "<p><strong>Admin Account:</strong><br>";
    echo "Email: admin@carwash.local<br>";
    echo "Password: admin123</p>";
    
    echo "<p><strong>Staff Account:</strong><br>";
    echo "Email: john@carwash.local<br>";
    echo "Password: tech123</p>";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}

$conn->close();
?>
