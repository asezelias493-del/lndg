<?php
session_start();
include '../config.php';
header("Content-Type: application/json");

$u = $_POST['u'] ?? '';
$p = $_POST['p'] ?? '';

if(!$u || !$p){
    echo json_encode(["code"=>0,"msg"=>"请输入账号密码"]);
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE username=? AND role=2");
$stmt->execute([$u]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$user || !password_verify($p, $user['password'])){
    echo json_encode(["code"=>0,"msg"=>"账号或密码错误"]);
    exit;
}

$_SESSION['uid'] = $user['id'];
$_SESSION['username'] = $user['username'];
$_SESSION['role'] = 2;

echo json_encode(["code"=>1,"msg"=>"登录成功"]);
?>