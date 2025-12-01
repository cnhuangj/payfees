<?php
namespace app\adminapi\validate\payfees;

use core\base\BaseValidate;

/**
 * 外部API分类验证器
 */
class ExternalApiTypeValidate extends BaseValidate
{
    /**
     * 定义验证规则
     */
    protected $rule = [
        'typename' => 'require|max:50',
        'description' => 'max:255',
        'sort' => 'number|min:0',
        'status' => 'require|in:0,1',
        'id' => 'require|number|min:1',
    ];

    /**
     * 定义错误信息
     */
    protected $message = [
        'typename.require' => '分类名称不能为空',
        'typename.max' => '分类名称最多50个字符',
        'description.max' => '分类描述最多255个字符',
        'sort.number' => '排序必须是数字',
        'sort.min' => '排序不能小于0',
        'status.require' => '状态不能为空',
        'status.in' => '状态必须是0或1',
        'id.require' => 'ID不能为空',
        'id.number' => 'ID必须是数字',
        'id.min' => 'ID不能小于1',
    ];

    /**
     * 新增验证场景
     */
    public function scenePost()
    {
        return $this->only(['typename', 'description', 'sort', 'status']);
    }

    /**
     * 更新验证场景
     */
    public function scenePut()
    {
        return $this->only(['id', 'typename', 'description', 'sort', 'status']);
    }

    /**
     * 删除验证场景
     */
    public function sceneDelete()
    {
        return $this->only(['id']);
    }
}