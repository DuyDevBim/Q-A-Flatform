<?php

session_start();

if(!isset($_SESSION['user_id'])){
    header('location:login.php');
}

?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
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
            text-align: center; 
            padding: 15px 0; 
        }

        .navbar a {
            display: inline-block; 
            color: #f2f2f2;
            text-align: center;
            padding: 18px 25px; 
            text-decoration: none;
            font-size: 20px; 
            margin: 0 15px; 
        }

        .navbar a:hover {
            background-color: #1A2A3B; 
            color: #ffffff;
            border-radius: 5px; 
        }

        .main-content {
            padding: 30px; 
            text-align: center;
        }

        h1 {
            font-size: 2.5em; 
            color: #2A3F54; 
            margin-top: 20px; 
        }
    </style>
</head>

<body>

    <div class="navbar">
        <a href="home.php">Home</a>
        <a href="add_question.php">Add Question</a>
        <a href="question_list.php">Question List</a>
        <a href="my_question.php">My Question</a>
        <a href="profile.php">Profile</a>
        <a href="logout.php">Log Out</a>
    </div>

    <div class="main-content">
        <h1>Welcome to Dashboard </h1>
    </div>

</body>
</html>





