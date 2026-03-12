<?php
session_start();
include 'includes/db_connection.php';

if (!isset($_SESSION['user_id'])) {
    header('location:login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username']; 
$message = "";

$user = [];
try {
    $sql = "SELECT * FROM users WHERE id = :user_id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':user_id' => $user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $message = "Error fetching user: " . $e->getMessage();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['profile_image'])) {
    $image = $_FILES['profile_image'];
    $image_name = $image['name'];
    $image_tmp_name = $image['tmp_name'];
    $image_error = $image['error'];
    $image_size = $image['size'];

    if ($image_error === 0) {
        
        if ($image_size < 5000000) { // Size limit under 5MB
            $image_ext = pathinfo($image_name, PATHINFO_EXTENSION);
            $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];

            if (in_array(strtolower($image_ext), $allowed_ext)) {
                $new_image_name = "profile_" . time() . "." . $image_ext;
                $image_upload_path = "uploads/" . $new_image_name;

                if (move_uploaded_file($image_tmp_name, $image_upload_path)) {
                    // Update image path to database
                    try {
                        $sql = "UPDATE users SET profile_image = :profile_image WHERE id = :user_id";
                        $stmt = $pdo->prepare($sql);
                        $stmt->execute([
                            ':profile_image' => $image_upload_path,
                            ':user_id' => $user_id
                        ]);

                        // Update image to session
                        $_SESSION['profile_image'] = $image_upload_path;

                        $message = "Image uploaded successfully!";
                    } catch (PDOException $e) {
                        $message = "Error updating profile image: " . $e->getMessage();
                    }
                } else {
                    $message = "Error uploading image.";
                }
            } else {
                $message = "Invalid file type. Only JPG, JPEG, PNG, GIF are allowed.";
            }
        } else {
            $message = "File size is too large. Maximum allowed size is 5MB.";
        }
    } else {
        $message = "Error uploading image.";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>User Profile</title>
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
            padding: 18px 25px;
            text-decoration: none;
            font-size: 20px;
        }

        .navbar a:hover {
            background-color: #1A2A3B;
            color: #ffffff;
            border-radius: 5px;
        }

        .main-content {
            padding: 30px;
            max-width: 900px;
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

        .profile-info {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .profile-info img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
        }

        .profile-info p {
            font-size: 1.2em;
            margin: 10px 0;
        }

        .upload-section {
            margin-top: 20px;
            text-align: center;
        }

        .upload-section input[type="file"] {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            margin-bottom: 10px;
        }

        .message {
            margin-top: 10px;
            font-size: 1em;
            color: green;
        }

        .error {
            color: red;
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
        <h1>User Profile</h1>

        <!-- Display profile info -->
        <div class="profile-info">
            <img src="<?php echo isset($user['profile_image']) ? $user['profile_image'] : 'uploads/default.jpg'; ?>" alt="Profile Image">
            <p>Username: <?php echo htmlspecialchars($user['username']); ?></p>
            <p>Email: <?php echo htmlspecialchars($user['email']); ?></p>
        </div>

        <!-- Upload image form -->
        <div class="upload-section">
            <h2>Upload Profile Image</h2>
            <?php if ($message): ?>
                <p class="message"><?php echo $message; ?></p>
            <?php endif; ?>
            <form action="profile.php" method="post" enctype="multipart/form-data">
                <input type="file" name="profile_image" required>
                <button type="submit">Upload</button>
            </form>
        </div>
    </div>

</body>
</html>



