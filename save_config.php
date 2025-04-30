<?php
header('Content-Type: application/json');

// 验证请求方法
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => '只接受POST请求']);
    exit;
}

// 获取请求数据
$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (!isset($data['config'])) {
    echo json_encode(['success' => false, 'message' => '缺少配置数据']);
    exit;
}

// 尝试写入配置文件
try {
    file_put_contents(__DIR__ . '/config.php', $data['config']);
    echo json_encode(['success' => true]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => '保存配置失败: ' . $e->getMessage()]);
}
?>