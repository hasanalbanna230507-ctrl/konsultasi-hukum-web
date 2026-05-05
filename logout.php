<?php
session_start();
require_once 'config/database.php';

$log = $pdo->prepare("INSERT INTO log_aktivitas (admin_username, aksi) VALUES (:user, :aksi)");
$log->execute(['user' => $_SESSION['admin_username'] ?? 'unknown', 'aksi' => 'Logout']);

session_destroy();
header('Location: login.php');
exit;
?>