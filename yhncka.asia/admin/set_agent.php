<?php
session_start();
include '../config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 9) {
    header("Location: login.html");
    exit;
}

$id = $_GET['id'] ?? 0;
if ($id > 0) {
    $pdo->prepare("UPDATE users SET role=2 WHERE id=?")->execute([$id]);
}

header("Location: user_list.php");