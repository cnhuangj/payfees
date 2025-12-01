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

namespace app\service\payfees;

use think\facade\Db;
use think\facade\Log;

/**
 * 生活缴费服务层
 */
class LivingPaymentService
{
    /**
     * 获取缴费列表
     * @param array $params 查询参数
     * @return array
     */
    public function getList($params = [])
    {
        try {
            $query = Db::name('living_payment');
            
            // 可以根据参数进行条件筛选
            if (!empty($params)) {
                foreach ($params as $key => $value) {
                    if (!empty($value)) {
                        $query->where($key, $value);
                    }
                }
            }
            
            return $query->select()->toArray();
        } catch (\Exception $e) {
            Log::error('获取缴费列表失败：' . $e->getMessage());
            throw new \Exception('获取缴费列表失败');
        }
    }

    /**
     * 获取缴费详情
     * @param int $id
     * @return array
     * @throws \think\exception\DbException
     */
    public function getInfo($id)
    {
        $data = Db::name('living_payment')->find($id);
        
        if (!$data) {
            throw new \think\exception\HttpException(404, '数据不存在');
        }
        
        return $data;
    }

    /**
     * 保存缴费记录
     * @param array $data
     * @return int
     */
    public function save(array $data)
    {
        try {
            // 添加创建时间
            $data['create_time'] = date('Y-m-d H:i:s');
            $data['update_time'] = date('Y-m-d H:i:s');
            
            // 保存数据
            $id = Db::name('living_payment')->insertGetId($data);
            
            return $id;
        } catch (\Exception $e) {
            Log::error('创建生活缴费记录失败：' . $e->getMessage());
            throw new \think\exception\HttpException(500, '创建失败，请稍后重试');
        }
    }

    /**
     * 更新缴费记录
     * @param array $params 包含id和其他字段的数据
     * @return bool
     */
    public function update($params)
    {
        try {
            $id = $params['id'] ?? 0;
            unset($params['id']);
            return Db::name('living_payment')->where('id', $id)->update($params) > 0;
        } catch (\Exception $e) {
            Log::error('更新缴费记录失败：' . $e->getMessage());
            throw new \Exception('更新缴费记录失败');
        }
    }

    /**
     * 删除缴费记录
     * @param int $id
     * @return void
     * @throws \think\exception\DbException
     */
    public function delete($id)
    {
        try {
            // 检查记录是否存在
            $exist = Db::name('living_payment')->find($id);
            if (!$exist) {
                throw new \think\exception\HttpException(404, '数据不存在');
            }
            
            // 删除数据
            Db::name('living_payment')->delete($id);
        } catch (\think\exception\HttpException $e) {
            throw $e;
        } catch (\Exception $e) {
            Log::error('删除生活缴费记录失败：' . $e->getMessage());
            throw new \think\exception\HttpException(500, '删除失败，请稍后重试');
        }
    }
}
