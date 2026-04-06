<?php
session_start();
include 'config.php';
if(isset($_SESSION['uid'])){ header("Location:index.php"); exit; }

$db = new PDO("mysql:host=localhost;dbname=ai律师;charset=utf8", "ai律师", "PftAFrdLwTEddRh6");
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_SILENT);

$notice = $db->query("SELECT content FROM web_config WHERE id=1")->fetchColumn();
if(empty($notice)) $notice = "德律诗AI律师法律生成系统 · 安全支付 · 自动解锁";
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
<meta charset="UTF-8">
<title>用户注册 - 德律诗AI律师</title>
<style>
*{box-sizing:border-box;margin:0;padding:0;font-family:微软雅黑}
body{background:#f5f7fa}
.notice{width:100%;background:#fff5cc;color:#e65100;padding:10px 15px;text-align:center;font-size:14px;border-bottom:1px solid #ffd54f}
.container{max-width:450px;margin:60px auto;padding:0 20px}
.reg-box{background:#fff;padding:30px;border-radius:12px;box-shadow:0 2px 15px rgba(0,0,0,0.05)}
h2{text-align:center;margin-bottom:25px;color:#333}
input{width:100%;height:46px;padding:0 15px;margin-bottom:15px;border:1px solid #ddd;border-radius:8px;font-size:15px}
button{width:100%;height:48px;background:#17b375;color:#fff;border:none;border-radius:8px;font-size:16px;cursor:pointer}
.to-login{text-align:center;margin-top:15px;font-size:14px;color:#666}
.to-login a{color:#2d8cf0;text-decoration:none}

.float-group{position:fixed;right:20px;bottom:30px;display:flex;flex-direction:column;gap:12px;z-index:999}
.float-item{width:50px;height:50px;background:#2d8cf0;border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;box-shadow:0 3px 10px rgba(0,0,0,0.2);cursor:pointer;font-size:22px}
</style>
</head>
<body>

<div class="notice"><?php echo $notice; ?></div>

<div class="container">
    <div class="reg-box">
        <h2>用户注册</h2>
        <input type="text" id="username" placeholder="请输入账号">
        <input type="password" id="password" placeholder="请输入密码">
        <button onclick="register()">注册</button>
        <div class="to-login">
            已有账号？<a href="/login.php">去登录</a>
        </div>
    </div>
</div>

<div class="float-group">
    <div class="float-item" onclick="alert('<?php echo $notice; ?>')">🔔</div>
    <div class="float-item" onclick="window.open('/service.php','_blank')">🎧</div>
</div>

<script>
function register(){
    let user = document.getElementById('username').value.trim();
    let pwd = document.getElementById('password').value.trim();
    if(!user || !pwd){ alert('请输入账号密码'); return; }
    fetch('/api/reg.php',{
        method:'POST',
        headers:{'Content-Type':'application/x-www-form-urlencoded'},
        body:'username='+encodeURIComponent(user)+'&password='+encodeURIComponent(pwd)
    }).then(res=>res.json()).then(data=>{
        alert(data.msg);
        if(data.code==1) location.href='/login.php';
    }).catch(e=>alert('注册失败'));
}
</script>
</body>
</html>