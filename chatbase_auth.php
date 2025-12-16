<?php
// This file handles secure user verification for Chatbase

// Get user ID from request
$userId = isset($_POST['userId']) ? $_POST['userId'] : '';

if (empty($userId)) {
    echo json_encode(['error' => 'User ID is required']);
    exit;
}

// Your secret key - keep this secure
$secretKey = '2vkq0ybn20dh73mrn818spu3a3mnzqmm';

// Generate hash
$hash = hash_hmac('sha256', $userId, $secretKey);

// Return the hash
echo json_encode(['signature' => $hash]);
?>