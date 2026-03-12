<?php
session_start();
include 'includes/db_connection.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('location:login.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }

        .navbar {
            background-color: #2A3F54;
            overflow: hidden;
            display: flex; 
            justify-content: center; 
            align-items: center; 
            padding: 10px 0; 
        }

        .navbar a {
            display: inline-block;
            color: #f2f2f2;
            text-align: center;
            padding: 15px 25px; 
            text-decoration: none;
            font-size: 18px;
            border-radius: 5px; 
            margin: 0 10px; 
            transition: background-color 0.3s ease;
        }

        .navbar a:hover {
            background-color: #1A2A3B;
        }

        .main-content {
            padding: 30px;
            text-align: center;
        }

        h1 {
            font-size: 2.5em;
            color: #2A3F54;
            margin-bottom: 30px;
        }
    </style>
</head>
<body>

<div class="navbar">
    <a href="manage_users.php">Manage Users</a>
    <a href="manage_questions.php">Manage Questions</a>
    <a href="manage_modules.php">Manage Modules</a>
    <a href="home.php">Home</a>
</div>

<div class="main-content">
    <h1>Welcome to Admin Dashboard</h1>
</div>

</body>
</html>
