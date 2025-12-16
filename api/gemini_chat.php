<?php
// Save this as api/gemini_chat.php
header('Content-Type: application/json');
require_once __DIR__ . '/../includes/GeminiService.php';

try {
    // Get the request data
    $data = json_decode(file_get_contents('php://input'), true);
    $query = isset($data['query']) ? trim($data['query']) : '';
    
    if (empty($query)) {
        throw new Exception('Query parameter is required');
    }
    
    $gemini = new GeminiService();
    $response = $gemini->generateResponse($query);
    
    // Detect response type based on content
    $responseType = 'general';
    if (stripos($response, 'ingredient') !== false) {
        $responseType = 'ingredient';
    } elseif (stripos($response, 'recipe') !== false || 
             stripos($response, 'cook') !== false || 
             stripos($response, 'dish') !== false) {
        $responseType = 'recipe';
    } elseif (stripos($response, 'tip') !== false || 
             stripos($response, 'advice') !== false) {
        $responseType = 'tip';
    }
    
    echo json_encode([
        'success' => true,
        'data' => [
            'message' => $response,
            'type' => $responseType
        ]
    ]);

} catch (Exception $e) {
    // Log the error
    file_put_contents(
        __DIR__ . '/../logs/chatbot.log',
        '[' . date('Y-m-d H:i:s') . '] API Error: ' . $e->getMessage() . PHP_EOL,
        FILE_APPEND
    );
    
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}