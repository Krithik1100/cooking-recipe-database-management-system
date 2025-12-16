<?php
// Save this as config/config.php
return [
    'google_api_key' => 'AIzaSyDbIU3hNjgPQOqL_Ie8DkYFLl20EWDphNA', // Replace with your actual API key
    'debug' => true,
    'log_path' => __DIR__ . '/../logs/chatbot.log',
    'db_connection' => [
        'host' => 'localhost', // Replace with your database host
        'user' => 'root',      // Replace with your database username
        'pass' => '',          // Replace with your database password
        'name' => 'cooking' // Replace with your database name
    ]
];