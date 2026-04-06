<?php
// 卓创云支付API配置文件 - 全局统一管理
$pay_api_url = 'https://pay.zhuochuangyun.cn/';
$pay_pid = '166718886';
$pay_key = 'okQcs4obAxM';

// 支付成功回调地址（必须是公网可访问的HTTPS地址，按你的域名修改）
$pay_notify_url = 'https://yhncka.asia/api/pay_notify.php';
// 用户支付成功后跳转回网站的地址
$pay_return_url = 'https://yhncka.asia/user/pay_success.html';
?>