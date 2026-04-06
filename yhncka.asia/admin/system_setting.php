<?php
session_start();
include '../config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 9) {
    header("Location: login.html");
    exit;
}

// 读取配置，不存在则给默认值
$setting = $pdo->query("SELECT * FROM configs WHERE id=1")->fetch(PDO::FETCH_ASSOC);
$base_cost = $setting['base_cost'] ?? 1.50;
$single_price = $setting['single_price'] ?? 9.90;
$vip_price = $setting['vip_price'] ?? 88.00;
$pay_key = $setting['pay_key'] ?? '';

// 保存提交
if ($_POST) {
    $base_cost = $_POST['base_cost'];
    $single_price = $_POST['single_price'];
    $vip_price = $_POST['vip_price'];
    $pay_key = $_POST['pay_key'];

    $stmt = $pdo->prepare("REPLACE INTO configs(id, base_cost, single_price, vip_price, pay_key) VALUES(1, ?, ?, ?, ?)");
    $stmt->execute([$base_cost, $single_price, $vip_price, $pay_key]);

    echo "<script>alert('保存成功');location.href='system_setting.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<meta charset="UTF-8">
<title>系统设置</title>
<style>
body{font-family:system-ui;background:#f5f7fa;margin:0;padding:20px;}
.card{background:#fff;padding:20px;border-radius:12px;margin-bottom:20px;}
input{padding:8px;width:300px;margin:5px 0;}
button{padding:10px 20px;background:#165DFF;color:#fff;border:none;border-radius:6px;cursor:pointer;}
</style>

<div class="card">
    <h1>系统参数设置</h1>
    <a href="index.php">← 返回后台</a>
</div>

<div class="card">
<form method="post">
    平台成本底价（代理最低售价）：<br>
    <input name="base_cost" value="<?=$base_cost?>"><br><br>

    单次卡官方定价：<br>
    <input name="single_price" value="<?=$single_price?>"><br><br>

    会员套餐官方定价：<br>
    <input name="vip_price" value="<?=$vip_price?>"><br><br>

    支付密钥/商户号：<br>
    <input name="pay_key" value="<?=$pay_key?>"><br><br>

    <button>保存设置</button>
</form>
</div>