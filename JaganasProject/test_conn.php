<?php
require_once 'conn.php';

if ($conn) {
    echo "✅ Database connection successful!<br>";
    echo "Connected to database: " . $conn->select_db("jaganasdb") . "<br>";
    
    // Check if users table exists
    $result = $conn->query("SHOW TABLES LIKE 'users'");
    if ($result->num_rows > 0) {
        echo "✅ Users table exists<br>";
    } else {
        echo "❌ Users table does not exist. Please run the SQL script above.<br>";
    }
} else {
    echo "❌ Database connection failed<br>";
}
?>