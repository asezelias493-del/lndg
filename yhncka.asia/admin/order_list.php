<?php
session_start();
include '../config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 9) {
    header("Location: login.html");
    exit;
}

$orders = $pdo->query("SELECT o.*, u.username FROM orders o LEFT JOIN users u ON o.uid = u.id ORDER BY o.create_time DESC");
?>
<!DOCTYPE html>
<meta charset="UTF-8">
<title>订单管理</title>
<style>
body{font-family:system-ui;background:#f5f7fa;margin:0;padding:20px;}
.card{background:#fff;padding:20px;border-radius:12px;margin-bottom:20px;}
table{width:100%;border-collapse:collapse;}
th,td{padding:10px;text-align:left;border-bottom:1px solid #eee;}
a{color:#165DFF;text-decoration:none;}
.status-paid{color:green;font-weight:bold;}
.status-unpaid{color:red;font-weight:bold;}
</style>

<div class="card">
    <h1>订单管理列表</h1>
    <a href="index.php">← 返回后台</a>
</div>

<div class="card">
<table>
<tr>
    <th>订单ID</th>
    <th>用户</th>
    <th>代理ID</th>
    <th>金额</th>
    <th>支付方式</th>
    <th>状态</th>
    <th>创建时间</th>
</tr>
<?php foreach($orders as $row): ?>
<tr>
    <td><?=$row['id']?></td>
    <td><?=$row['username']?></td>
    <td><?=$row['agent_id']?></td>
    <td>¥<?=number_format($row['money'],2)?></td>
    <td><?=$row['pay_type']?></td>
    <td class="<?=$row['status']==1?'status-paid':'status-unpaid'?>">
        <?=$row['status']==1?'已支付':'未支付'?>
    </td>
    <td><?=$row['create_time']?></td>
</tr>
<?php endforeach; ?>
</table>
</div>