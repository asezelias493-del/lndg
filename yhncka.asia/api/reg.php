<?php
session_start();
header('Content-Type: application/json');

// 数据库配置
$host = 'localhost';
$dbname = 'ai律师';
$user = 'ai律师';
$pass = 'PftAFrdLwTEddRh6';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    echo json_encode(["code" => 0, "msg" => "数据库连接失败"]);
    exit;
}

// 接收参数
$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');
$repassword = trim($_POST['repassword'] ?? '');

// 校验
if (empty($username) || empty($password) || empty($repassword)) {
    echo json_encode(["code" => 0, "msg" => "请填写完整信息"]);
    exit;
}

if ($password !== $repassword) {
    echo json_encode(["code" => 0, "msg" => "两次密码不一致"]);
    exit;
}

// 检查账号是否存在
$check = $pdo->prepare("SELECT id FROM users WHERE username = ?");
$check->execute([$username]);
if ($check->fetch()) {
    echo json_encode(["code" => 0, "msg" => "账号已存在"]);
    exit;
}

// 插入用户
// 绑定邀请人（代理）
$invite_code = trim($_POST['invite_code'] ?? '');
$invite_uid = 0;

if ($invite_code) {
    $findAgent = $pdo->prepare("SELECT id FROM users WHERE username=? AND role=2");
    $findAgent->execute([$invite_code]);
    $agent = $findAgent->fetch();
    if ($agent) {
        $invite_uid = $agent['id'];
    }
}

$stmt = $pdo->prepare("INSERT INTO users(username,password,role,balance,order_count,invite_uid) VALUES(?,?,1,0.00,0,?)");
$stmt->execute([$username, $password, $invite_uid]);

echo json_encode(["code" => 1, "msg" => "注册成功，请登录！"]);
?>