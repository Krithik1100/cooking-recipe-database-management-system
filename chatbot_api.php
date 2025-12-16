<?php
// Include database connection
require_once 'connection/connect.php';

// Initialize database connection
$db = mysqli_connect('localhost', 'root', '', 'cooking');
if (!$db) {
    die('Database connection failed: ' . mysqli_connect_error());
}

// Function to search recipes by keyword
function searchRecipes($keyword) {
    global $db;
    
    $keyword = mysqli_real_escape_string($db, strtolower($keyword));
    
    // Search in both recipes and full_recipy tables
    $sql = "SELECT DISTINCT 
                r.rid, r.rimage, r.resname, r.rtext, 
                f.title_text, f.ing_text, f.disc, f.image 
            FROM recipes r 
            LEFT JOIN full_recipy f ON r.resname = f.title_text 
            WHERE LOWER(r.resname) LIKE '%$keyword%' 
            OR LOWER(r.rtext) LIKE '%$keyword%' 
            OR LOWER(f.title_text) LIKE '%$keyword%' 
            OR LOWER(f.ing_text) LIKE '%$keyword%' 
            OR LOWER(f.disc) LIKE '%$keyword%' 
            ORDER BY 
                CASE 
                    WHEN LOWER(r.resname) = LOWER('$keyword') THEN 1
                    WHEN LOWER(f.title_text) = LOWER('$keyword') THEN 2
                    ELSE 3
                END 
            LIMIT 5";
    
    $result = mysqli_query($db, $sql);
    
    if (!$result) {
        error_log("Database query failed: " . mysqli_error($db));
        return [];
    }
    
    $recipes = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $recipes[] = [
            'rid' => $row['rid'],
            'rimage' => $row['rimage'] ?? $row['image'],
            'resname' => $row['resname'] ?? $row['title_text'],
            'rtext' => $row['rtext'] ?? $row['disc'],
            'title_text' => $row['title_text'],
            'ing_text' => $row['ing_text'],
            'disc' => $row['disc']
        ];
    }
    
    return $recipes;
}

// Function to get full recipe details
function getFullRecipe($recipeName) {
    global $db;
    $recipeName = mysqli_real_escape_string($db, $recipeName);
    
    // First try to get from full_recipy table
    $sql = "SELECT * FROM full_recipy 
            WHERE LOWER(title_text) = LOWER('$recipeName') 
            OR LOWER(title_text) LIKE '%$recipeName%'
            LIMIT 1";
    
    $result = mysqli_query($db, $sql);
    
    if (!$result) {
        error_log("Database query failed: " . mysqli_error($db));
        return null;
    }
    
    if ($result && mysqli_num_rows($result) > 0) {
        $recipe = mysqli_fetch_assoc($result);
        return [
            'rimage' => $recipe['image'] ?? $recipe['rimage'] ?? '',
            'resname' => $recipe['title_text'] ?? $recipe['resname'] ?? '',
            'rtext' => $recipe['disc'] ?? $recipe['rtext'] ?? '',
            'ing_text' => $recipe['ing_text'] ?? '',
            'title_text' => $recipe['title_text'] ?? $recipe['resname'] ?? ''
        ];
    }
    
    // If not found, try recipes table
    $sql = "SELECT * FROM recipes 
            WHERE LOWER(resname) = LOWER('$recipeName') 
            OR LOWER(resname) LIKE '%$recipeName%'
            LIMIT 1";
    
    $result = mysqli_query($db, $sql);
    
    if ($result && mysqli_num_rows($result) > 0) {
        $recipe = mysqli_fetch_assoc($result);
        return [
            'rimage' => $recipe['image'] ?? $recipe['rimage'] ?? '',
            'resname' => $recipe['title_text'] ?? $recipe['resname'] ?? '',
            'rtext' => $recipe['disc'] ?? $recipe['rtext'] ?? '',
            'ing_text' => $recipe['ing_text'] ?? '',
            'title_text' => $recipe['title_text'] ?? $recipe['resname'] ?? ''
        ];
    }
    
    return null;
}

// Main API endpoint
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');
    
    try {
        $data = json_decode(file_get_contents('php://input'), true);
        $query = strtolower($data['query'] ?? '');
        
        if (empty($query)) {
            throw new Exception('Query parameter is required');
        }

        // Check if the query is asking about a specific recipe
        if (preg_match('/recipe for|how to make|what is|ingredients for|steps for/i', $query)) {
            $recipeName = preg_replace('/recipe for|how to make|what is|ingredients for|steps for/i', '', $query);
            $recipeName = trim($recipeName);
            
            // First try to get the full recipe details
            $recipe = getFullRecipe($recipeName);
            
            if ($recipe) {
                // If from full_recipy table
                if (isset($recipe['ing_text'])) {
                    echo json_encode([
                        'success' => true,
                        'type' => 'recipe',
                        'data' => [
                            'rimage' => $recipe['rimage'],
                            'resname' => $recipe['resname'],
                            'rtext' => $recipe['rtext'],
                            'ing_text' => $recipe['ing_text'],
                            'title_text' => $recipe['title_text'],
                            'disc' => $recipe['disc']
                        ]
                    ]);
                } else { // If from recipes table
                    echo json_encode([
                        'success' => true,
                        'type' => 'recipe',
                        'data' => [
                            'rimage' => $recipe['rimage'],
                            'resname' => $recipe['resname'],
                            'rtext' => $recipe['rtext'],
                            'ing_text' => '', // No ingredients in recipes table
                            'title_text' => $recipe['title_text'],
                            'disc' => $recipe['rtext']
                        ]
                    ]);
                }
                exit;
            }

            // If no full recipe found, search for similar recipes
            $similarRecipes = searchRecipes($recipeName);
            
            if (!empty($similarRecipes)) {
                echo json_encode([
                    'success' => true,
                    'type' => 'similar_recipes',
                    'data' => $similarRecipes
                ]);
                exit;
            }

            throw new Exception('No recipes found matching your query');
        }

        // Handle other types of queries
        if (preg_match('/what ingredients|i have|can i make/i', $query)) {
            // Search for recipes based on available ingredients
            $ingredients = preg_replace('/what ingredients|i have|can i make/i', '', $query);
            $ingredients = trim($ingredients);
            
            $recipes = searchRecipes($ingredients);
            
            if (!empty($recipes)) {
                echo json_encode([
                    'success' => true,
                    'type' => 'ingredient_search',
                    'data' => $recipes
                ]);
                exit;
            }
        }

        // General help message
        echo json_encode([
            'success' => true,
            'type' => 'general',
            'data' => [
                'message' => 'I can help you with recipes! Try asking:
                1. "Recipe for [dish name]"
                2. "How to make [dish name]"
                3. "What ingredients do I need for [dish name]"
                4. "Can I make something with [ingredients]"'
            ]
        ]);
        exit;
    } catch (Exception $e) {
        error_log('Chatbot API Error: ' . $e->getMessage());
        error_log('Database error: ' . mysqli_error($db));
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Error processing your request: ' . $e->getMessage()
        ]);
    }
}
?>
