<?php
session_start();
include 'includes/db_connection.php';

// Check admin rights
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('location:login.php');
    exit();
}

$message = "";

// Handle user deletion (only allows user deletion, not admin deletion)
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $user_id = $_GET['delete'];

    try {
        // Check if user is admin or not
        $check_sql = "SELECT role FROM users WHERE id = :id";
        $check_stmt = $pdo->prepare($check_sql);
        $check_stmt->execute([':id' => $user_id]);
        $user = $check_stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && $user['role'] !== 'admin') {
            // Add command to delete related questions
            $delete_questions_sql = "DELETE FROM questions WHERE user_id = :id";
            $delete_questions_stmt = $pdo->prepare($delete_questions_sql);
            $delete_questions_stmt->execute([':id' => $user_id]);

            // Add command to delete related comments
            $delete_comments_sql = "DELETE FROM comments WHERE user_id = :id";
            $delete_comments_stmt = $pdo->prepare($delete_comments_sql);
            $delete_comments_stmt->execute([':id' => $user_id]);    

            // Delete user if not admin
            $sql = "DELETE FROM users WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':id' => $user_id]);
            $message = "User deleted successfully!";
        } else {
            $message = "Cannot delete admin account!";
        }
    } catch (PDOException $e) {
        $message = "Error: " . $e->getMessage();
    }
}

// Get list of users (filter out admin)
$users = [];
try {
    $sql = "SELECT id, username, email FROM users WHERE role != 'admin'";
    $stmt = $pdo->query($sql);
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $message = "Error: " . $e->getMessage();
}
?>


<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users</title>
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

        .error {
            color: red;
        }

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
            padding: 8px;
        }

        th {
            background-color: #2A3F54;
            color: #fff;
        }

        .action-link {
            color: red;
            text-decoration: none;
            font-weight: bold;
        }

        .action-link:hover {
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
    <h1>Manage Users</h1>

    <?php if (!empty($message)): ?>
        <p class="message"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Email</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= htmlspecialchars($user['id']) ?></td>
                    <td><?= htmlspecialchars($user['username']) ?></td>
                    <td><?= htmlspecialchars($user['email']) ?></td>
                    <td>
                        <a class="action-link" href="manage_users.php?delete=<?= htmlspecialchars($user['id']) ?>" onclick="return confirm('Are you sure you want to delete this user?');">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>
</html>

</html>
