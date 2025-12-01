<?php

// 简单测试服务是否可以正确加载
require 'vendor/autoload.php';

try {
    // 尝试实例化服务类
    $service = new \app\service\payfees\LivingPaymentService();
    echo "服务实例化成功！\n";
} catch (Exception $e) {
    echo "错误信息: " . $e->getMessage() . "\n";
    echo "错误文件: " . $e->getFile() . "\n";
    echo "错误行号: " . $e->getLine() . "\n";
}
