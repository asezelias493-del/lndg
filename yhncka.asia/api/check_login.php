<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
if (!isset($_SESSION['uid']) || empty($_SESSION['uid'])) {
    echo json_encode(["code"=>401,"msg"=>"请先登录"]);
    exit;
}
echo json_encode(["code"=>200,"msg"=>"已登录"]);
?>