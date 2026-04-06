<?php
session_start();
header('Content-Type: text/html; charset=utf-8');

$host = 'localhost';
$dbname = 'ai律师';
$dbuser = 'ai律师';
$dbpass = 'PftAFrdLwTEddRh6'; // 改成你自己的

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $dbuser, $dbpass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die("数据库错误：" . $e->getMessage());
}