<?php
// 卓创云支付异步通知回调（必须能外网访问）
$pid = "166718886";
$key = "okQcs4obAxM";

// 1. 验证签名（防止伪造通知）
$params = $_POST;
$sign = $params['sign'];
unset($params['sign']);
ksort($params);
$sign_str = http_build_query($params) . "&key=" . $key;
if (md5($sign_str) !== $sign) {
    die("fail"); // 签名错误，拒绝
}

// 2. 验证订单状态
$trade_no = $params['out_trade_no'];
$money = $params['money'];

// 3. 数据库更新订单状态+解锁用户
$host = 'localhost';
$dbname = 'ai律师';
$dbuser = 'ai律师';
$dbpass = 'PftAFrdLwTEddRh6';
try {
    $db = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $dbuser, $dbpass);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // 开启事务，防止重复支付
    $db->beginTransaction();
    
    // 查询订单
    $stmt = $db->prepare("SELECT uid,status FROM pay_order WHERE trade_no=? FOR UPDATE");
    $stmt->execute([$trade_no]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$order) {
        $db->rollBack();
        die("fail");
    }
    if ($order['status'] == 1) {
        $db->commit();
        die("success"); // 已支付，直接返回成功
    }
    
    // 更新订单为已支付
    $stmt = $db->prepare("UPDATE pay_order SET status=1,pay_time=NOW() WHERE trade_no=?");
    $stmt->execute([$trade_no]);
    
    // 给用户解锁文书
    $stmt = $db->prepare("REPLACE INTO user_pay (uid,single_card) VALUES (?,1)");
    $stmt->execute([$order['uid']]);
    
    $db->commit();
    die("success"); // 通知卓创云：处理成功
} catch(Exception $e) {
    $db->rollBack();
    die("fail");
}
?>