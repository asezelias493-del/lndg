<?php
session_start();
include '../config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 9) {
    header("Location: login.html");
    exit;
}

$users = $pdo->query("SELECT * FROM users ORDER BY id DESC");
?>
<!DOCTYPE html>
<meta charset="UTF-8">
<title>用户管理</title>
<style>
body{font-family:system-ui;background:#f5f7fa;margin:0;padding:20px;}
.card{background:#fff;padding:20px;border-radius:12px;margin-bottom:20px;}
table{width:100%;border-collapse:collapse;}
th,td{padding:10px;text-align:left;border-bottom:1px solid #eee;}
a{color:#165DFF;text-decoration:none;}
.btn{background:#165DFF;color:#fff;padding:5px 10px;border-radius:5px;}
</style>

<div class="card">
    <h1>用户管理列表</h1>
    <a href="index.php">← 返回后台</a>
</div>

<div class="card">
<table>
<tr>
    <th>ID</th>
    <th>用户名</th>
    <th>身份</th>
    <th>操作</th>
</tr>
<?php foreach($users as $u): ?>
<tr>
    <td><?=$u['id']?></td>
    <td><?=$u['username']?></td>
    <td>
        <?php if($u['role']==9): ?>
            超级管理员
        <?php elseif($u['role']==2): ?>
            代理
        <?php else: ?>
            普通用户
        <?php endif; ?>
    </td>
    <td>
        <?php if($u['role']==1): ?>
            <a href="set_agent.php?id=<?=$u['id']?>" class="btn">设为代理</a>
        <?php endif; ?>
    </td>
</tr>
<?php endforeach; ?>
</table>
</div>