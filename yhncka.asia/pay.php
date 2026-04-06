<?php
session_start();
include 'config.php';

// 数据库连接（和你首页完全一致）
$db = new PDO("mysql:host=localhost;dbname=ai律师;charset=utf8", "ai律师", "PftAFrdLwTEddRh6");
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_SILENT);

// 读取公告
$notice = $db->query("SELECT content FROM web_config WHERE id=1")->fetchColumn();
if(empty($notice)) $notice = "德律诗AI律师法律生成系统 · 支付成功自动解锁全文";

$is_login = isset($_SESSION['uid']);
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
<meta charset="UTF-8">
<title>支付解锁 - 德律诗AI律师</title>
<style>
*{box-sizing:border-box;margin:0;padding:0;font-family:微软雅黑}
body{background:#f5f7fa}
.notice{width:100%;background:#fff5cc;color:#e65100;padding:10px 15px;text-align:center;font-size:14px;border-bottom:1px solid #ffd54f}
.container{max-width:450px;margin:60px auto;padding:0 20px}
.pay-box{background:#fff;padding:30px;border-radius:12px;box-shadow:0 2px 15px rgba(0,0,0,0.05);margin-bottom:20px}
h2{text-align:center;margin-bottom:20px;color:#333}
input{width:100%;height:46px;padding:0 15px;margin-bottom:15px;border:1px solid #ddd;border-radius:8px;font-size:15px}
button{width:100%;height:48px;border:none;border-radius:8px;font-size:16px;cursor:pointer;margin-bottom:10px}
.btn-login{background:#2d8cf0;color:#fff}
.btn-reg{background:#17b375;color:#fff}
.btn-pay{background:#ff7d00;color:#fff}

.float-group{position:fixed;right:20px;bottom:30px;display:flex;flex-direction:column;gap:12px;z-index:999}
.float-item{width:50px;height:50px;background:#2d8cf0;border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;box-shadow:0 3px 10px rgba(0,0,0,0.2);cursor:pointer;font-size:22px}
</style>
</head>
<body>

<!-- 公告 -->
<div class="notice">
    <?php echo $notice; ?>
</div>

<div class="container">
    <div class="pay-box">
        <h2>用户登录</h2>
        <input type="text" id="username" placeholder="账号">
        <input type="password" id="password" placeholder="密码">
        <button class="btn-login" onclick="login()">登录</button>
        <button class="btn-reg" onclick="location.href='/reg.php'">注册账号</button>
    </div>

    <div class="pay-box">
        <h2>支付解锁</h2>
        <p style="text-align:center;margin:10px 0">价格：9.9 元</p>
        <button class="btn-pay" onclick="payNow()">立即支付</button>
    </div>
</div>

<!-- 悬浮球：铃铛+耳机 -->
<div class="float-group">
    <div class="float-item" onclick="alert('<?php echo $notice; ?>')">🔔</div>
    <div class="float-item" onclick="window.open('/service.php','_blank')">🎧</div>
</div>

<script>
function login(){
    let user = document.getElementById('username').value.trim();
    let pwd = document.getElementById('password').value.trim();
    if(!user || !pwd){ alert('请输入账号密码'); return; }
    fetch('/api/login.php',{
        method:'POST',
        headers:{'Content-Type':'application/x-www-form-urlencoded'},
        body:'username='+encodeURIComponent(user)+'&password='+encodeURIComponent(pwd)
    }).then(res=>res.json()).then(data=>{
        alert(data.msg);
        if(data.code==1) location.reload();
    }).catch(e=>alert('登录失败'));
}

function payNow(){
    fetch('/api/check_login.php').then(res=>res.json()).then(data=>{
        if(data.code!=200){ alert('请先登录'); return; }
        fetch('/api/pay.php',{method:'POST'}).then(res=>res.json()).then(d=>{
            if(d.code==1) location.href=d.url;
            else alert(d.msg);
        })
    })
}
</script>
</body>
</html>