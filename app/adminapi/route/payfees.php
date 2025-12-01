<?php
// +----------------------------------------------------------------------
// | ThinkPHP [ WE CAN DO IT JUST THINK ]
// +----------------------------------------------------------------------
// | Copyright (c) 2006~2018 http://thinkphp.cn All rights reserved.
// +----------------------------------------------------------------------
// | Licensed ( http://www.apache.org/licenses/LICENSE-2.0 )
// +----------------------------------------------------------------------
// | Author: liu21st <liu21st@gmail.com>
// +----------------------------------------------------------------------
use think\facade\Route;

//缴费系统模块
Route::group('payfees', function () {
    // 生活缴费相关路由
    Route::group('living_payment', function () {
        Route::get('', 'payfees.LivingPayment/index');
        Route::get(':id', 'payfees.LivingPayment/read');
        Route::post('', 'payfees.LivingPayment/save');
        Route::put(':id', 'payfees.LivingPayment/update');
        Route::delete(':id', 'payfees.LivingPayment/delete');
    });
    
    // 外部API管理路由 - 具体路由放在资源路由之前
    Route::get('externalapi/getPermissionGroups', 'payfees.ExternalApiController/getPermissionGroups');
    Route::post('externalapi/generateApiKey', 'payfees.ExternalApiController/generateApiKey');
    
    // 外部API分类管理路由 - 具体路由放在资源路由之前
    Route::get('externalapi/types', 'payfees.ExternalApiController/getTypeList');
    Route::get('externalapi/type/:id', 'payfees.ExternalApiController/getTypeInfo');
    Route::post('externalapi/type', 'payfees.ExternalApiController/saveType');
    Route::put('externalapi/type/:id', 'payfees.ExternalApiController/updateType');
    Route::delete('externalapi/type/:id', 'payfees.ExternalApiController/deleteType');
    Route::get('externalapi/allTypes', 'payfees.ExternalApiController/getAllTypes');
    
    // 外部API资源路由 - 放在最后，避免影响具体路由匹配
    Route::resource('externalapi', 'payfees.ExternalApiController');
})->middleware(['auth']);
