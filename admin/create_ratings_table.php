<?php
session_start();
require_once '../config.php';

// Create ratings table if it doesn't exist
$query = "CREATE TABLE IF NOT EXISTS ratings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    recipe_id INT NOT NULL,
    user_id INT NOT NULL,
    rating_value INT NOT NULL CHECK (rating_value BETWEEN 1 AND 5),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (recipe_id) REFERENCES recipes(id),
    FOREIGN KEY (user_id) REFERENCES users(id),
    UNIQUE KEY unique_rating (recipe_id, user_id)
)";

if ($conn->query($query) === TRUE) {
    echo "Ratings table created successfully";
} else {
    echo "Error creating table: " . $conn->error;
}
?>
