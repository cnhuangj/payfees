<?php

// 直接使用think脚本初始化框架环境
require 'think';

try {
    // 使用app助手函数获取容器实例
    $app = app();
    
    // 尝试从容器获取控制器
    $controller = $app->make('app\adminapi\controller\payfees\LivingPayment');
    
    echo "控制器通过容器成功实例化！\n";
} catch (Exception $e) {
    echo "错误信息: " . $e->getMessage() . "\n";
    echo "错误文件: " . $e->getFile() . "\n";
    echo "错误行号: " . $e->getLine() . "\n";
    echo "错误类型: " . get_class($e) . "\n";
}
