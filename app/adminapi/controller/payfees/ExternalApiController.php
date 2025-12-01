<?php
namespace app\adminapi\controller\payfees;

use core\base\BaseController;
use app\service\payfees\ExternalApiService;
use app\adminapi\validate\payfees\ExternalApiValidate;

/**
 * 外部API管理控制器
 */
class ExternalApiController extends BaseController
{
    /**
     * 服务实例
     * @var ExternalApiService
     */
    private $service;

    /**
     * 构造方法
     * @param ExternalApiService $service
     */
    function __construct(ExternalApiService $service)
    {
        parent::__construct();
        $this->service = $service;
    }

    /**
     * 获取权限组列表
     * @return \think\response\Json
     */
    public function getPermissionGroups()
    {
        try {
            $result = $this->service->getPermissionGroups();
            return $this->success($result);
        } catch (\Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    /**
     * 获取外部API列表
     * @return \think\Response
     */
    public function index()
    {
        $params = $this->request->param();
        // 添加当前用户ID作为查询条件，实现权限控制
        $params['current_user_id'] = $this->request->uid;
        $data = $this->service->getList($params);
        return $this->success($data);
    }

    /**
     * 获取外部API详情
     * @param int $id API记录ID
     * @return \think\Response
     */
    public function read($id)
    {
        $params = [
            'id' => $id,
            'current_user_id' => $this->request->uid
        ];
        $data = $this->service->getInfo($params);
        return $this->success($data);
    }

    /**
     * 新增外部API
     * @return \think\Response
     */
    public function save()
    {
        $params = $this->request->param();
        // 添加创建人ID
        $params['creator_id'] = $this->request->uid;
        
        $validate = new ExternalApiValidate();
        if (!$validate->scene('post')->check($params)) {
            return $this->error($validate->getError());
        }
        
        $result = $this->service->save($params);
        return $this->success('创建成功', $result);
    }

    /**
     * 更新外部API
     * @param int $id API记录ID
     * @return \think\Response
     */
    public function update($id)
    {
        $params = $this->request->param();
        $params['id'] = $id;
        $params['current_user_id'] = $this->request->uid;
        
        $validate = new ExternalApiValidate();
        if (!$validate->scene('put')->check($params)) {
            return $this->error($validate->getError());
        }
        
        $result = $this->service->update($params);
        return $this->success('更新成功', $result);
    }

    /**
     * 删除外部API
     * @param int $id API记录ID
     * @return \think\Response
     */
    public function delete($id)
    {
        $params = [
            'id' => $id,
            'current_user_id' => $this->request->uid
        ];
        
        $validate = new ExternalApiValidate();
        if (!$validate->scene('delete')->check(['id' => $id])) {
            return $this->error($validate->getError());
        }
        
        $result = $this->service->delete($params);
        return $this->success('删除成功', $result);
    }
    
    /**
     * 生成API密钥
     * @return \think\Response
     */
    public function generateApiKey()
    {
        $key = $this->service->generateApiKey();
        return $this->success($key);
    }
    
    /**
     * 获取外部API分类列表
     * @return \think\response\Json
     */
    public function getTypeList()
    {
        try {
            $params = $this->request->param();
            $result = $this->service->getTypeList($params);
            return $this->success($result);
        } catch (\Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    /**
     * 获取外部API分类详情
     * @param int $id 分类ID
     * @return \think\response\Json
     */
    public function getTypeInfo($id)
    {
        try {
            $result = $this->service->getTypeInfo($id);
            return $this->success($result);
        } catch (\Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    /**
     * 新增外部API分类
     * @return \think\response\Json
     */
    public function saveType()
    {
        try {
            $params = $this->request->post();
            $result = $this->service->saveType($params);
            return $this->success($result);
        } catch (\Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    /**
     * 更新外部API分类
     * @param int $id 分类ID
     * @return \think\response\Json
     */
    public function updateType($id)
    {
        try {
            $params = $this->request->put();
            $params['id'] = $id;
            $result = $this->service->updateType($params);
            return $this->success($result);
        } catch (\Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    /**
     * 删除外部API分类
     * @param int $id 分类ID
     * @return \think\response\Json
     */
    public function deleteType($id)
    {
        try {
            $result = $this->service->deleteType($id);
            return $this->success($result);
        } catch (\Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    /**
     * 获取所有启用的分类列表（用于下拉选择）
     * @return \think\response\Json
     */
    public function getAllTypes()
    {
        try {
            $result = $this->service->getAllTypes();
            return $this->success($result);
        } catch (\Exception $e) {
            return $this->error($e->getMessage());
        }
    }
}
