<?php
session_start();
require_once '../config.php';

// Check if user is logged in and is admin
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: ../login.php");
    exit();
}
?>

<header>
    <nav>
        <ul>
            <li><a href="index.php">Dashboard</a></li>
            <li><a href="recipes.php">Recipes</a></li>
            <li><a href="users.php">Users</a></li>
            <li><a href="ratings.php">Add Rating</a></li>
            <li><a href="view_ratings.php">View Ratings</a></li>
            <li><a href="../logout.php">Logout</a></li>
        </ul>
    </nav>
</header>

<div class="content">
