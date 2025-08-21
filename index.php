<?php include 'config.php'; ?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Гостевая книга</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h1 class="mt-3">📖 Гостевая книга</h1>

    <?php if (!empty($_SESSION['user_id'])): ?>
        <p>Вы вошли как <b><?= $_SESSION['username'] ?></b> (роль: <?= $_SESSION['role'] ?>)</p>
        <a href="logout.php" class="btn btn-dark btn-sm mb-3">Выйти</a>

        <!-- форма добавления комментария -->
        <form method="POST" action="add.php" class="mb-4">
            <textarea name="message" class="form-control mb-2" placeholder="Ваш комментарий" required></textarea>
            <button type="submit" class="btn btn-success">Отправить</button>
        </form>
    <?php else: ?>
        <a href="login.php" class="btn btn-secondary mb-3">Войти</a>
        <a href="register.php" class="btn btn-primary mb-3">Регистрация</a>
    <?php endif; ?>

    <h2>Комментарии</h2>
    <?php
    $sql = "SELECT comments.id, comments.message, comments.created_at, users.username, users.role
            FROM comments JOIN users ON comments.user_id = users.id
            ORDER BY comments.created_at DESC";
    $result = $conn->query($sql);

    while ($row = $result->fetch_assoc()) {
        $id = $row['id'];
        $user = htmlspecialchars($row['username']);
        $msg = nl2br(htmlspecialchars($row['message']));
        $date = $row['created_at'];

        echo "<div class='card mb-2'><div class='card-body'>";
        echo "<h5>$user <small class='text-muted'>($date)</small></h5>";
        echo "<p>$msg</p>";

        if (!empty($_SESSION['role']) && $_SESSION['role'] == 'admin') {
            echo "<a href='edit.php?id=$id' class='btn btn-warning btn-sm'>✏️ Редактировать</a> ";
            echo "<a href='delete.php?id=$id' class='btn btn-danger btn-sm'>❌ Удалить</a>";
        }
        echo "</div></div>";
    }
    ?>
</body>
</html>
