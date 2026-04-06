<?php
session_start();
include '../config.php';
if(!isset($_SESSION['role']) || $_SESSION['role']!=2){
    header("Location: login.html");
    exit;
}
$uid = $_SESSION['uid'];

// 这里取总后台可以手动修改的订单数
$u = $pdo->prepare("SELECT order_count FROM users WHERE id=?");
$u->execute([$uid]);
$my_order_count = $u->fetchColumn() ?: 0;

// 真实订单统计（可留作对比，不影响显示）
$stmt = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE agent_id=?");
$stmt->execute([$uid]);
$real_count = $stmt->fetchColumn();
?>
<!DOCTYPE html>
<meta charset="UTF-8">
<title>代理后台</title>
<style>
body{background:#f6f7fb;margin:0;padding:20px;font-family:system-ui}
.card{background:#fff;padding:20px;border-radius:12px;margin-bottom:20px}
.grid{display:grid;grid-template-columns:repeat(2,1fr);gap:20px}
a{display:inline-block;padding:10px 16px;background:#165DFF;color:#fff;border-radius:6px;text-decoration:none;margin-right:10px;margin-bottom:10px}
.logout{background:#ff4d4f}
</style>

<div class="card">
    <h1>代理后台 - 欢迎 <?=$_SESSION['username']?></h1>
</div>

<div class="grid">
    <div class="card">
        <h3>我的订单总数（后台可改）</h3>
        <h2><?=$my_order_count?></h2>
    </div>
    <div class="card">
        <h3>系统真实订单</h3>
        <h2><?=$real_count?></h2>
    </div>
</div>

<div class="card">
    <a href="order_list.php">我的订单</a>
    <a href="setting.php">售价设置</a>
    <a href="withdraw.php">我要提现</a>
    <?php
$myCode = $_SESSION['username']; // 用账号当邀请码
$link = "https://yhncka.asia/reg.html?code=".$myCode;
?>

<div class="card">
    <h3>我的推广链接</h3>
    <input type="text" style="width:100%;padding:8px" value="<?=$link?>" readonly>
    <p>用户通过此链接注册，将自动成为你的客户</p>
</div>
    <a href="/api/logout.php" class="logout">退出登录</a>
</div>