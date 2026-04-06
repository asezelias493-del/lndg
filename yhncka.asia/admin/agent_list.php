<?php
session_start();
include '../config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 9) {
    header("Location: login.html");
    exit;
}

$agents = $pdo->query("SELECT * FROM users WHERE role=2 ORDER BY id DESC");
?>
<!DOCTYPE html>
<meta charset="UTF-8">
<title>代理管理</title>
<style>
body{font-family:system-ui;background:#f5f7fa;margin:0;padding:20px;}
.card{background:#fff;padding:20px;border-radius:12px;margin-bottom:20px;}
table{width:100%;border-collapse:collapse;}
th,td{padding:10px;text-align:left;border-bottom:1px solid #eee;}
a{color:#165DFF;text-decoration:none;}
.btn{background:#165DFF;color:#fff;padding:5px 10px;border-radius:5px;}
</style>

<div class="card">
    <h1>代理列表</h1>
    <a href="index.php">← 返回后台</a>
</div>

<div class="card">
<table>
<tr>
    <th>ID</th>
    <th>代理账号</th>
    <th>操作</th>
</tr>
<?php foreach($agents as $row): ?>
<tr>
    <td><?=$row['id']?></td>
    <td><?=$row['username']?></td>
    <td>
        <a href="agent_detail.php?id=<?=$row['id']?>" class="btn">查看明细</a>
    </td>
</tr>
<?php endforeach; ?>
</table>
</div>