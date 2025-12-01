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

// 外部API管理路由
Route::group('adminapi/payfees/externalapi', function () {
    // 获取API列表
    Route::get('', 'app\\adminapi\\controller\\payfees\\ExternalApiController@index');
    // 获取单个API信息
    Route::get(':id', 'app\\adminapi\\controller\\payfees\\ExternalApiController@read');
    // 创建API
    Route::post('', 'app\\adminapi\\controller\\payfees\\ExternalApiController@save');
    // 更新API
    Route::put(':id', 'app\\adminapi\\controller\\payfees\\ExternalApiController@update');
    // 删除API
    Route::delete(':id', 'app\\adminapi\\controller\\payfees\\ExternalApiController@delete');
    // 获取权限组
    Route::get('permission/groups', 'app\\adminapi\\controller\\payfees\\ExternalApiController@getPermissionGroups');
    // 获取外部API分类列表
    Route::get('types', 'app\\adminapi\\controller\\payfees\\ExternalApiController@getTypeList');
    // 获取外部API分类详情
    Route::get('type/:id', 'app\\adminapi\\controller\\payfees\\ExternalApiController@getTypeInfo');
    // 新增外部API分类
    Route::post('type', 'app\\adminapi\\controller\\payfees\\ExternalApiController@saveType');
    // 更新外部API分类
    Route::put('type/:id', 'app\\adminapi\\controller\\payfees\\ExternalApiController@updateType');
    // 删除外部API分类
    Route::delete('type/:id', 'app\\adminapi\\controller\\payfees\\ExternalApiController@deleteType');
    // 获取所有启用的分类列表
    Route::get('allTypes', 'app\\adminapi\\controller\\payfees\\ExternalApiController@getAllTypes');
});
