<?php
include 'config.php';
if (empty($_SESSION['user_id'])) { die("Нужно войти!"); }

$message = $conn->real_escape_string($_POST['message']);
$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("INSERT INTO comments (user_id, message) VALUES (?, ?)");
$stmt->bind_param("is", $user_id, $message);
$stmt->execute();

header("Location: index.php");
exit;
?>
