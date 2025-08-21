<?php
include 'config.php';
if ($_SESSION['role'] !== 'admin') { die("Доступ запрещён!"); }

$id = intval($_GET['id']);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $message = $conn->real_escape_string($_POST['message']);
    $stmt = $conn->prepare("UPDATE comments SET message=? WHERE id=?");
    $stmt->bind_param("si", $message, $id);
    $stmt->execute();
    header("Location: index.php");
    exit;
}

$result = $conn->query("SELECT * FROM comments WHERE id=$id");
$row = $result->fetch_assoc();
?>
<form method="POST" class="container mt-3">
    <h2>Редактировать комментарий</h2>
    <textarea name="message" class="form-control mb-2" required><?= htmlspecialchars($row['message']) ?></textarea>
    <button type="submit" class="btn btn-primary">Сохранить</button>
</form>
