<?php
session_start();
include 'includes/db_connection.php';

if (!isset($_SESSION['user_id'])) {
    header('location:login.php');
    exit();
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('location:my_question.php');
    exit();
}

$post_id = $_GET['id'];
$user_id = $_SESSION['user_id'];
$message = '';

try {
    $sql = "SELECT * FROM questions WHERE id = :post_id AND user_id = :user_id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':post_id', $post_id, PDO::PARAM_INT);
    $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
    $stmt->execute();
    $post = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$post) {
        header('location:my_question.php');
        exit();
    }
} catch (PDOException $e) {
    $message = "Error fetching post: " . $e->getMessage();
}

$modules = [];
try {
    $sql = "SELECT * FROM modules ORDER BY create_at DESC";
    $stmt = $pdo->query($sql);
    $modules = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $message = "Error fetching modules: " . $e->getMessage();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $question = trim($_POST['question']);
    $module = trim($_POST['module']);
    $image_path = $post['image_path']; 

    // Check if user has uploaded new photos
    if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image'];
        $target_dir = "uploads/";
        $target_file = $target_dir . basename($image["name"]);
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Check if file is image
        if (getimagesize($image["tmp_name"]) === false) {
            $message = "File is not an image.";
        }

        // Check image file type
        if (!in_array($imageFileType, ['jpg', 'jpeg', 'png', 'gif'])) {
            $message = "Only JPG, JPEG, PNG & GIF files are allowed.";
        }

        // If everything is valid, move the file to the uploads folder and delete the old photo if any.
        if (empty($message) && move_uploaded_file($image["tmp_name"], $target_file)) {
            // If there are old photos, delete the old photos from the server.
            if (!empty($post['image_path']) && file_exists($post['image_path'])) {
                unlink($post['image_path']);
            }

            $image_path = $target_file; 
        }
    }

    if (empty($message)) {
        try {
            $sql = "UPDATE questions SET question = :question, module_id = :module_id, image_path = :image_path WHERE id = :post_id AND user_id = :user_id";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':question', $question, PDO::PARAM_STR);
            $stmt->bindParam(':module_id', $module, PDO::PARAM_INT);
            $stmt->bindParam(':image_path', $image_path, PDO::PARAM_STR);
            $stmt->bindParam(':post_id', $post_id, PDO::PARAM_INT);
            $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
            $stmt->execute();

            header('Location: my_question.php');
            exit();
        } catch (PDOException $e) {
            $message = "Error updating post: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Edit Question</title>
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

        form {
            max-width: 600px;
            margin: 20px auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            text-align: left;
        }

        label {
            display: block;
            margin-bottom: 10px;
            font-weight: bold;
        }

        input[type="text"], textarea {
            width: 97%;
            padding: 4px;
            margin-bottom: 5px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        input[type="file"] {
            margin-bottom: 15px;
        }

        button {
            background-color: #4CAF50;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background-color: #45a049;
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
        <h1>Edit Your Question</h1>

        <?php if (!empty($message)): ?>
            <p class="message"><?= $message ?></p>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <label for="question">Question:</label>
            <textarea id="question" name="question" rows="4" required><?= htmlspecialchars($post['question'], ENT_QUOTES, 'UTF-8') ?></textarea>

            <label for="module">Module:</label>
            <select name="module" required>
                <?php foreach ($modules as $mod): ?>
                    <option value="<?= $mod['id'] ?>" <?= $mod['id'] == $post['module_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($mod['module_name'], ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="image">Image:</label>
            <input type="file" id="image" name="image">
            <?php if (!empty($post['image_path'])): ?>
                <p>Current Image:</p>
                <img src="<?= htmlspecialchars($post['image_path'], ENT_QUOTES, 'UTF-8') ?>" alt="Current Image" style="max-width: 100%; height: auto;">
            <?php endif; ?>

            <button type="submit">Update Question</button>
        </form>
    </div>
</body>
</html>


