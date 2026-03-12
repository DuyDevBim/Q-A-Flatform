<?php
session_start();
include 'includes/db_connection.php';

if (!isset($_SESSION['user_id'])) {
    header('location:login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$message = '';

try {
    // Get the list of posts of the current user
    $sql = "SELECT * FROM questions WHERE user_id = :user_id ORDER BY create_at DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
    $stmt->execute();
    $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $message = "Error fetching posts: " . $e->getMessage();
}

if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $question_id = $_GET['delete'];

    try {
        $sql = "DELETE FROM questions WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id' => $question_id]);
        $message = "Question deleted successfully!";
    } catch (PDOException $e) {
        $message = "Error: " . $e->getMessage();
    }
}

?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>My Questions</title>
    <style>
        /* CSS */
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

        .post {
            background: #fff;
            padding: 20px;
            margin: 20px auto;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            text-align: left;
        }

        .post h2 {
            font-size: 1.5em;
            color: #2A3F54;
        }

        .post p {
            font-size: 1em;
            color: #555;
        }

        .post .actions {
            margin-top: 10px;
            text-align: right;
        }

        .post .actions a {
            text-decoration: none;
            padding: 8px 15px;
            margin-left: 10px;
            border-radius: 5px;
            color: #fff;
        }

        .post .actions a.edit {
            background-color: #4CAF50;
        }

        .post .actions a.edit:hover {
            background-color: #45a049;
        }

        .post .actions a.delete {
            background-color: #f44336;
        }

        .post .actions a.delete:hover {
            background-color: #da190b;
        }

        .message {
            color: red;
            margin-bottom: 20px;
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
        <h1>My Questions</h1>

        <?php if (!empty($message)): ?>
            <p class="message"><?= $message ?></p>
        <?php endif; ?>

        <?php if ($posts): ?>
            <?php foreach ($posts as $post): ?>
                <div class="post">
                    <h2><?= htmlspecialchars($post['question'], ENT_QUOTES, 'UTF-8') ?></h2>
                    <?php if (!empty($post['image_path'])): ?>
                        <img src="<?= htmlspecialchars($post['image_path'], ENT_QUOTES, 'UTF-8') ?>" alt="Post Image" style="width:100%; margin-top:10px; border-radius:8px;">
                    <?php endif; ?>
                    
                    <div class="actions">
                        <a href="edit_question.php?id=<?= $post['id'] ?>" class="edit">Edit</a>
                        <a class="delete" href="my_question.php?delete=<?= htmlspecialchars($post['id']) ?>" onclick="return confirm('Are you sure you want to delete this question?');">Delete</a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No questions posted yet!</p>
        <?php endif; ?>
    </div>
</body>
</html>

