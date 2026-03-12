<?php
session_start();
include 'includes/db_connection.php';

if (!isset($_SESSION['user_id'])) {
    header('location:login.php');
    exit();
}

$posts = [];
try {
    $sql = "SELECT q.*, u.username, m.module_name 
    FROM questions q 
    JOIN users u ON q.user_id = u.id 
    JOIN modules m ON q.module_id = m.id 
    ORDER BY q.create_at DESC";
    $stmt = $pdo->query($sql);
    $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $message = "Error fetching posts: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Question List</title>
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
            border-radius: 5px;
        }

        .post-container {
            width: 100%;
            max-width: 800px;
            margin: 20px auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .post {
            margin-bottom: 30px;
            padding: 15px;
            border-bottom: 1px solid #ddd;
        }

        .post h3 {
            font-size: 20px;
            margin-bottom: 10px;
            color: #333;
        }

        .post .module-name {
            font-size: 14px;
            color: #555;
            margin-bottom: 10px;
        }

        .post img {
            max-width: 100%;
            height: auto;
            margin: 30px 0px;
            border-radius: 8px;
        }

        .post .post-author {
            font-weight: bold;
            color: #2A3F54;
        }

        .post .post-time {
            font-size: 12px;
            color: #888;
            margin-top: 5px;
        }

        /* CSS cho phần comment */
        .comment-container {
            margin-top: 20px;
            padding-top: 10px;
            border-top: 1px solid #ddd;
        }

        .comment {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }

        .comment img {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            margin-right: 10px;
        }

        .comment .content {
            font-size: 14px;
        }

        .comment-form textarea {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
            border-radius: 4px;
            border: 1px solid #ccc;
        }

        .comment-form button {
            background-color: #2A3F54;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 10px;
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
    
    <?php if (!empty($posts)): ?>
        <?php foreach ($posts as $post): ?>
            <div class="post-container">
                <div class="post">
                    <div class="post-author">Post by:   <?= $post['username'] ?></div>
                    <div class="module-name">Module:    <?= $post['module_name'] ?></div>
                    <h3><?= $post['question'] ?></h3>
                    <?php if ($post['image_path']): ?>
                        <img src="<?= $post['image_path'] ?>" alt="Post Image">
                    <?php endif; ?>
                </div>
              
                <div class="comment-container">
                    <?php
                    $comments = [];
                    try {
                        $sql = "SELECT c.*, u.username, u.profile_image 
                        FROM comments c 
                        JOIN users u ON c.user_id = u.id 
                        WHERE c.question_id = ? 
                        ORDER BY c.create_at ASC";
                        $stmt = $pdo->prepare($sql);
                        $stmt->execute([$post['id']]);
                        $comments = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    } catch (PDOException $e) {
                        echo "Error fetching comments: " . $e->getMessage();
                    }
                    ?>
                    <?php foreach ($comments as $comment): ?>
                        <div class="comment">
                            <img src="<?= $comment['profile_image'] ?>" alt="User Avatar">
                            <div class="content">
                                <strong><?= $comment['username'] ?>:</strong>
                                <p><?= $comment['comment'] ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <form action="comment.php" method="POST" class="comment-form">
                        <textarea name="comment" placeholder="Add your comment..." required></textarea>
                        <input type="hidden" name="question_id" value="<?= $post['id'] ?>">
                        <button type="submit">Add Comment</button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>No questions found.</p>
    <?php endif; ?>
</body>
</html>












