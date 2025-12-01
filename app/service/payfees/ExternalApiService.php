<?php
namespace app\service\payfees;

use think\facade\Db;
use think\facade\Log;

/**
 * 外部API管理服务层
 */
class ExternalApiService
{
    /**
     * 获取外部API列表
     * @param array $params 查询参数
     * @return array
     */
    public function getList($params = [])
    {
        try {
            $page = $params['page'] ?? 1;
            $limit = $params['limit'] ?? 10;
            $currentUserId = $params['current_user_id'] ?? 0;
            
            // 构建权限查询条件
            $where = [];
            if ($currentUserId) {
                // 获取当前用户及其所有下级用户ID
                $userIds = $this->getUserAndSubUserIds($currentUserId);
                $where[] = ['creator_id', 'in', $userIds];
            }
            
            // 其他查询条件
            if (!empty($params['agent_id'])) {
                $where[] = ['agent_id', '=', $params['agent_id']];
            }
            if (!empty($params['typename'])) {
                $where[] = ['typename', 'like', '%' . $params['typename'] . '%'];
            }
            if (isset($params['status']) && $params['status'] !== '') {
                $where[] = ['status', '=', $params['status']];
            }
            if (!empty($params['typeid'])) {
                $where[] = ['typeid', '=', $params['typeid']];
            }
            
            // 获取列表数据
            $list = Db::name('external_api')
                ->where($where)
                ->page($page, $limit)
                ->order('id desc')
                ->select()
                ->toArray();
                
            // 隐藏敏感信息
            foreach ($list as &$item) {
                $item['api_key'] = substr($item['api_key'], 0, 8) . '******' . substr($item['api_key'], -4);
                $item['secret'] = substr($item['secret'], 0, 4) . '************************' . substr($item['secret'], -4);
            }
            
            $total = Db::name('external_api')
                ->where($where)
                ->count();
                
            return [
                'list' => $list,
                'total' => $total,
                'page' => $page,
                'limit' => $limit
            ];
        } catch (\Exception $e) {
            Log::error('获取外部API列表失败：' . $e->getMessage());
            throw new \Exception('获取外部API列表失败');
        }
    }

    /**
     * 获取外部API详情
     * @param array $params 查询参数
     * @return array
     */
    public function getInfo($params)
    {
        try {
            $id = $params['id'] ?? 0;
            $currentUserId = $params['current_user_id'] ?? 0;
            
            // 构建权限查询条件
            $where = [['id', '=', $id]];
            if ($currentUserId) {
                // 获取当前用户及其所有下级用户ID
                $userIds = $this->getUserAndSubUserIds($currentUserId);
                $where[] = ['creator_id', 'in', $userIds];
            }
            
            $data = Db::name('external_api')
                ->where($where)
                ->find();
                
            if (!$data) {
                throw new \Exception('数据不存在或无权限访问');
            }
            
            // 隐藏敏感信息
            $data['api_key'] = substr($data['api_key'], 0, 8) . '******' . substr($data['api_key'], -4);
            $data['secret'] = substr($data['secret'], 0, 4) . '************************' . substr($data['secret'], -4);
            
            return $data;
        } catch (\Exception $e) {
            Log::error('获取外部API详情失败：' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * 新增外部API
     * @param array $params 数据参数
     * @return array
     */
    public function save($params)
    {
        try {
            // 生成API密钥和密钥
            if (empty($params['api_key'])) {
                $params['api_key'] = $this->generateApiKey();
            }
            if (empty($params['secret'])) {
                $params['secret'] = $this->generateSecret();
            }
            
            // 处理IP白名单
            if (isset($params['ip_whitelist']) && is_string($params['ip_whitelist'])) {
                $params['ip_whitelist'] = trim($params['ip_whitelist']);
            }
            
            // 设置默认值
            $params['status'] = $params['status'] ?? 1;
            $params['create_time'] = date('Y-m-d H:i:s');
            $params['update_time'] = date('Y-m-d H:i:s');
            
            // 如果提供了typeid，获取对应的typename
            if (!empty($params['typeid'])) {
                $typeInfo = Db::name('external_api_type')->where('id', $params['typeid'])->find();
                if ($typeInfo) {
                    $params['typename'] = $typeInfo['typename'];
                }
            }
            
            // 保存数据
            $id = Db::name('external_api')->insertGetId($params);
            
            // 返回完整信息（包含原始密钥）
            $result = $params;
            $result['id'] = $id;
            
            return $result;
        } catch (\Exception $e) {
            Log::error('创建外部API失败：' . $e->getMessage());
            throw new \Exception('创建外部API失败');
        }
    }

    /**
     * 更新外部API
     * @param array $params 数据参数
     * @return bool
     */
    public function update($params)
    {
        try {
            $id = $params['id'] ?? 0;
            $currentUserId = $params['current_user_id'] ?? 0;
            
            // 检查权限
            $where = [['id', '=', $id]];
            if ($currentUserId) {
                $userIds = $this->getUserAndSubUserIds($currentUserId);
                $where[] = ['creator_id', 'in', $userIds];
            }
            
            $exist = Db::name('external_api')->where($where)->find();
            if (!$exist) {
                throw new \Exception('数据不存在或无权限访问');
            }
            
            // 移除不需要更新的字段
            unset($params['id'], $params['current_user_id'], $params['api_key'], $params['secret']);
            
            // 如果提供了typeid，获取对应的typename
            if (!empty($params['typeid'])) {
                $typeInfo = Db::name('external_api_type')->where('id', $params['typeid'])->find();
                if ($typeInfo) {
                    $params['typename'] = $typeInfo['typename'];
                }
            }
            
            // 处理IP白名单
            if (isset($params['ip_whitelist']) && is_string($params['ip_whitelist'])) {
                $params['ip_whitelist'] = trim($params['ip_whitelist']);
            }
            
            // 更新时间
            $params['update_time'] = date('Y-m-d H:i:s');
            
            // 更新数据
            return Db::name('external_api')->where('id', $id)->update($params) > 0;
        } catch (\Exception $e) {
            Log::error('更新外部API失败：' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * 删除外部API
     * @param array $params 删除参数
     * @return bool
     */
    public function delete($params)
    {
        try {
            $id = $params['id'] ?? 0;
            $currentUserId = $params['current_user_id'] ?? 0;
            
            // 检查权限
            $where = [['id', '=', $id]];
            if ($currentUserId) {
                $userIds = $this->getUserAndSubUserIds($currentUserId);
                $where[] = ['creator_id', 'in', $userIds];
            }
            
            $exist = Db::name('external_api')->where($where)->find();
            if (!$exist) {
                throw new \Exception('数据不存在或无权限访问');
            }
            
            // 删除数据
            return Db::name('external_api')->where('id', $id)->delete() > 0;
        } catch (\Exception $e) {
            Log::error('删除外部API失败：' . $e->getMessage());
            throw $e;
        }
    }
    
    /**
     * 生成API密钥
     * @return string
     */
    public function generateApiKey()
    {
        return 'api_' . md5(uniqid() . time() . rand(10000, 99999));
    }
    
    /**
     * 生成密钥
     * @return string
     */
    private function generateSecret()
    {
        return md5(uniqid() . time() . rand(100000, 999999) . uniqid());
    }
    
    /**
     * 获取用户及其所有下级用户ID
     * @param int $userId 当前用户ID
     * @return array
     */
    private function getUserAndSubUserIds($userId)
    {
        try {
            // 简化权限管理，只返回当前用户ID
            // 在实际项目中，这里应该根据业务逻辑获取用户层级关系
            return [$userId];
        } catch (\Exception $e) {
            Log::error('获取用户关系失败：' . $e->getMessage());
            return [$userId]; // 出错时只返回当前用户ID
        }
    }
    
    /**
     * 获取外部API分类列表
     * @param array $params 查询参数
     * @return array
     */
    public function getTypeList($params = [])
    {
        try {
            $page = $params['page'] ?? 1;
            $limit = $params['limit'] ?? 10;
            
            $where = [];
            if (isset($params['status']) && $params['status'] !== '') {
                $where[] = ['status', '=', $params['status']];
            }
            if (!empty($params['typename'])) {
                $where[] = ['typename', 'like', '%' . $params['typename'] . '%'];
            }
            
            $list = Db::name('external_api_type')
                ->where($where)
                ->page($page, $limit)
                ->order('sort asc, id desc')
                ->select()
                ->toArray();
                
            $total = Db::name('external_api_type')
                ->where($where)
                ->count();
                
            return [
                'list' => $list,
                'total' => $total,
                'page' => $page,
                'limit' => $limit
            ];
        } catch (\Exception $e) {
            Log::error('获取外部API分类列表失败：' . $e->getMessage());
            throw new \Exception('获取外部API分类列表失败');
        }
    }
    
    /**
     * 获取外部API分类详情
     * @param int $id 分类ID
     * @return array
     */
    public function getTypeInfo($id)
    {
        try {
            $data = Db::name('external_api_type')->where('id', $id)->find();
            if (!$data) {
                throw new \Exception('分类不存在');
            }
            return $data;
        } catch (\Exception $e) {
            Log::error('获取外部API分类详情失败：' . $e->getMessage());
            throw $e;
        }
    }
    
    /**
     * 新增外部API分类
     * @param array $params 数据参数
     * @return array
     */
    public function saveType($params)
    {
        try {
            $params['create_time'] = time();
            $params['update_time'] = time();
            
            $id = Db::name('external_api_type')->insertGetId($params);
            
            $result = $params;
            $result['id'] = $id;
            return $result;
        } catch (\Exception $e) {
            Log::error('创建外部API分类失败：' . $e->getMessage());
            throw new \Exception('创建外部API分类失败');
        }
    }
    
    /**
     * 更新外部API分类
     * @param array $params 数据参数
     * @return bool
     */
    public function updateType($params)
    {
        try {
            $id = $params['id'] ?? 0;
            
            $exist = Db::name('external_api_type')->where('id', $id)->find();
            if (!$exist) {
                throw new \Exception('分类不存在');
            }
            
            unset($params['id']);
            $params['update_time'] = time();
            
            return Db::name('external_api_type')->where('id', $id)->update($params) > 0;
        } catch (\Exception $e) {
            Log::error('更新外部API分类失败：' . $e->getMessage());
            throw $e;
        }
    }
    
    /**
     * 删除外部API分类
     * @param int $id 分类ID
     * @return bool
     */
    public function deleteType($id)
    {
        try {
            // 检查是否有API在使用这个分类
            $count = Db::name('external_api')->where('typeid', $id)->count();
            if ($count > 0) {
                throw new \Exception('该分类下有API，无法删除');
            }
            
            return Db::name('external_api_type')->where('id', $id)->delete() > 0;
        } catch (\Exception $e) {
            Log::error('删除外部API分类失败：' . $e->getMessage());
            throw $e;
        }
    }
    
    /**
     * 获取所有启用的分类列表（用于下拉选择）
     * @return array
     */
    public function getAllTypes()
    {
        try {
            return Db::name('external_api_type')
                ->where('status', '=', 1)
                ->order('sort asc, id desc')
                ->select()
                ->toArray();
        } catch (\Exception $e) {
            Log::error('获取外部API分类列表失败：' . $e->getMessage());
            return [];
        }
    }
    
    /**
     * 获取权限组列表
     * @return array
     */
    public function getPermissionGroups()
    {
        try {
            // 这里返回权限组数据
            // 实际实现需要根据数据库结构调整
            return Db::name('auth_group')
                ->where('status', '=', 1)
                ->field('id, title as name')
                ->select()
                ->toArray();
        } catch (\Exception $e) {
            Log::error('获取权限组失败：' . $e->getMessage());
            return [];
        }
    }
}