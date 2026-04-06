<?php
session_start();
include '../config.php';
header('Content-Type: application/json');

$r = $pdo->query("SELECT * FROM cms WHERE id=1")->fetch(PDO::FETCH_ASSOC);

echo json_encode([
    'notice' => $r['notice'] ?? '',
    'service' => $r['service'] ?? ''
]);
?>