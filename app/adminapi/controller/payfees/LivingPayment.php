<?php
namespace app\adminapi\controller\payfees;

use core\base\BaseController;
use app\service\payfees\LivingPaymentService;
use app\adminapi\validate\payfees\LivingPaymentValidate;

/**
 * 生活缴费控制器
 */
class LivingPayment extends BaseController
{
    /**
     * 服务实例
     * @var LivingPaymentService
     */
    private $service;

    /**
     * 构造方法
     * @param LivingPaymentService $service
     */
    function __construct(LivingPaymentService $service)
    {
        parent::__construct();
        $this->service = $service;
    }

    /**
     * 获取缴费列表
     * @return \think\Response
     */
    public function index()
    {
        $params = $this->request->param();
        $data = $this->service->getList($params);
        return $this->success($data);
    }

    /**
     * 获取缴费详情
     * @param int $id 缴费记录ID
     * @return \think\Response
     */
    public function read($id)
    {
        $data = $this->service->getInfo($id);
        return $this->success($data);
    }

    /**
     * 新增缴费记录
     * @return \think\Response
     */
    public function save()
    {
        $params = $this->request->param();
        $validate = new LivingPaymentValidate();
        if (!$validate->scene('post')->check($params)) {
            return $this->error($validate->getError());
        }
        $result = $this->service->save($params);
        return $this->success('保存成功', $result);
    }

    /**
     * 更新缴费记录
     * @param int $id 缴费记录ID
     * @return \think\Response
     */
    public function update($id)
    {
        $params = $this->request->param();
        $params['id'] = $id;
        $validate = new LivingPaymentValidate();
        if (!$validate->scene('put')->check($params)) {
            return $this->error($validate->getError());
        }
        $result = $this->service->update($params);
        return $this->success('更新成功', $result);
    }

    /**
     * 删除缴费记录
     * @param int $id 缴费记录ID
     * @return \think\Response
     */
    public function delete($id)
    {
        $validate = new LivingPaymentValidate();
        if (!$validate->scene('delete')->check(['id' => $id])) {
            return $this->error($validate->getError());
        }
        $result = $this->service->delete($id);
        return $this->success('删除成功', $result);
    }
}