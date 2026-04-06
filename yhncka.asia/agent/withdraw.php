<?php
session_start();
include '../config.php';
// 权限校验
if(!isset($_SESSION['role']) || $_SESSION['role']!=2){
    header("Location: login.html");
    exit;
}
$uid = $_SESSION['uid'];
$username = $_SESSION['username'];

// 可提现余额（总已支付订单金额）
$total = $pdo->prepare("SELECT SUM(money) FROM orders WHERE agent_id=? AND status=1");
$total->execute([$uid]);
$can_withdraw = $total->fetchColumn() ?: 0;

// 处理提现提交
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $money = floatval($_POST['money'] ?? 0);
    $alipay = trim($_POST['alipay_account'] ?? '');
    $realname = trim($_POST['real_name'] ?? '');
    // 校验金额
    if($money < 0.1 || $money > $can_withdraw){
        echo "<script>alert('提现金额无效！可提现余额：¥{$can_withdraw}');history.back();</script>";
        exit;
    }
    // 校验收款信息
    if(empty($alipay) || empty($realname) || empty($_FILES['qrcode']['tmp_name'])){
        echo "<script>alert('请填写完整支付宝信息并上传收款码！');history.back();</script>";
        exit;
    }

    // 上传收款码图片（存到 /uploads 文件夹）
    $upload_dir = "../uploads/";
    if(!file_exists($upload_dir)) mkdir($upload_dir, 0755, true);
    $ext = pathinfo($_FILES['qrcode']['name'], PATHINFO_EXTENSION);
    $filename = "withdraw_{$uid}_".time().".{$ext}";
    $target = $upload_dir.$filename;
    move_uploaded_file($_FILES['qrcode']['tmp_name'], $target);
    $qrcode_path = "/uploads/{$filename}";

    // 写入提现订单
    $stmt = $pdo->prepare("
    INSERT INTO withdraw (agent_id, money, alipay_account, real_name, qrcode_img, status)
    VALUES (?, ?, ?, ?, ?, 0)
    ");
    $stmt->execute([$uid, $money, $alipay, $realname, $qrcode_path]);

    echo "<script>alert('提现申请提交成功，等待审核！');location.href='withdraw.php';</script>";
    exit;
}

// 读取提现记录
$logs = $pdo->prepare("SELECT * FROM withdraw WHERE agent_id=? ORDER BY id DESC");
$logs->execute([$uid]);
?>
<!DOCTYPE html>
<meta charset="UTF-8">
<title>我要提现</title>
<style>
body{background:#f6f7fb;margin:0;padding:20px;font-family:system-ui}
.card{background:#fff;padding:20px;border-radius:12px;margin-bottom:20px}
input{padding:8px;width:300px;margin:5px 0}
button{padding:8px 16px;background:#165DFF;color:#fff;border:none;border-radius:6px;cursor:pointer}
table{width:100%;border-collapse:collapse;margin-top:10px}
th,td{padding:10px;border-bottom:1px solid #eee;text-align:left}
img{max-width:100px;height:auto}
</style>

<div class="card">
    <h1>提现申请</h1>
    <a href="index.php">← 返回代理后台</a>
</div>

<div class="card">
    <h3>可提现余额：<strong>¥<?=number_format($can_withdraw,2)?></strong></h3>
    <form method="post" enctype="multipart/form-data">
        提现金额：<br>
        <input name="money" type="number" step="0.01" min="0.1" max="<?=$can_withdraw?>" placeholder="输入提现金额"><br><br>

        支付宝账号：<br>
        <input name="alipay_account" type="text" placeholder="请输入支付宝账号"><br><br>

        支付宝实名：<br>
        <input name="real_name" type="text" placeholder="请输入本人真实姓名"><br><br>

        支付宝收款码：<br>
        <input name="qrcode" type="file" accept="image/*" required><br><br>

        <button type="submit">提交提现申请</button>
    </form>
</div>

<div class="card">
    <h3>我的提现记录</h3>
    <table>
        <tr>
            <th>提现金额</th>
            <th>支付宝账号</th>
            <th>状态</th>
            <th>申请时间</th>
        </tr>
        <?php while($row = $logs->fetch(PDO::FETCH_ASSOC)): ?>
        <tr>
            <td>¥<?=number_format($row['money'],2)?></td>
            <td><?=$row['alipay_account']?></td>
            <td>
                <?php
                $status_map = [0=>'待审核',1=>'已通过',2=>'已驳回'];
                echo $status_map[$row['status']];
                ?>
            </td>
            <td><?=$row['create_time']?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>