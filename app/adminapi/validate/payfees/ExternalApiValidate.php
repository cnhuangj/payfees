<?php
namespace app\adminapi\validate\payfees;

use core\base\BaseValidate;

/**
 * 外部API管理验证器
 */
class ExternalApiValidate extends BaseValidate
{
    /**
     * 定义验证规则
     */
    protected $rule = [
        'agent_id' => 'require|max:50',
        'api_key' => 'max:255',
        'secret' => 'max:255',
        'ip_whitelist' => 'max:1000|checkIpWhitelist',
        'status' => 'require|in:0,1',
        'typename' => 'require|max:50',
        'typeid' => 'require|number|min:0',
        'parent_user_id' => 'number|min:0',
        'id' => 'require|number|min:1',
        'creator_id' => 'require|number|min:1',
        'category_id' => 'number|min:0',
        'category_name' => 'max:50',
    ];

    /**
     * 定义错误信息
     */
    protected $message = [
        'agent_id.require' => '代理ID不能为空',
        'agent_id.max' => '代理ID最多50个字符',
        'api_key.max' => 'API密钥最多255个字符',
        'secret.max' => '密钥最多255个字符',
        'ip_whitelist.max' => 'IP白名单最多1000个字符',
        'status.require' => '状态不能为空',
        'status.in' => '状态必须是0或1',
        'typename.require' => '类型名称不能为空',
        'typename.max' => '类型名称最多50个字符',
        'typeid.require' => '类型ID不能为空',
        'typeid.number' => '类型ID必须是数字',
        'typeid.min' => '类型ID不能小于0',
        'parent_user_id.number' => '上级用户ID必须是数字',
        'parent_user_id.min' => '上级用户ID不能小于0',
        'id.require' => 'ID不能为空',
        'id.number' => 'ID必须是数字',
        'id.min' => 'ID不能小于1',
        'creator_id.require' => '创建人ID不能为空',
        'creator_id.number' => '创建人ID必须是数字',
        'creator_id.min' => '创建人ID不能小于1',
    ];

    /**
     * 新增验证场景
     */
    public function scenePost()
    {
        return $this->only(['agent_id', 'api_key', 'secret', 'ip_whitelist', 'status', 'typename', 'typeid', 'parent_user_id', 'creator_id']);
    }

    /**
     * 更新验证场景
     */
    public function scenePut()
    {
        return $this->only(['id', 'agent_id', 'api_key', 'secret', 'ip_whitelist', 'status', 'typename', 'typeid', 'parent_user_id']);
    }

    /**
     * 删除验证场景
     */
    public function sceneDelete()
    {
        return $this->only(['id']);
    }
    
    /**
     * 验证IP白名单格式
     * @param string $value IP白名单字符串
     * @param string $rule 规则
     * @param array $data 数据
     * @return bool|string
     */
    protected function checkIpWhitelist($value, $rule, $data)
    {
        if (empty($value)) {
            return true;
        }
        
        // 支持多个IP，用逗号分隔
        $ips = explode(',', $value);
        foreach ($ips as $ip) {
            $ip = trim($ip);
            if (!empty($ip) && !filter_var($ip, FILTER_VALIDATE_IP)) {
                return "IP地址格式不正确: {$ip}";
            }
        }
        
        return true;
    }
}