<?php
include 'config.php';
if ($_SESSION['role'] !== 'admin') { die("Доступ запрещён!"); }

$id = intval($_GET['id']);
$stmt = $conn->prepare("DELETE FROM comments WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: index.php");
exit;
?>
