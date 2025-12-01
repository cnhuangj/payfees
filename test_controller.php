<?php

// 测试LivingPayment控制器
require 'thinkphp/start.php';

try {
    // 尝试实例化控制器
    $controller = app('app\adminapi\controller\payfees\LivingPayment');
    echo "控制器实例化成功！\n";
} catch (Exception $e) {
    echo "错误信息: " . $e->getMessage() . "\n";
    echo "错误文件: " . $e->getFile() . "\n";
    echo "错误行号: " . $e->getLine() . "\n";
    echo "错误堆栈: " . $e->getTraceAsString() . "\n";
}
