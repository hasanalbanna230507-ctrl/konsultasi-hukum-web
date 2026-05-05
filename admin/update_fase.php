<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: ../login.php');
    exit;
}

require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $konsultasi_id = $_POST['konsultasi_id'];
    $status = $_POST['status'];
    $catatan = trim($_POST['catatan']);
    
    $stmt = $pdo->prepare("UPDATE konsultasi SET status = :status, catatan_admin = :catatan WHERE id = :id");
    $stmt->execute([
        'status' => $status,
        'catatan' => $catatan,
        'id' => $konsultasi_id
    ]);
    
    // Catat log
    $log = $pdo->prepare("INSERT INTO log_aktivitas (admin_username, aksi) VALUES (:user, :aksi)");
    $log->execute([
        'user' => $_SESSION['admin_username'],
        'aksi' => "Update konsultasi #$konsultasi_id ke status: $status"
    ]);
    
    header('Location: detail_konsultasi.php?id=' . $konsultasi_id . '&updated=1');
    exit;
}
?>