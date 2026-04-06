<?php
session_start();
include '../config.php';
if($_SESSION['role']!=9){ header("Location:login.html"); exit; }

if($_POST){
    $pay = $_POST['pay_money'];
    $give = $_POST['give_money'];
    $pdo->prepare("UPDATE recharge_active SET pay_money=?,give_money=? WHERE id=1")->execute([$pay,$give]);
    echo "<script>alert('活动修改成功');location.href='active_set.php';</script>";
    exit;
}

$a = $pdo->query("SELECT * FROM recharge_active WHERE id=1")->fetch();
?>
<!DOCTYPE html>
<meta charset="UTF-8">
<title>充值活动配置</title>
<style>
body{padding:20px;background:#f5f7fa;font-family:system-ui}
.card{background:#fff;padding:20px;border-radius:12px}
</style>

<div class="card">
    <h1>充值活动后台设置</h1>
    <a href="index.php">← 返回</a>
</div>

<div class="card">
    <form method="post">
        充值金额：<input type="number" step="0.01" name="pay_money" value="<?=$a['pay_money']?>"><br><br>
        赠送金额：<input type="number" step="0.01" name="give_money" value="<?=$a['give_money']?>"><br><br>
        <button>保存修改</button>
    </form>
    <p>当前活动：充 <b>¥<?=$a['pay_money']?></b> 送 <b>¥<?=$a['give_money']?></b></p>
</div>