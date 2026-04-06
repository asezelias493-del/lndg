<?php
session_start();
include '../config.php';
// 权限校验
if(!isset($_SESSION['role']) || $_SESSION['role']!=9){
    header("Location: login.html");
    exit;
}

// 处理审核操作
if(isset($_GET['act']) && isset($_GET['id'])){
    $id = intval($_GET['id']);
    $act = intval($_GET['act']);
    $status = ($act == 1) ? 1 : 2;
    $pdo->prepare("UPDATE withdraw SET status=? WHERE id=?")->execute([$status, $id]);
    header("Location: withdraw_list.php");
    exit;
}

// 查询所有提现订单
$list = $pdo->query("
SELECT w.*, u.username 
FROM withdraw w 
LEFT JOIN users u ON w.agent_id = u.id 
ORDER BY w.id DESC
");
?>
<!DOCTYPE html>
<meta charset="UTF-8">
<title>提现审核</title>
<style>
body{background:#f5f7fa;margin:0;padding:20px;font-family:system-ui}
.card{background:#fff;padding:20px;border-radius:12px;margin-bottom:20px}
table{width:100%;border-collapse:collapse}
th,td{padding:10px;border-bottom:1px solid #eee;text-align:left}
a{color:#165DFF;text-decoration:none}
img{max-width:120px;height:auto;border:1px solid #eee}
.status-wait{color:#faad14}
.status-pass{color:#52c41a}
.status-reject{color:#ff4d4f}
</style>

<div class="card">
    <h1>提现审核</h1>
    <a href="index.php">← 返回总后台</a>
</div>

<div class="card">
    <table>
        <tr>
            <th>代理账号</th>
            <th>提现金额</th>
            <th>支付宝账号</th>
            <th>实名</th>
            <th>收款码</th>
            <th>状态</th>
            <th>操作</th>
            <th>申请时间</th>
        </tr>
        <?php while($row = $list->fetch(PDO::FETCH_ASSOC)): ?>
        <tr>
            <td><?=$row['username']?></td>
            <td>¥<?=number_format($row['money'],2)?></td>
            <td><?=$row['alipay_account']?></td>
            <td><?=$row['real_name']?></td>
            <td>
                <?php if(!empty($row['qrcode_img'])): ?>
                <a href="<?=$row['qrcode_img']?>" target="_blank">
                    <img src="<?=$row['qrcode_img']?>" alt="收款码">
                </a>
                <?php else: ?>
                无
                <?php endif; ?>
            </td>
            <td class="<?php
                if($row['status']==0) echo 'status-wait';
                elseif($row['status']==1) echo 'status-pass';
                else echo 'status-reject';
            ?>">
                <?php
                $status_map = [0=>'待审核',1=>'已通过',2=>'已驳回'];
                echo $status_map[$row['status']];
                ?>
            </td>
            <td>
                <?php if($row['status']==0): ?>
                <a href="?act=1&id=<?=$row['id']?>">通过</a> |
                <a href="?act=2&id=<?=$row['id']?>">驳回</a>
                <?php else: ?>
                -
                <?php endif; ?>
            </td>
            <td><?=$row['create_time']?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>