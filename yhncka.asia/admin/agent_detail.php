<?php
session_start();
include '../config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 9) {
    header("Location: login.html");
    exit;
}

$id = $_GET['id'] ?? 0;
$agent = $pdo->prepare("SELECT * FROM users WHERE id=?");
$agent->execute([$id]);
$agent = $agent->fetch();

$money = $pdo->prepare("SELECT SUM(money) FROM orders WHERE agent_id=? AND status=1");
$money->execute([$id]);
$total = $money->fetchColumn() ?: 0;
?>
<!DOCTYPE html>
<meta charset="UTF-8">
<title>代理详情</title>
<style>
body{font-family:system-ui;background:#f5f7fa;margin:0;padding:20px;}
.card{background:#fff;padding:20px;border-radius:12px;margin-bottom:20px;}
</style>

<div class="card">
    <h1>代理：<?=$agent['username']?> 的业绩</h1>
    <a href="agent_list.php">← 返回代理列表</a>
</div>

<div class="card">
    <h2>总业绩：¥<?=number_format($total,2)?></h2>
</div>