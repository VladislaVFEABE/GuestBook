<?php
session_start();

$host = "localhost";
$user = "root";
$pass = "";
$db   = "guestbook_db";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Ошибка подключения: " . $conn->connect_error);
}
$conn->set_charset("utf8");
?>
