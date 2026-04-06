<?php
session_start();
include '../config.php';
header("Content-Type: application/json");

if(!isset($_SESSION['uid'])){
    echo json_encode(["code"=>0,"msg"=>"请先登录"]);
    exit;
}

$uid = $_SESSION['uid'];
$act = $pdo->query("SELECT * FROM recharge_active WHERE id=1")->fetch();

// 到账赠送金额
$pdo->prepare("UPDATE users SET balance = balance + ? WHERE id=?")
    ->execute([$act['give_money'], $uid]);

echo json_encode([
    "code"=>1,
    "msg"=>"充值成功！赠送金额 ¥".$act['give_money']." 已到账"
]);
?>