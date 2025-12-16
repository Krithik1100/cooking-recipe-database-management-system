<?php
session_start();
require_once '../config.php';

// Check if user is logged in and is admin
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: ../login.php");
    exit();
}

// Get all ratings with related recipe and user information
$query = "SELECT r.*, u.username, rec.title 
          FROM ratings r 
          JOIN users u ON r.user_id = u.id 
          JOIN recipes rec ON r.recipe_id = rec.id 
          ORDER BY r.created_at DESC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Ratings - Admin Panel</title>
    <link rel="stylesheet" type="text/css" href="../css/style.css">
    <style>
        .ratings-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        .ratings-table th, .ratings-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        .ratings-table th {
            background-color: #f4f4f4;
        }
        .rating-stars {
            color: gold;
        }
        .no-ratings {
            text-align: center;
            padding: 20px;
            color: #666;
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>
    
    <div class="content">
        <h2>View Ratings</h2>
        
        <?php if ($result->num_rows > 0) { ?>
            <table class="ratings-table">
                <thead>
                    <tr>
                        <th>Recipe</th>
                        <th>User</th>
                        <th>Rating</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result->fetch_assoc()) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['title']); ?></td>
                            <td><?php echo htmlspecialchars($row['username']); ?></td>
                            <td class="rating-stars">
                                <?php for($i = 1; $i <= 5; $i++) { ?>
                                    <span style="color: <?php echo $i <= $row['rating_value'] ? 'gold' : '#ddd'; ?>">★</span>
                                <?php } ?>
                            </td>
                            <td><?php echo date('Y-m-d H:i', strtotime($row['created_at'])); ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        <?php } else { ?>
            <div class="no-ratings">No ratings found</div>
        <?php } ?>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html>
