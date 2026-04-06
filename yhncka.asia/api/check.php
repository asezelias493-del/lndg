<?php
include "../config.php";
$isLogin = isset($_SESSION['uid']) ? 1 : 0;
$role = $isLogin ? ($_SESSION['role'] ?? 0) : 0;
echo json_encode(['login' => $isLogin, 'role' => $role]);
?>