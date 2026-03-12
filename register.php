<?php
include 'includes/db_connection.php';

$errorMessage = '';
$successMessage = '';

if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $email = $_POST['email'];
    $date = date('Y-m-d H:i:s');

    if ($password !== $confirm_password) {
        $errorMessage = "Passwords do not match!";
    } else {
        try {
            // Check if username or email already exists
            $check_sql = "SELECT * FROM users WHERE username = :username OR email = :email";
            $check_stmt = $pdo->prepare($check_sql);
            $check_stmt->execute([':username' => $username, ':email' => $email]);

            if ($check_stmt->rowCount() > 0) {
                $errorMessage = "Username or Email already exists. Please try again!";
            } else {
                // Hash password
                $hashed_password = password_hash($password, PASSWORD_BCRYPT);

                // Default profile image
                $profile_image = 'uploads/default_profile.png';
                if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] == 0) {
                    $upload_dir = 'uploads/';
                    $profile_image = $upload_dir . basename($_FILES['profile_image']['name']);
                    move_uploaded_file($_FILES['profile_image']['tmp_name'], $profile_image);
                }

                // Insert user into the database
                $sql = "INSERT INTO users (username, password, email, date, role, profile_image) 
                        VALUES (:username, :password, :email, :date, 'user', :profile_image)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':username' => $username,
                    ':password' => $hashed_password,
                    ':email' => $email,
                    ':date' => $date,
                    ':profile_image' => $profile_image
                ]);

                $successMessage = "Registration successful! Redirecting to login page...";
                header("refresh:2;url=login.php"); // Redirect after 2 seconds
            }
        } catch (PDOException $e) {
            $errorMessage = "Error: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
        }

        .form-container {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }

        h2 {
            margin-bottom: 20px;
            font-size: 24px;
            color: #333;
        }

        label {
            display: block;
            text-align: left;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: bold;
            color: #555;
        }

        input {
            width: 95%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
        }

        button {
            width: 100%;
            padding: 10px;
            background-color: #2c3e50;
            color: white;
            font-size: 16px;
            font-weight: bold;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background-color: #1a252f;
        }

        a {
            color: #2c3e50;
            text-decoration: none;
            font-size: 14px;
        }

        a:hover {
            text-decoration: underline;
        }

        .alternative {
            margin-top: 10px;
            font-size: 14px;
        }

        .message {
            padding: 10px;
            margin-bottom: 20px;
            font-size: 16px;
            border-radius: 5px;
        }

        .error-message {
            background-color: #e74c3c;
            color: #fff;
        }

        .success-message {
            background-color: #2ecc71;
            color: #fff;
        }
    </style>
</head>
<body>
<div class="form-container">
    <h2>Register</h2>

    <!-- Display error or success message -->
    <?php if ($errorMessage): ?>
        <div class="message error-message"><?php echo $errorMessage; ?></div>
    <?php elseif ($successMessage): ?>
        <div class="message success-message"><?php echo $successMessage; ?></div>
    <?php endif; ?>

    <form action="register.php" method="POST" enctype="multipart/form-data">
        <label for="username">Username:</label>
        <input type="text" name="username" id="username" required>

        <label for="email">Email:</label>
        <input type="email" name="email" id="email" required>

        <label for="password">Password:</label>
        <input type="password" name="password" id="password" required>

        <label for="confirm_password">Confirm Password:</label>
        <input type="password" name="confirm_password" id="confirm_password" required>

        <button type="submit" name="register">Register</button>
        <div class="alternative">
            or <a href="login.php">Login</a>
        </div>
    </form>
</div>
</body>
</html>

