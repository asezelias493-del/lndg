<?php
session_start();
include '../config.php';
// 权限校验
if(!isset($_SESSION['role']) || $_SESSION['role']!=9){
    header("Location: login.html");
    exit;
}

// 数据概览统计
$user_count = $pdo->query("SELECT COUNT(*) FROM users WHERE role=1")->fetchColumn();
$agent_count = $pdo->query("SELECT COUNT(*) FROM users WHERE role=2")->fetchColumn();
$order_count = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$total_income = $pdo->query("SELECT SUM(money) FROM orders WHERE status=1")->fetchColumn() ?: 0;
$pending_withdraw = $pdo->query("SELECT COUNT(*) FROM withdraw WHERE status=0")->fetchColumn();
?>
<!DOCTYPE html>
<meta charset="UTF-8">
<title>总后台管理</title>
<style>
body{background:#f6f7fb;margin:0;padding:20px;font-family:system-ui}
.card{background:#fff;padding:20px;border-radius:12px;margin-bottom:20px}
.grid{display:grid;grid-template-columns:repeat(2,1fr);gap:20px}
a{display:inline-block;padding:10px 16px;background:#165DFF;color:#fff;border-radius:6px;text-decoration:none;margin-right:10px;margin-bottom:10px}
.logout{background:#ff4d4f}
.badge{background:#ff4d4f;color:#fff;padding:2px 8px;border-radius:10px;font-size:12px}
</style>

<div class="card">
    <h1>欢迎，管理员（总后台）</h1>
</div>

<div class="grid">
    <div class="card">
        <h3>普通用户数</h3>
        <h2><?=$user_count?></h2>
    </div>
    <div class="card">
        <h3>代理数</h3>
        <h2><?=$agent_count?></h2>
    </div>
    <div class="card">
        <h3>总订单数</h3>
        <h2><?=$order_count?></h2>
    </div>
    <div class="card">
        <h3>平台总营收</h3>
        <h2>¥<?=number_format($total_income,2)?></h2>
    </div>
    <div class="card" style="grid-column: 1 / -1">
        <h3>待审核提现 <span class="badge"><?=$pending_withdraw?> 笔</span></h3>
        <a href="withdraw_list.php">去审核</a>
    </div>
</div>

<div class="card">
    <a href="user_list.php">用户管理 / 设为代理</a>
    <a href="agent_list.php">代理列表 / 业绩明细</a>
    <a href="order_list.php">订单管理 / 售后处理</a>
    <a href="system_setting.php">系统设置 / 成本价 / 支付</a>
    <a href="withdraw_list.php">提现审核</a>
    <a href="cms.php">公告&客服管理</a>
    <a href="user_balance.php">余额管理</a>
    <a href="active_set.php">充值活动设置</a>
    <a href="/api/logout.php" class="logout">退出登录</a>
</div>