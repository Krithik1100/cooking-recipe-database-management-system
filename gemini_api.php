<?php
// Gemini API integration for cooking recipe chatbot
header('Content-Type: application/json');

// Load environment variables from .env file
$env_file = __DIR__ . '/.env';
if (file_exists($env_file)) {
    $lines = file($env_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos($line, '=') !== false && strpos($line, '#') !== 0) {
            list($key, $value) = explode('=', $line, 2);
            $_ENV[trim($key)] = trim($value);
            putenv(sprintf('%s=%s', trim($key), trim($value)));
        }
    }
}

// Get API key from environment variable
$api_key = getenv('GOOGLE_API_KEY');

// Process the incoming chat request
$request_body = file_get_contents('php://input');
$data = json_decode($request_body, true);

$user_message = isset($data['message']) ? $data['message'] : '';

if (empty($user_message)) {
    echo json_encode(['response' => 'Please enter a message']);
    exit;
}

// Prepare the request to Gemini API
$url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-pro:generateContent?key=' . $api_key;

$request_data = [
    'contents' => [
        [
            'parts' => [
                [
                    'text' => 'You are a helpful cooking assistant for a recipe website. Answer questions about recipes, cooking techniques, and food. If asked about a recipe, provide detailed instructions and ingredients. Keep responses concise and focused on cooking. ' . $user_message
                ]
            ]
        ]
    ],
    'generationConfig' => [
        'temperature' => 0.7,
        'topK' => 40,
        'topP' => 0.95,
        'maxOutputTokens' => 1000,
    ]
];

// Initialize cURL session
$ch = curl_init($url);

// Set cURL options
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($request_data));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json'
]);

// Execute cURL request
$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

// Process the response
if ($http_code == 200) {
    $response_data = json_decode($response, true);
    
    // Extract the generated text from Gemini's response
    $ai_response = '';
    if (isset($response_data['candidates'][0]['content']['parts'][0]['text'])) {
        $ai_response = $response_data['candidates'][0]['content']['parts'][0]['text'];
    } else {
        $ai_response = "I'm sorry, I couldn't generate a response at this time.";
    }
    
    echo json_encode(['response' => $ai_response]);
} else {
    echo json_encode(['response' => 'Error communicating with AI service. Please try again later.']);
}
?>