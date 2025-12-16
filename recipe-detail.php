<?php
// Include database connection
require_once 'connection/connect.php';

// Get recipe name from URL
$recipeName = isset($_GET['recipe']) ? $_GET['recipe'] : '';

// Get recipe details
$recipe = getFullRecipe($recipeName);

// If recipe not found, redirect to home page
if (!$recipe) {
    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($recipe['title_text']); ?> - Cooking Recipe System</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/recipe-detail.css">
</head>
<body>
    <?php include 'header.php'; ?>
    
    <div class="container">
        <div class="recipe-detail">
            <h1><?php echo htmlspecialchars($recipe['title_text']); ?></h1>
            
            <?php if ($recipe['image']): ?>
                <img src="<?php echo htmlspecialchars($recipe['image']); ?>" alt="<?php echo htmlspecialchars($recipe['title_text']); ?>" class="recipe-image">
            <?php endif; ?>
            
            <div class="recipe-content">
                <div class="ingredients">
                    <h2>Ingredients</h2>
                    <div class="ingredients-list">
                        <?php echo nl2br(htmlspecialchars($recipe['ing_text'])); ?>
                    </div>
                </div>
                
                <div class="instructions">
                    <h2>Instructions</h2>
                    <div class="instructions-list">
                        <?php echo nl2br(htmlspecialchars($recipe['disc'])); ?>
                    </div>
                </div>
                
                <div class="ai-analysis" id="aiAnalysis">
                    <h2>AI Recipe Analysis</h2>
                    <div class="analysis-loading">
                        <p>Loading AI analysis...</p>
                    </div>
                    <div class="analysis-content" style="display: none;">
                        <div id="nutrition-info"></div>
                        <div id="cooking-tips"></div>
                        <div id="substitutions"></div>
                        <div id="serving-suggestions"></div>
                    </div>
                </div>
                
                <div class="recipe-variations" id="recipeVariations">
                    <h2>Recipe Variations</h2>
                    <div class="variations-loading">
                        <p>Generating recipe variations...</p>
                    </div>
                    <div class="variations-content" style="display: none;">
                        <div id="variation-list"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php include 'footer.php'; ?>
    
    <script src="js/main.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const recipeText = `<?php echo json_encode(
            $recipe['title_text'] . '\n\n' . 
            'Ingredients:\n' . $recipe['ing_text'] . '\n\n' . 
            'Instructions:\n' . $recipe['disc']
        ); ?>`;

        // Function to fetch AI analysis
        async function fetchAIAnalysis() {
            try {
                const response = await fetch('api/gemini.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        action: 'analyze',
                        recipeText: recipeText
                    })
                });

                const data = await response.json();
                if (data.success) {
                    const analysisContent = document.querySelector('.analysis-content');
                    analysisContent.style.display = 'block';
                    document.querySelector('.analysis-loading').style.display = 'none';
                    
                    // Parse and display the analysis
                    const analysis = data.result;
                    document.getElementById('nutrition-info').innerHTML = 
                        '<h3>Nutritional Information</h3>' + 
                        analysis.split('1. Nutritional information')[1].split('2. Cooking tips')[0];
                    document.getElementById('cooking-tips').innerHTML = 
                        '<h3>Cooking Tips</h3>' + 
                        analysis.split('2. Cooking tips')[1].split('3. Potential ingredient substitutions')[0];
                    document.getElementById('substitutions').innerHTML = 
                        '<h3>Ingredient Substitutions</h3>' + 
                        analysis.split('3. Potential ingredient substitutions')[1].split('4. Storage and serving suggestions')[0];
                    document.getElementById('serving-suggestions').innerHTML = 
                        '<h3>Serving Suggestions</h3>' + 
                        analysis.split('4. Storage and serving suggestions')[1];
                }
            } catch (error) {
                console.error('Error fetching AI analysis:', error);
            }
        }

        // Function to fetch recipe variations
        async function fetchRecipeVariations() {
            try {
                const response = await fetch('api/gemini.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        action: 'variations',
                        recipeText: recipeText
                    })
                });

                const data = await response.json();
                if (data.success) {
                    const variationsContent = document.querySelector('.variations-content');
                    variationsContent.style.display = 'block';
                    document.querySelector('.variations-loading').style.display = 'none';
                    
                    // Parse and display the variations
                    const variations = data.result;
                    document.getElementById('variation-list').innerHTML = variations;
                }
            } catch (error) {
                console.error('Error fetching recipe variations:', error);
            }
        }

        // Fetch both AI analysis and variations
        fetchAIAnalysis();
        fetchRecipeVariations();
    });
    </script>
</body>
</html>
