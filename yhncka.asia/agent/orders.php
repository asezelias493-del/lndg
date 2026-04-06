<?php
session_start();
include '../config.php';
if($_SESSION['role']!=2){ header("Location: login.html"); exit; }
$uid = $_SESSION['uid'];
$orders = $pdo->prepare("SELECT * FROM orders WHERE agent_id=? ORDER BY create_time DESC");
$orders->execute([$uid]);
?>
<!DOCTYPE html>
<meta charset="UTF-8">
<title>我的订单</title>
<style>
body{background:#f6f7fb;margin:0;padding:20px;font-family:system-ui}
.card{background:#fff;padding:20px;border-radius:12px;margin-bottom:20px}
table{width:100%;border-collapse:collapse}
th,td{padding:10px;border-bottom:1px solid #eee}
a{color:#165DFF}
</style>

<div class="card">
    <h1>我的订单</h1>
    <a href="index.php">← 返回</a>
</div>

<div class="card">
<table>
<tr><th>金额</th><th>状态</th><th>时间</th></tr>
<?php while($row=$orders->fetch()): ?>
<tr>
    <td>¥<?=$row['money']?></td>
    <td><?=$row['status']==1?'已支付':'未支付'?></td>
    <td><?=$row['create_time']?></td>
</tr>
<?php endwhile; ?>
</table>
</div>