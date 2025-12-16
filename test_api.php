<?php
require_once 'api/gemini.php';

$recipeText = 'Test Recipe

Ingredients:
- 1 cup flour
- 2 eggs
- 1/2 cup milk

Instructions:
1. Mix ingredients
2. Cook for 10 minutes
3. Serve hot';

try {
    $analysis = analyzeRecipe($recipeText);
    echo "Analysis:\n" . $analysis . "\n\n";
    
    $variations = generateRecipeVariations($recipeText);
    echo "Variations:\n" . $variations . "\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
