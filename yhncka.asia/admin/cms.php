<?php
session_start();
include '../config.php';
if ($_SESSION['role'] != 9) { header("Location: login.html"); exit; }

if ($_POST) {
    $notice = $_POST['notice'];
    $service = $_POST['service'];
    $pdo->prepare("REPLACE INTO cms (id, notice, service) VALUES (1, ?, ?)")
        ->execute([$notice, $service]);
    echo "<script>alert('保存成功');location.href='cms.php';</script>";
    exit;
}

$cms = $pdo->query("SELECT * FROM cms WHERE id=1")->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<meta charset="UTF-8">
<title>公告与客服管理</title>
<style>
body{background:#f5f7fa;padding:20px;font-family:system-ui}
.card{background:#fff;padding:25px;border-radius:12px;margin-bottom:20px}
textarea{width:100%;height:180px;padding:10px;margin-top:5px}
button{padding:10px 20px;background:#165DFF;color:#fff;border:none;border-radius:6px;cursor:pointer}
</style>

<div class="card">
    <h1>公告 & 客服文案管理</h1>
    <a href="index.php">← 返回后台</a>
</div>

<div class="card">
<form method="post">
    平台公告（喇叭）：<br>
    <textarea name="notice"><?=$cms['notice']??''?></textarea><br><br>

    客服说明（耳机）：<br>
    <textarea name="service"><?=$cms['service']??''?></textarea><br><br>

    <button>保存内容</button>
</form>
</div>