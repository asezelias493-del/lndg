<?php
session_start();
header('Content-Type: application/json');

$info = $_POST['info'] ?? '';
if (empty($info)) {
    echo json_encode(['code' => 0, 'msg' => '请输入信息']);
    exit;
}

// ========== 你给的 API Key 已经填好了 ==========
$api_key = "sk-f23ed10939154282b7f556e0dac578b5";
$api_url = "https://dashscope.aliyuncs.com/compatible-mode/v1/chat/completions";

$prompt = <<<PROMPT
你是专业法律文书助手，根据用户信息生成规范、完整、可直接使用的法律文书。
只返回正文，不要多余解释、标题、说明。

用户信息：
$info
PROMPT;

// 发送请求到阿里云百炼
$ch = curl_init($api_url);
curl_setopt_array($ch, [
    CURLOPT_HTTPHEADER => [
        'Authorization: Bearer ' . $api_key,
        'Content-Type: application/json'
    ],
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => json_encode([
        'model' => 'qwen-turbo',
        'messages' => [['role' => 'user', 'content' => $prompt]],
        'temperature' => 0.3
    ]),
    CURLOPT_RETURNTRANSFER => true
]);

$resp = curl_exec($ch);
curl_close($ch);

$json = @json_decode($resp, true);
$text = $json['choices'][0]['message']['content'] ?? '生成失败，请重试';

$_SESSION['ai_content'] = $text;

echo json_encode(['code' => 1, 'msg' => '生成成功']);
?>