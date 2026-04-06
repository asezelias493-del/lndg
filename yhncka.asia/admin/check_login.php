<?php
session_start();
include "../config.php";
header("Content-Type:application/json");

$u = trim($_POST['u'] ?? '');
$p = trim($_POST['p'] ?? '');

if(empty($u)||empty($p)){
  echo json_encode(["code"=>0,"msg"=>"账号密码不能为空"]);exit;
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE username=? AND role=9");
$stmt->execute([$u]);
$admin = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$admin){
  echo json_encode(["code"=>0,"msg"=>"不是管理员账号"]);exit;
}
if(!password_verify($p,$admin['password'])){
  echo json_encode(["code"=>0,"msg"=>"密码错误"]);exit;
}

$_SESSION['uid'] = $admin['id'];
$_SESSION['role'] = 9;
$_SESSION['username'] = $admin['username'];

echo json_encode(["code"=>1,"msg"=>"登录成功"]);
?>