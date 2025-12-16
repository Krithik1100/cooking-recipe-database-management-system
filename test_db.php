<?php
// Enable full error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Database Connection Test</h1>";

// Include connection file
include("connection/connect.php");

if ($db) {
    echo "<p style='color:green;'>Successfully connected to MySQL!</p>";
    
    // Try to query the database
    $result = mysqli_query($db, "SHOW DATABASES");
    
    if ($result) {
        echo "<p>Available databases:</p>";
        echo "<ul>";
        while ($row = mysqli_fetch_array($result)) {
            echo "<li>" . $row[0] . "</li>";
        }
        echo "</ul>";
        
        // Check if cooking database exists
        $found = false;
        mysqli_data_seek($result, 0);
        while ($row = mysqli_fetch_array($result)) {
            if ($row[0] == "cooking") {
                $found = true;
                break;
            }
        }
        
        if ($found) {
            echo "<p style='color:green;'>The 'cooking' database exists!</p>";
            
            // Check tables in cooking database
            $tables = mysqli_query($db, "SHOW TABLES FROM cooking");
            if ($tables) {
                echo "<p>Tables in 'cooking' database:</p>";
                echo "<ul>";
                while ($row = mysqli_fetch_array($tables)) {
                    echo "<li>" . $row[0] . "</li>";
                }
                echo "</ul>";
            }
        } else {
            echo "<p style='color:red;'>The 'cooking' database does not exist yet!</p>";
        }
    } else {
        echo "<p style='color:red;'>Error querying databases: " . mysqli_error($db) . "</p>";
    }
} else {
    echo "<p style='color:red;'>Failed to connect to MySQL: " . mysqli_connect_error() . "</p>";
}
?> 