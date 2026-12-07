<?php
require_once '../config/database.php';

// Hapus remember token jika ada
if (!empty($_COOKIE['servispro_remember'])) {
    $token = $_COOKIE['servispro_remember'];
    try {
        $pdo->prepare("DELETE FROM remember_tokens WHERE token = ?")->execute([$token]);
    } catch (Exception $e) {}
    setcookie('servispro_remember', '', time() - 3600, '/');
}

session_destroy();
header('Location: ../pages/login.php');
exit;
