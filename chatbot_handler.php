<?php
// Include database connection
require_once 'connection/connect.php';

// Process chatbot messages
function processChatMessage($message) {
    global $db;
    
    // Clean the input
    $message = trim(strtolower($message));
    
    // Check for recipe queries
    if (preg_match('/recipe for|how to make|can you tell me about/i', $message)) {
        // Extract potential recipe name
        preg_match('/for|make|about\s+([\w\s]+)/i', $message, $matches);
        if (isset($matches[1])) {
            $recipeName = trim($matches[1]);
            
            // Search for matching recipes
            $sql = "SELECT * FROM recipes WHERE rname LIKE '%$recipeName%' LIMIT 3";
            $result = mysqli_query($db, $sql);
            
            if (mysqli_num_rows($result) > 0) {
                $response = "I found some recipes for you:\n\n";
                while ($row = mysqli_fetch_assoc($result)) {
                    $response .= "• " . $row['rname'] . "\n";
                    $response .= "  - " . substr($row['rtext'], 0, 100) . "...\n\n";
                }
                return $response;
            }
        }
    }
    
    // Check for ingredient queries
    if (preg_match('/ingredients for|what ingredients/i', $message)) {
        // Extract potential recipe name
        preg_match('/for|what ingredients\s+([\w\s]+)/i', $message, $matches);
        if (isset($matches[1])) {
            $recipeName = trim($matches[1]);
            
            // Search for matching recipes
            $sql = "SELECT * FROM full_recipy WHERE title_text LIKE '%$recipeName%' LIMIT 1";
            $result = mysqli_query($db, $sql);
            
            if ($row = mysqli_fetch_assoc($result)) {
                $response = "Here are the ingredients for " . $recipeName . ":\n\n";
                $response .= $row['ing_text'];
                return $response;
            }
        }
    }
    
    // Fallback responses
    $responses = [
        "I'm here to help with recipes! What would you like to cook?",
        "Ask me about recipes, ingredients, or cooking tips!",
        "I can help you find recipes and ingredients. What are you interested in?"
    ];
    
    return $responses[array_rand($responses)];
}

// Handle incoming chat message
if (isset($_POST['message'])) {
    $message = $_POST['message'];
    $response = processChatMessage($message);
    echo json_encode(['response' => $response]);
}
