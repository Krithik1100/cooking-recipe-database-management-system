//gemini.php


<?php
require_once __DIR__ . '/../config/config.php';

function makeGeminiRequest($prompt, $config) {
    $url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-pro:generateContent';
    $apiKey = $config['google_api_key'];
    
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $apiKey
    ]);
    
    $data = [
        'contents' => [
            [
                'parts' => [
                    [
                        'text' => $prompt
                    ]
                ]
            ]
        ]
    ];
    
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    
    $response = curl_exec($ch);
    $error = curl_error($ch);
    curl_close($ch);
    
    if ($error) {
        throw new Exception('Curl error: ' . $error);
    }
    
    $result = json_decode($response, true);
    if (isset($result['error'])) {
        throw new Exception('API error: ' . $result['error']['message']);
    }
    
    if (!isset($result['candidates'][0]['content']['parts'][0]['text'])) {
        throw new Exception('Unexpected API response format');
    }
    
    return $result['candidates'][0]['content']['parts'][0]['text'];
}

function analyzeRecipe($recipeText) {
    $config = require __DIR__ . '/../config/config.php';
    
    if (empty(trim($recipeText))) {
        throw new Exception('Recipe text cannot be empty');
    }
    
    $prompt = 'Analyze the following recipe and provide detailed information:
    1. Nutritional information (calories, protein, carbs, fat)
    2. Cooking tips and techniques
    3. Potential ingredient substitutions
    4. Storage and serving suggestions

    Recipe to analyze:
    ' . $recipeText;
    
    return makeGeminiRequest($prompt, $config);
}

function generateRecipeVariations($recipeText) {
    $config = require __DIR__ . '/../config/config.php';
    
    if (empty(trim($recipeText))) {
        throw new Exception('Recipe text cannot be empty');
    }
    
    $prompt = 'Create 3-4 variations of the following recipe that maintain its core flavor profile:
    1. Name of the variation
    2. Key ingredient changes
    3. Cooking time adjustments
    4. Flavor profile description

    Original recipe:
    ' . $recipeText;
    
    return makeGeminiRequest($prompt, $config);
}

// API endpoints
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');
    
    $data = json_decode(file_get_contents('php://input'), true);
    
    try {
        if (!isset($data['action'])) {
            throw new Exception('Action parameter is required');
        }
        
        if (!isset($data['recipeText']) || empty(trim($data['recipeText']))) {
            throw new Exception('Recipe text is required and cannot be empty');
        }
        
        switch ($data['action']) {
            case 'analyze':
                $result = analyzeRecipe($data['recipeText']);
                break;
            case 'variations':
                $result = generateRecipeVariations($data['recipeText']);
                break;
            default:
                throw new Exception('Invalid action. Supported actions: analyze, variations');
        }
        
        echo json_encode(['success' => true, 'result' => $result]);
        
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
}
?>