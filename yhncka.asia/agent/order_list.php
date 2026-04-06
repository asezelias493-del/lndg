<?php
session_start();
include '../config.php';
if(!isset($_SESSION['role']) || $_SESSION['role']!=2){
    header("Location: login.html");
    exit;
}
$uid = $_SESSION['uid'];

// 获取当前代理的订单
$stmt = $pdo->prepare("SELECT * FROM orders WHERE agent_id=? ORDER BY id DESC");
$stmt->execute([$uid]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<meta charset="UTF-8">
<title>我的订单</title>
<style>
body{background:#f6f7fb;padding:20px;font-family:system-ui}
.card{background:#fff;padding:20px;border-radius:12px;margin-bottom:20px}
table{width:100%;border-collapse:collapse}
th,td{padding:12px;border-bottom:1px solid #eee}
a{color:#165DFF;text-decoration:none}
</style>

<div class="card">
    <h1>我的订单</h1>
    <a href="index.php">← 返回代理后台</a>
</div>

<div class="card">
<table>
<tr>
<th>订单ID</th>
<th>用户ID</th>
<th>金额</th>
<th>时间</th>
</tr>
<?php if(empty($orders)): ?>
<tr><td colspan="4">暂无订单</td></tr>
<?php else: ?>
<?php foreach($orders as $o): ?>
<tr>
<td><?=$o['id']?></td>
<td><?=$o['uid']?></td>
<td>¥<?=$o['money']?></td>
<td><?=$o['create_time']?></td>
</tr>
<?php endforeach; ?>
<?php endif; ?>
</table>
</div>