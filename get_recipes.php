<?php
// Include database connection
require_once 'connection/connect.php';

// Function to strip HTML tags and convert to plain text
function cleanHtml($html) {
    // Remove HTML tags
    $text = strip_tags($html);
    // Decode HTML entities
    $text = html_entity_decode($text);
    // Trim whitespace
    $text = trim($text);
    return $text;
}

// Initialize arrays
$recipes = [];
$fullRecipes = [];

// Get basic recipes from database
$sql = "SELECT * FROM recipes ORDER BY rid DESC";
$result = mysqli_query($db, $sql);

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        // Clean the text to make it more chatbot-friendly
        if (isset($row['rtext'])) {
            $row['rtext'] = cleanHtml($row['rtext']);
        }
        $recipes[] = $row;
    }
}

// Get full recipe details
$sql2 = "SELECT * FROM full_recipy ORDER BY id DESC";
$result2 = mysqli_query($db, $sql2);

if ($result2) {
    while ($row = mysqli_fetch_assoc($result2)) {
        // Clean the text fields to make them more chatbot-friendly
        if (isset($row['title_text'])) {
            $row['title_text'] = cleanHtml($row['title_text']);
        }
        if (isset($row['ing_text'])) {
            $row['ing_text'] = cleanHtml($row['ing_text']);
        }
        if (isset($row['disc'])) {
            $row['disc'] = cleanHtml($row['disc']);
        }
        $fullRecipes[] = $row;
    }
}

// Return data as JSON
header('Content-Type: application/json');
echo json_encode([
    'recipes' => $recipes,
    'full_recipes' => $fullRecipes
]);
?> 