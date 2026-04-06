<?php
session_start();
include '../config.php';
// 权限校验
if(!isset($_SESSION['role']) || $_SESSION['role']!=2){
    header("Location: login.html");
    exit;
}
$uid = $_SESSION['uid'];

// 读取系统底价
$config = $pdo->query("SELECT * FROM configs WHERE id=1")->fetch(PDO::FETCH_ASSOC);
$base_cost = $config['base_cost'] ?? 1.50;

// 读取代理自己的售价
$stmt = $pdo->prepare("SELECT * FROM agent_price WHERE agent_id=?");
$stmt->execute([$uid]);
$my = $stmt->fetch(PDO::FETCH_ASSOC) ?: ['single'=>9.90,'vip'=>88.00];

// 保存提交
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $s = floatval($_POST['single'] ?? 0);
    $v = floatval($_POST['vip'] ?? 0);
    // 校验不能低于底价
    if($s < $base_cost || $v < $base_cost){
        echo "<script>alert('售价不能低于平台底价 ¥{$base_cost}！');history.back();</script>";
        exit;
    }
    // 保存售价
    $pdo->prepare("REPLACE INTO agent_price(agent_id,single,vip) VALUES(?,?,?)")
        ->execute([$uid,$s,$v]);
    echo "<script>alert('保存成功');location.href='setting.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<meta charset="UTF-8">
<title>售价设置</title>
<style>
body{background:#f6f7fb;margin:0;padding:20px;font-family:system-ui}
.card{background:#fff;padding:20px;border-radius:12px;margin-bottom:20px}
input{padding:8px;width:200px;margin:5px 0}
button{padding:8px 16px;background:#165DFF;color:#fff;border:none;border-radius:6px;cursor:pointer}
</style>

<div class="card">
    <h1>售价设置</h1>
    <a href="index.php">← 返回代理后台</a>
</div>

<div class="card">
    <p>平台最低底价：<strong>¥<?=number_format($base_cost,2)?></strong>（售价不可低于此价格）</p>
    <form method="post">
        单次卡售价：<br>
        <input name="single" value="<?=$my['single']?>" type="number" step="0.01" min="<?=$base_cost?>"><br><br>

        会员套餐售价：<br>
        <input name="vip" value="<?=$my['vip']?>" type="number" step="0.01" min="<?=$base_cost?>"><br><br>

        <button type="submit">保存设置</button>
    </form>
</div>