<?php
session_start();
include 'includes/db_connection.php';


$message = "";

// Delete question
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $question_id = $_GET['delete'];

    try {

        $stmt = $pdo->prepare("DELETE FROM comments WHERE question_id = :id");
        $stmt->execute([':id' => $question_id]);
        $sql = "DELETE FROM questions WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id' => $question_id]);
        $message = "Question deleted successfully!";
    } catch (PDOException $e) {
        $message = "Error: " . $e->getMessage();
    }
}

// Get list of questions
$questions = [];
try {
    $stmt = $pdo->query('SELECT id, question FROM questions');
    $questions = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $message = "Error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Questions</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        /* Navbar CSS */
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

        /* Main content CSS */
        .main-content {
            padding: 30px;
            max-width: 800px;
            margin: auto;
            background: #fff;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            font-size: 2.5em;
            color: #2A3F54;
            margin-bottom: 20px;
        }

        .message {
            font-size: 1em;
            color: green;
            margin-bottom: 10px;
        }

        /* Table CSS */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table, th, td {
            border: 1px solid #ddd;
        }

        th, td {
            text-align: left;
            padding: 10px;
        }

        th {
            background-color: #2A3F54;
            color: #fff;
        }

        td {
            background-color: #fff;
        }

        .action-link {
            color: red;
            text-decoration: none;
            font-weight: bold;
        }

        .action-link:hover {
            text-decoration: underline;
        }

        .delete-btn {
            color: red;
            text-decoration: none;
            font-weight: bold;
        }

        .delete-btn:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="navbar">
    <a href="admin.php">Admin Dashboard</a>
    <a href="manage_users.php">Manage Users</a>
    <a href="manage_questions.php">Manage Questions</a>
    <a href="manage_modules.php">Manage Modules</a>
    <a href="index.php">Home</a>
</div>

<div class="main-content">
    <h1>Manage Questions</h1>

    <?php if (!empty($message)): ?>
        <p class="message"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <!-- Questions Table -->
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Question</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($questions as $question): ?>
                <tr>
                    <td><?= htmlspecialchars($question['id']) ?></td>
                    <td><?= htmlspecialchars($question['question']) ?></td>
                    <td>
                        <a class="delete-btn" href="manage_questions.php?delete=<?= htmlspecialchars($question['id']) ?>" onclick="return confirm('Are you sure you want to delete this question?');">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>
</html>
