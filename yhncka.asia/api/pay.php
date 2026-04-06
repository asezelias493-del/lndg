<?php
session_start();
header('Content-Type: application/json');

// 🔒 强制登录校验：未登录绝对无法支付
if (!isset($_SESSION['uid']) || empty($_SESSION['uid'])) {
    echo json_encode(["code"=>401,"msg"=>"请先登录后再支付"]);
    exit;
}

// 卓创云支付配置（你截图里的真实信息，直接用）
$api_url = "https://pay.zhuochuangyun.cn/";
$pid = "166718886";
$key = "okQcs4obAxM";

$uid = $_SESSION['uid'];
$trade_no = date('YmdHis').rand(1000,9999);
$money = 9.9; // 支付金额9.9元
$notify_url = "https://yhncka.asia/api/pay_notify.php"; // 支付成功回调地址
$return_url = "https://yhncka.asia/index.php"; // 支付成功跳转地址

// 1. 先在数据库创建待支付订单
$host = 'localhost';
$dbname = 'ai律师';
$dbuser = 'ai律师';
$dbpass = 'PftAFrdLwTEddRh6';
try {
    $db = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $dbuser, $dbpass);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // 自动创建订单表（如果不存在）
    $db->exec("
    CREATE TABLE IF NOT EXISTS pay_order (
        id INT AUTO_INCREMENT PRIMARY KEY,
        uid INT NOT NULL,
        trade_no VARCHAR(32) NOT NULL UNIQUE,
        money DECIMAL(10,2) NOT NULL,
        status TINYINT(1) DEFAULT 0 COMMENT '0待支付1已支付',
        create_time DATETIME DEFAULT CURRENT_TIMESTAMP,
        pay_time DATETIME NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8;
    ");
    
    // 插入待支付订单
    $stmt = $db->prepare("INSERT INTO pay_order (uid,trade_no,money,status) VALUES (?,?,?,0)");
    $stmt->execute([$uid, $trade_no, $money]);
} catch(Exception $e) {
    echo json_encode(["code"=>-1,"msg"=>"订单创建失败：".$e->getMessage()]);
    exit;
}

// 2. 构造卓创云支付请求参数（按官方文档签名）
$params = [
    'pid' => $pid,
    'type' => 'alipay', // 支付宝，可改成wechat微信
    'out_trade_no' => $trade_no,
    'notify_url' => $notify_url,
    'return_url' => $return_url,
    'name' => 'AI法律文书解锁',
    'money' => $money,
    'clientip' => $_SERVER['REMOTE_ADDR']
];

// 生成签名（卓创云官方签名规则）
ksort($params);
$sign_str = http_build_query($params) . "&key=" . $key;
$params['sign'] = md5($sign_str);

// 3. 跳转到卓创云支付页面（用户真正扫码/付款）
$pay_url = $api_url . "submit.php?" . http_build_query($params);
echo json_encode([
    "code"=>1,
    "msg"=>"跳转支付",
    "url"=>$pay_url
]);
?>