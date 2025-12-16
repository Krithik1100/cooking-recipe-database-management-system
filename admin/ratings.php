<?php
session_start();
require_once '../config.php';

// Check if user is logged in and is admin
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: ../login.php");
    exit();
}

// Handle rating submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $recipe_id = $_POST['recipe_id'];
    $user_id = $_POST['user_id'];
    $rating_value = $_POST['rating_value'];

    // Insert rating
    $stmt = $conn->prepare("INSERT INTO ratings (recipe_id, user_id, rating_value) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $recipe_id, $user_id, $rating_value);

    if ($stmt->execute()) {
        $success_msg = "Rating added successfully!";
    } else {
        $error_msg = "Error adding rating: " . $conn->error;
    }
    $stmt->close();
}

// Get all recipes for dropdown
$recipes_query = "SELECT id, title FROM recipes";
$recipes_result = $conn->query($recipes_query);

// Get all users for dropdown
$users_query = "SELECT id, username FROM users";
$users_result = $conn->query($users_query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Rating - Admin Panel</title>
    <link rel="stylesheet" type="text/css" href="../css/style.css">
    <style>
        .rating-form {
            max-width: 600px;
            margin: 20px auto;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .rating-input {
            margin: 10px 0;
        }
        .rating-stars {
            font-size: 24px;
        }
        .rating-stars input[type="radio"] {
            display: none;
        }
        .rating-stars label {
            cursor: pointer;
            color: #ddd;
        }
        .rating-stars input[type="radio"]:checked ~ label {
            color: gold;
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>
    
    <div class="rating-form">
        <h2>Add Rating</h2>
        
        <?php if (isset($success_msg)) { ?>
            <div class="success-message"><?php echo $success_msg; ?></div>
        <?php } ?>
        
        <?php if (isset($error_msg)) { ?>
            <div class="error-message"><?php echo $error_msg; ?></div>
        <?php } ?>

        <form method="POST" action="">
            <div class="rating-input">
                <label for="recipe_id">Select Recipe:</label>
                <select name="recipe_id" id="recipe_id" required>
                    <option value="">Select a recipe</option>
                    <?php while($recipe = $recipes_result->fetch_assoc()) { ?>
                        <option value="<?php echo $recipe['id']; ?>"><?php echo $recipe['title']; ?></option>
                    <?php } ?>
                </select>
            </div>

            <div class="rating-input">
                <label for="user_id">Select User:</label>
                <select name="user_id" id="user_id" required>
                    <option value="">Select a user</option>
                    <?php while($user = $users_result->fetch_assoc()) { ?>
                        <option value="<?php echo $user['id']; ?>"><?php echo $user['username']; ?></option>
                    <?php } ?>
                </select>
            </div>

            <div class="rating-input rating-stars">
                <label>Rating:</label>
                <input type="radio" name="rating_value" id="star5" value="5" required>
                <label for="star5">★</label>
                <input type="radio" name="rating_value" id="star4" value="4">
                <label for="star4">★</label>
                <input type="radio" name="rating_value" id="star3" value="3">
                <label for="star3">★</label>
                <input type="radio" name="rating_value" id="star2" value="2">
                <label for="star2">★</label>
                <input type="radio" name="rating_value" id="star1" value="1">
                <label for="star1">★</label>
            </div>

            <div class="rating-input">
                <button type="submit" class="btn">Add Rating</button>
            </div>
        </form>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html>
