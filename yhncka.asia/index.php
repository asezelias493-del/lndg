<?php
session_start();
include 'config.php';

// 已登录判断
$is_login = isset($_SESSION['uid']);
$is_unlocked = false;

// 读取解锁状态（使用你真实的数据库连接）
if ($is_login) {
    $uid = $_SESSION['uid'];

    $db = new PDO("mysql:host=localhost;dbname=ai律师;charset=utf8", "ai律师", "PftAFrdLwTEddRh6");
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_SILENT);

    $pay = $db->query("SELECT single_card FROM user_pay WHERE uid=$uid")->fetch();
    $is_unlocked = $pay && $pay['single_card'] == 1;
}

// 读取AI生成内容
$content = $_SESSION['ai_content'] ?? '';
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
<meta charset="UTF-8">
<title>AI法律文书生成</title>
<style>
*{box-sizing:border-box;margin:0;padding:0;font-family:微软雅黑}
.container{max-width:800px;margin:40px auto;padding:0 20px}
h1{text-align:center;margin-bottom:30px;color:#333}
textarea{width:100%;height:180px;padding:15px;font-size:16px;border:1px solid #ddd;border-radius:8px;resize:none}
.btn{margin-top:15px;padding:12px 25px;background:#2d8cf0;color:#fff;border:none;border-radius:8px;font-size:16px;cursor:pointer}
.result{margin-top:30px;padding:20px;background:#f9f9f9;border-radius:8px;white-space:pre-wrap}
.hide{color:#ff4444;background:#fff3f3;padding:15px;border-radius:8px;margin-top:10px}
.pay{background:#ff7d00;margin-left:10px}
</style>
</head>
<body>
<div class="container">
<h1>德律诗AI律师法律生成</h1>

<textarea id="info" placeholder="请输入案件详情、诉求、相关信息……"></textarea>
<button class="btn" onclick="generate()">立即生成文书</button>

<?php if ($content): ?>
<div class="result">
<?php if ($is_unlocked): ?>
<?php echo htmlspecialchars($content); ?>
<?php else: ?>
<?php echo htmlspecialchars(mb_substr($content, 0, mb_strlen($content)*0.2)); ?>
<div class="hide">
⚠️ 剩余80%内容已加密，请支付解锁
<br><br>
<button class="btn pay" onclick="location.href='/pay.php'">支付9.9元解锁全文</button>
</div>
<?php endif; ?>
</div>
<?php endif; ?>
</div>

<script>
function generate(){
    let info = document.getElementById('info').value;
    if(!info){
        alert('请输入信息');
        return;
    }

    fetch('/api/ai_generate.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'info=' + encodeURIComponent(info)
    })
    .then(res => res.json())
    .then(data => {
        alert(data.msg);
        if(data.code == 1) location.reload();
    })
    .catch(e => {
        alert('生成失败，请检查接口或登录状态');
        console.log(e);
    });
}
</script>
</body>
</html>