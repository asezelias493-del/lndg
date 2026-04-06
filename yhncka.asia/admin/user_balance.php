<?php
session_start();
include '../config.php';
if($_SESSION['role']!=9){ header("Location:login.html"); exit; }

// 修改余额
if(isset($_POST['edit_balance'])){
    $uid = $_POST['uid'];
    $new_bal = $_POST['balance'];
    $pdo->prepare("UPDATE users SET balance=? WHERE id=?")->execute([$new_bal,$uid]);
    echo "<script>alert('余额修改成功');location.href='user_balance.php';</script>";
    exit;
}

// 修改代理订单数
if(isset($_POST['edit_order_count'])){
    $uid = $_POST['uid'];
    $cnt = $_POST['order_count'];
    $pdo->prepare("UPDATE users SET order_count=? WHERE id=?")->execute([$cnt,$uid]);
    echo "<script>alert('订单数已修改');location.href='user_balance.php';</script>";
    exit;
}

// 删除用户
if(isset($_GET['del'])){
    $uid = (int)$_GET['del'];
    $pdo->prepare("DELETE FROM users WHERE id=?")->execute([$uid]);
    echo "<script>alert('已删除该用户');location.href='user_balance.php';</script>";
    exit;
}

$list = $pdo->query("SELECT id,username,role,balance,order_count FROM users ORDER BY id DESC");
?>
<!DOCTYPE html>
<meta charset="UTF-8">
<title>用户管理（可改余额+订单数）</title>
<style>
body{padding:20px;font-family:system-ui;background:#f5f7fa}
.card{background:#fff;padding:20px;border-radius:12px;margin-bottom:20px}
table{width:100%;border-collapse:collapse}
th,td{padding:10px;border-bottom:1px solid #eee}
input{width:90px;padding:5px}
.del{color:#ff4444}
</style>

<div class="card">
    <h1>用户 / 代理管理</h1>
    <a href="index.php">← 返回后台</a>
</div>

<div class="card">
<table>
<tr>
<th>ID</th>
<th>账号</th>
<th>身份</th>
<th>余额</th>
<th>订单数量</th>
<th>操作</th>
<th>删除</th>
</tr>
<?php while($u=$list->fetch()): ?>
<tr>
<td><?=$u['id']?></td>
<td><?=$u['username']?></td>
<td><?=$u['role']==1?'用户':'代理'?></td>

<td>
<form method="post" style="display:flex;gap:4px">
<input type="hidden" name="uid" value="<?=$u['id']?>">
<input type="number" step="0.01" name="balance" value="<?=$u['balance']?>">
<button name="edit_balance">改余额</button>
</form>
</td>

<td>
<form method="post" style="display:flex;gap:4px">
<input type="hidden" name="uid" value="<?=$u['id']?>">
<input type="number" name="order_count" value="<?=$u['order_count']?>">
<button name="edit_order_count">改订单数</button>
</form>
</td>

<td><a href="agent_order.php?uid=<?=$u['id']?>">查看订单</a></td>
<td><a href="?del=<?=$u['id']?>" class="del" onclick="return confirm('确定删除？')">删除</a></td>
</tr>
<?php endwhile; ?>
</table>
</div>