<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("connection/connect.php");

if ($db) {
    echo "<h1>Testing Recipe Search</h1>";
    
    // Test recipe search
    $testQueries = [
        "pizza",
        "chicken curry",
        "pasta",
        "lasagna"
    ];
    
    foreach ($testQueries as $query) {
        echo "<h2>Searching for: " . htmlspecialchars($query) . "</h2>";
        
        // First try exact match
        $sql = "SELECT * FROM recipes WHERE LOWER(resname) LIKE '%$query%' LIMIT 5";
        $result = mysqli_query($db, $sql);
        
        if ($result) {
            $count = mysqli_num_rows($result);
            echo "<p>Found $count recipes:</p>";
            echo "<ul>";
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<li>" . htmlspecialchars($row['resname']) . "</li>";
            }
            echo "</ul>";
        } else {
            echo "<p style='color:red;'>Error: " . mysqli_error($db) . "</p>";
        }
        
        echo "<hr>";
    }
} else {
    echo "<p style='color:red;'>Database connection failed: " . mysqli_connect_error() . "</p>";
}
?>
