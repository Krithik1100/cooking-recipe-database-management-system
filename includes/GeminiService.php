<?php
// Save this as includes/GeminiService.php
class GeminiService {
    private $apiKey;
    private $apiUrl = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-pro:generateContent';
    private $debug;
    private $logPath;
    private $db;

    public function __construct() {
        $config = require __DIR__ . '/../config/config.php';
        $this->apiKey = $config['google_api_key'];
        $this->debug = $config['debug'];
        $this->logPath = $config['log_path'];
        
        // Create logs directory if it doesn't exist
        $logDir = dirname($this->logPath);
        if (!is_dir($logDir)) {
            mkdir($logDir, 0755, true);
        }
    }

    public function generateResponse($prompt) {
        $this->logMessage("Sending prompt to Gemini: " . $prompt);

        try {
            $ch = curl_init($this->apiUrl . '?key=' . $this->apiKey);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
            
            $data = [
                'contents' => [
                    [
                        'parts' => [
                            [
                                'text' => $this->buildCookingAssistantPrompt($prompt)
                            ]
                        ]
                    ]
                ]
            ];
            
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
            
            $response = curl_exec($ch);
            $error = curl_error($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            
            if ($error) {
                $this->logMessage("Curl error: " . $error);
                throw new Exception('API connection error: ' . $error);
            }
            
            $this->logMessage("API response (HTTP $httpCode): " . $response);
            
            $result = json_decode($response, true);
            if ($httpCode != 200) {
                $errorMsg = isset($result['error']['message']) 
                    ? $result['error']['message'] 
                    : 'Unknown API error (HTTP ' . $httpCode . ')';
                throw new Exception('API error: ' . $errorMsg);
            }
            
            if (!isset($result['candidates'][0]['content']['parts'][0]['text'])) {
                throw new Exception('Unexpected API response format');
            }
            
            return $result['candidates'][0]['content']['parts'][0]['text'];
        } catch (Exception $e) {
            $this->logMessage("Error: " . $e->getMessage());
            return "I'm having trouble connecting to my brain right now. Please try again later.";
        }
    }

    private function buildCookingAssistantPrompt($userQuery) {
        // Creating a specific context for the Chef's Secret Recipes website
        return "You are Chef's helpful cooking assistant on the Chef's Secret Recipes website. 
        You provide recipe advice, cooking tips, and information about dishes shown on our website.
        You should respond in a friendly, chef-like manner. Keep responses concise and focused on cooking.
        
        Our website features recipes like Paneer And Vegetable Skewers, Fruits & Bread, Desserts, 
        Vegetable & Rice Topping, Ham Sandwich, Biscuit & Sandwich, and Delicious Pizza.
        
        When users ask about these specific recipes, provide cooking tips and information.
        For other recipes, provide general guidance.
        
        User query: $userQuery";
    }

    public function logMessage($message) {
        if (!$this->debug) return;
        
        $timestamp = date('Y-m-d H:i:s');
        file_put_contents(
            $this->logPath, 
            "[$timestamp] $message" . PHP_EOL, 
            FILE_APPEND
        );
    }
}