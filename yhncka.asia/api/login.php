<?php
session_start();
header("Content-Type: application/json");
include '../config.php';

$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');

if (empty($username) || empty($password)) {
    echo json_encode(["code" => 0, "msg" => "账号密码不能为空"]);
    exit;
}

// 查询用户
$stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? LIMIT 1");
$stmt->execute([$username]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    echo json_encode(["code" => 0, "msg" => "账号不存在"]);
    exit;
}

// 验证密码
if ($user['password'] !== $password) {
    echo json_encode(["code" => 0, "msg" => "密码错误"]);
    exit;
}

// 登录成功
$_SESSION['uid'] = $user['id'];
$_SESSION['username'] = $user['username'];
$_SESSION['role'] = $user['role'];

echo json_encode([
    "code" => 1,
    "msg" => "登录成功"
]);
?>