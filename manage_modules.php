<?php
session_start();
include 'includes/db_connection.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('location:login.php');
    exit();
}

$message = "";

// Add module
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_module'])) {
    $module_name = $_POST['module_name'];

    try {
        $sql = "INSERT INTO modules (module_name, create_at) VALUES (:module_name, NOW())";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':module_name' => $module_name]);
        $message = "Module added successfully!";
    } catch (PDOException $e) {
        $message = "Error: " . $e->getMessage();
    }
}

if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $module_id = $_GET['delete'];

    try {
        // Delete comment related this question
        $sql = "DELETE FROM comments WHERE question_id IN (SELECT id FROM questions WHERE module_id = :module_id)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':module_id' => $module_id]);

        // Delete question related this module
        $sql = "DELETE FROM questions WHERE module_id = :module_id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':module_id' => $module_id]);

        // Delete module
        $sql = "DELETE FROM modules WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id' => $module_id]);

        $message = "Module deleted successfully!";
    } catch (PDOException $e) {
        $message = "Error: " . $e->getMessage();
    }
}



// Lấy danh sách các module
$modules = [];
try {
    $sql = "SELECT * FROM modules ORDER BY create_at DESC";
    $stmt = $pdo->query($sql);
    $modules = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $message = "Error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Modules</title>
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

        form {
            margin-bottom: 20px;
        }

        label {
            font-weight: bold;
            display: block;
            margin: 10px 0 5px;
        }

        input[type="text"], button {
            width: 100%;
            padding: 10px;
            margin: 5px 0 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            background-color: #2A3F54;
            color: #fff;
            border: none;
            cursor: pointer;
        }

        button:hover {
            background-color: #1A2A3B;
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

        .message {
            font-size: 1em;
            color: green;
            margin-bottom: 10px;
        }
        .delete-btn {
            color: red;
            text-decoration: none;
            font-weight: bold;
        }

        .error {
            color: red;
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
    <h1>Manage Modules</h1>

    <?php if (!empty($message)): ?>
        <p class="message"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <form method="POST">
        <label for="module_name">Add New Module:</label>
        <input type="text" name="module_name" id="module_name" required>
        <button type="submit" name="add_module">Add Module</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Module Name</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($modules as $module): ?>
                <tr>
                    <td><?= htmlspecialchars($module['id']) ?></td>
                    <td><?= htmlspecialchars($module['module_name']) ?></td>
                    <td><?= htmlspecialchars($module['create_at']) ?></td>
                    <td>
                        <a class="delete-btn" href="manage_modules.php?delete=<?= htmlspecialchars($module['id']) ?>" onclick="return confirm('Are you sure you want to delete this module?');">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>
</html>
