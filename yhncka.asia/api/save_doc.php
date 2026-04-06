<?php
include "../config.php";
header("Content-Type: application/json; charset=utf-8");

$type = $_POST['type'] ?? '';
$people = $_POST['people'] ?? '';
$content = $_POST['content'] ?? '';
$full_text = $_POST['full_text'] ?? '';

if(empty($type) || empty($content)){
    echo json_encode(['code'=>0,'msg'=>'填写不完整']);
    exit;
}

$uid = $_SESSION['uid'] ?? 0;

$stmt = $pdo->prepare("INSERT INTO docs(uid,doc_type,people,input_content,full_content,create_time) VALUES(?,?,?,?,?,NOW())");
$stmt->execute([$uid,$type,$people,$content,$full_text]);

echo json_encode(['code'=>1,'msg'=>'生成成功']);
?>