<?php
require_once 'connection/config.php';

header('Content-Type: application/json');

$recipe_id = $_GET['id'] ?? null;

if (!$recipe_id) {
    http_response_code(400);
    echo json_encode(['error' => 'Recipe ID is required']);
    exit;
}

$recipe = getRecipeDetails($recipe_id);

if (!$recipe) {
    http_response_code(404);
    echo json_encode(['error' => 'Recipe not found']);
    exit;
}

echo json_encode($recipe);
