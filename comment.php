<?php
session_start();
include 'includes/db_connection.php';

if (!isset($_SESSION['user_id'])) {
    header('location:login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $comment = $_POST['comment'];
    $question_id = $_POST['question_id'];
    $user_id = $_SESSION['user_id'];

    try {
        $sql = "INSERT INTO comments (comment, user_id, question_id, create_at) VALUES (:comment, :user_id, :question_id, NOW())";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':comment' => $comment,
            ':user_id' => $user_id,
            ':question_id' => $question_id
        ]);
        header("Location: question_list.php");
    } catch (PDOException $e) {
        echo "Error adding comment: " . $e->getMessage();
    }
}
