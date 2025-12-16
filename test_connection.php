<?php
// Display all PHP errors
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "<h1>Database Connection Test</h1>";

// Include the connection file
include("connection/connect.php");

// Test connection
if ($db) {
    echo "<p style='color:green;'>MySQL connection successful!</p>";
    
    // Test if we can query the database
    $query = "SHOW TABLES";
    $result = mysqli_query($db, $query);
    
    if ($result) {
        echo "<p>Tables in the database:</p>";
        echo "<ul>";
        while ($row = mysqli_fetch_array($result)) {
            echo "<li>" . $row[0] . "</li>";
        }
        echo "</ul>";
    } else {
        echo "<p style='color:red;'>Error querying database: " . mysqli_error($db) . "</p>";
    }
} else {
    echo "<p style='color:red;'>MySQL connection failed: " . mysqli_connect_error() . "</p>";
}
?> 