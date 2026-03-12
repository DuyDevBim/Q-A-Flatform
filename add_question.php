<?php
session_start();
include 'includes/db_connection.php';

if (!isset($_SESSION['user_id'])) {
    header('location:login.php');
    exit();
}

$message = "";

// Get list of modules
$modules = [];
try {
    $sql = "SELECT * FROM modules ORDER BY create_at DESC";
    $stmt = $pdo->query($sql);
    $modules = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $message = "Error fetching modules: " . $e->getMessage();
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $question = $_POST['question'];
    $module = $_POST['module'];
    $user_id = $_SESSION['user_id']; 
    
    // Image processing
    $image_path = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $upload_dir = 'uploads/';
        $image_path = $upload_dir . basename($_FILES['image']['name']);
        
        
        if (move_uploaded_file($_FILES['image']['tmp_name'], $image_path)) {
            $message = "Image uploaded successfully!";
        } else {
            $message = "Failed to upload image.";
        }
    }
    
    try {
        $sql = "INSERT INTO questions (question, image_path, user_id, module_id, create_at) VALUES (:question, :image_path, :user_id, :module_id, NOW())";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':question' => $question,
            ':image_path' => $image_path,
            ':user_id' => $user_id,
            ':module_id' => $module
        ]);
        $message = "Question posted successfully!";
    } catch (PDOException $e) {
        $message = "Error posting question: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Add Question</title>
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
        
        .post-form {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            margin: 20px auto;
            max-width: 600px;
        }
        
        .post-form select{
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 4px;
            border: 1px solid #ccc;
        }
        .post-form textarea,
        .post-form input[type="file"] {
            width: 96%;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 4px;
            border: 1px solid #ccc;
        }

        .post-form button {
            background-color: #2A3F54;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .post-form button:hover {
            background-color: #1A2C3C;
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

    <div class="post-form">
        <h2>Create a Question</h2>
        <form action="" method="POST" enctype="multipart/form-data">
            <textarea name="question" placeholder="Ask your question..." required></textarea>
            <select name="module" required>
                <?php foreach ($modules as $module): ?>
                    <option value="<?= $module['id'] ?>"><?= $module['module_name'] ?></option>
                <?php endforeach; ?>
            </select>
            <input type="file" name="image">
            <button type="submit">Post Question</button>
        </form>
        <?php if ($message): ?>
            <p><?= $message ?></p>
        <?php endif; ?>
    </div>
</body>
</html>




