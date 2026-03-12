<?php
include 'includes/db_connection.php';

session_start();
$errorMessage = '';

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username = :username";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':username' => $username]);

    if ($stmt->rowCount() > 0) {
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] === 'admin') {
                header("Location: admin.php");
            } else {
                header("Location: index.php");
            }
            exit();
        } else {
            $errorMessage = "Incorrect password. Please try again!";
        }
    } else {
        $errorMessage = "User not found. Please try again!";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f4f4f4;
        height: 100vh;
        margin: 0;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .login-container {
        background: #fff;
        padding: 30px;
        border-radius: 8px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        width: 350px;
        text-align: center; 
    }

    h1 {
        text-align: center;
        color: #2A3F54;
        margin-bottom: 20px;
    }

    label {
        font-weight: bold;
        margin-bottom: 5px;
        display: block;
        text-align: left; 
    }

    input[type="text"], input[type="password"] {
        width: 94%;
        padding: 10px;
        margin-bottom: 20px;
        border: 1px solid #ddd;
        border-radius: 5px;
        font-size: 16px;
    }

    button {
        width: 100%;
        padding: 12px;
        background-color: #2A3F54;
        color: #fff;
        border: none;
        border-radius: 5px;
        font-size: 16px;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    button:hover {
        background-color: #1A2A3B;
    }

    a {
        text-decoration: none;
        color: #2A3F54;
        display: block;
        margin-top: 15px;
        font-size: 14px;
    }

    a:hover {
        text-decoration: underline;
    }

    /* Error message styling */
    .error-message {
        color: #fff;
        background-color: #e74c3c;
        padding: 10px;
        margin-bottom: 20px;
        border-radius: 5px;
        font-size: 14px;
        display: <?php echo $errorMessage ? 'block' : 'none'; ?>;
    }
</style>

</head>
<body>

<div class="login-container">
    <h1>Login</h1>

    <!-- Error message -->
    <div class="error-message"><?php echo $errorMessage; ?></div>

    <form method="POST" action="login.php">
        <label for="username">Username:</label>
        <input type="text" name="username" id="username" required>

        <label for="password">Password:</label>
        <input type="password" name="password" id="password" required>

        <button type="submit" name="login">Login</button>
        <a href="register.php">Register</a>
    </form>
</div>

</body>
</html>


