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

namespace app\adminapi\validate\payfees;

use core\base\BaseValidate;

/**
 * 生活缴费验证器
 */
class LivingPaymentValidate extends BaseValidate
{
    /**
     * 定义验证规则
     * @var array
     */
    protected $rule = [
        'id' => 'require|integer',
        'payment_type' => 'require|string|max:50',
        'payment_name' => 'require|string|max:255',
        'amount' => 'require|float|>=:0',
        'status' => 'require|integer|in:0,1,2',
        'description' => 'string|max:500',
    ];

    /**
     * 定义错误信息
     * @var array
     */
    protected $message = [
        'id.require' => 'ID不能为空',
        'id.integer' => 'ID必须是整数',
        'payment_type.require' => '缴费类型不能为空',
        'payment_type.string' => '缴费类型必须是字符串',
        'payment_type.max' => '缴费类型最多50个字符',
        'payment_name.require' => '缴费名称不能为空',
        'payment_name.string' => '缴费名称必须是字符串',
        'payment_name.max' => '缴费名称最多255个字符',
        'amount.require' => '金额不能为空',
        'amount.float' => '金额必须是数字',
        'amount.>=:0' => '金额不能小于0',
        'status.require' => '状态不能为空',
        'status.integer' => '状态必须是整数',
        'status.in' => '状态值不正确',
        'description.string' => '描述必须是字符串',
        'description.max' => '描述最多500个字符',
    ];

    /**
     * 定义场景
     * @var array
     */
    protected $scene = [
        'post' => ['payment_type', 'payment_name', 'amount', 'status', 'description'],
        'put' => ['id', 'payment_type', 'payment_name', 'amount', 'status', 'description'],
        'delete' => ['id'],
    ];

    /**
     * 新增验证场景
     */
    public function scenePost()
    {
        return $this->only(['payment_type', 'payment_name', 'amount'])
            ->append('payment_type', 'require|number')
            ->append('payment_name', 'require|max:255')
            ->append('amount', 'require|number|min:0');
    }

    /**
     * 更新验证场景
     */
    public function scenePut()
    {
        return $this->only(['id', 'payment_type', 'payment_name', 'amount'])
            ->append('id', 'require|number')
            ->append('payment_type', 'require|number')
            ->append('payment_name', 'require|max:255')
            ->append('amount', 'require|number|min:0');
    }

    /**
     * 删除验证场景
     */
    public function sceneDelete()
    {
        return $this->only(['id'])
            ->append('id', 'require|number');
    }
}