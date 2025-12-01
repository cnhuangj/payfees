<template>
  <div class="external-api-management">
    <div class="header flex justify-between items-center mb-4">
      <h2 class="text-xl font-bold">外部API管理</h2>
      <a-button type="primary" @click="handleAdd">
        <PlusOutlined />
        添加API
      </a-button>
    </div>

    <!-- 搜索条件 -->
    <div class="search-form bg-white p-4 rounded-lg shadow-sm mb-4">
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="form-item">
          <label class="form-label">代理ID</label>
          <a-input v-model:value="searchForm.agent_id" placeholder="请输入代理ID" />
        </div>
        <div class="form-item">
          <label class="form-label">类型名称</label>
          <a-input v-model:value="searchForm.typename" placeholder="请输入类型名称" />
        </div>
        <div class="form-item">
          <label class="form-label">分类</label>
          <a-select v-model:value="searchForm.typeid" placeholder="请选择分类">
            <a-select-option value="">全部分类</a-select-option>
            <a-select-option v-for="item in apiTypes" :key="item.id" :value="item.id">{{ item.typename }}</a-select-option>
          </a-select>
        </div>
        <div class="form-item">
          <label class="form-label">状态</label>
          <a-select v-model:value="searchForm.status" placeholder="请选择状态">
            <a-select-option value="">全部</a-select-option>
            <a-select-option value="1">启用</a-select-option>
            <a-select-option value="0">禁用</a-select-option>
          </a-select>
        </div>
      </div>
      <div class="mt-4 flex justify-end gap-2">
        <a-button @click="handleReset">重置</a-button>
        <a-button type="primary" @click="handleSearch">搜索</a-button>
      </div>
    </div>

    <!-- 数据表格 -->
    <div class="data-table bg-white rounded-lg shadow-sm overflow-hidden">
      <a-table 
        :loading="loading" 
        :data-source="tableData" 
        :columns="columns"
        :pagination="false"
        row-key="id"
      >
        <template #bodyCell="{ column, record }">
          <template v-if="column.key === 'api_key'">
            <div class="text-ellipsis" :title="record.api_key">{{ formatApiKey(record.api_key) }}</div>
          </template>
          <template v-else-if="column.key === 'ip_whitelist'">
            <div class="text-ellipsis" :title="record.ip_whitelist">
              {{ record.ip_whitelist || '-' }}
            </div>
          </template>
          <template v-else-if="column.key === 'status'">
            <a-switch
              v-model:checked="record.status"
              checked-value="1"
              unchecked-value="0"
              @change="handleStatusChange(record)"
            />
          </template>
          <template v-else-if="column.key === 'action'">
            <a-space>
              <a-button type="primary" size="small" @click="handleEdit(record)">编辑</a-button>
              <a-button type="primary" danger size="small" @click="handleDelete(record)">删除</a-button>
            </a-space>
          </template>
        </template>
      </a-table>
    </div>

    <!-- 分页 -->
    <div class="pagination mt-4 flex justify-between items-center">
      <div class="text-sm">
        共 {{ total }} 条记录
      </div>
      <a-pagination
        v-model:current="pagination.currentPage"
        v-model:page-size="pagination.pageSize"
        :page-size-options="['10', '20', '50', '100']"
        show-size-changer
        show-quick-jumper
        :total="total"
        :show-total="(total, range) => `${range[0]}-${range[1]} 共 ${total} 条`"
        @change="handleCurrentChange"
        @show-size-change="handleSizeChange"
      />
    </div>

    <!-- 添加/编辑弹窗 -->
    <a-modal v-model:open="dialogVisible" :title="dialogType === 'add' ? '添加外部API' : '编辑外部API'" width="600px" @ok="handleSubmit" @cancel="dialogVisible = false">
      <a-form ref="formRef" :model="formData" :rules="rules" :label-col="{ span: 4 }" :wrapper-col="{ span: 20 }">
        <a-form-item label="代理ID" name="agent_id">
          <a-input-number v-model:value="formData.agent_id" placeholder="请输入代理ID" style="width: 100%" />
        </a-form-item>
        <a-form-item label="类型ID" name="typeid">
          <a-select v-model:value="formData.typeid" placeholder="请选择类型">
            <a-select-option
              v-for="item in apiTypes"
              :key="item.id"
              :value="item.id"
            >
              {{ item.typename }}
            </a-select-option>
          </a-select>
        </a-form-item>
        <a-form-item label="API密钥" name="api_key">
          <a-input v-model:value="formData.api_key" placeholder="请输入API密钥" />
          <a-button size="small" @click="generateApiKey" style="margin-top: 8px;">生成随机密钥</a-button>
        </a-form-item>
        <a-form-item label="IP白名单" name="ip_whitelist">
          <a-textarea v-model:value="formData.ip_whitelist" placeholder="请输入IP白名单，多个IP用逗号分隔" />
        </a-form-item>
        <a-form-item label="状态" name="status">
          <a-switch v-model:checked="formData.status" :checked-value="1" :un-checked-value="0" />
        </a-form-item>
        <a-form-item label="备注" name="remark">
          <a-textarea v-model:value="formData.remark" placeholder="请输入备注" />
        </a-form-item>
      </a-form>
    </a-modal>

    <!-- 权限组选择弹窗 -->
    <a-modal v-model:open="permissionDialogVisible" title="选择权限组" width="500px" @ok="confirmPermission" @cancel="permissionDialogVisible = false">
      <a-tree
        :tree-data="permissionGroups"
        checkable
        v-model:checkedKeys="selectedPermissionKeys"
        :field-names="permissionTreeProps"
      />
    </a-modal>
  </div>
</template>

<script setup lang="ts">
import { ref, reactive, computed, onMounted } from 'vue'
import { message, Modal } from 'ant-design-vue'
import { PlusOutlined } from '@ant-design/icons-vue'
import { getExternalApiList, getExternalApiInfo, addExternalApi, updateExternalApi, deleteExternalApi, getPermissionGroups, getAllExternalApiTypes } from '@/api/payfees/externalApi'

// 响应式数据
const loading = ref(false)
const tableData = ref([])
const total = ref(0)
const dialogVisible = ref(false)
const dialogType = ref('add')
const permissionDialogVisible = ref(false)
const permissionGroups = ref([])
const selectedPermissionKeys = ref([]) // 选中的权限组
const permissionTreeProps = {
  title: 'name',
  key: 'id',
  children: 'children'
}
const apiTypes = ref([]) // API分类列表
const currentRow = ref(null) // 当前操作行数据

// 表格列配置
const columns = [
  {
    title: 'ID',
    dataIndex: 'id',
    key: 'id',
    width: 80
  },
  {
    title: '代理ID',
    dataIndex: 'agent_id',
    key: 'agent_id'
  },
  {
    title: '类型名称',
    dataIndex: 'typename',
    key: 'typename'
  },
  {
    title: '类型ID',
    dataIndex: 'typeid',
    key: 'typeid',
    width: 100
  },
  {
    title: '分类名称',
    dataIndex: 'category_name',
    key: 'category_name',
    width: 120
  },
  {
    title: 'API密钥',
    dataIndex: 'api_key',
    key: 'api_key'
  },
  {
    title: 'IP白名单',
    dataIndex: 'ip_whitelist',
    key: 'ip_whitelist'
  },
  {
    title: '状态',
    dataIndex: 'status',
    key: 'status',
    width: 100
  },
  {
    title: '创建人ID',
    dataIndex: 'creator_id',
    key: 'creator_id',
    width: 120
  },
  {
    title: '创建时间',
    dataIndex: 'create_time',
    key: 'create_time',
    width: 180
  },
  {
    title: '更新时间',
    dataIndex: 'update_time',
    key: 'update_time',
    width: 180
  },
  {
    title: '操作',
    key: 'action',
    width: 150,
    fixed: 'right'
  }
]

// 搜索表单
const searchForm = reactive({
  agent_id: '',
  typename: '',
  status: '',
  typeid: '' // 添加分类ID搜索
})

// 分页配置
const pagination = reactive({
  currentPage: 1,
  pageSize: 10
})

// 表单数据
const formData = reactive({
  id: '',
  agent_id: '',
  api_key: '',
  ip_whitelist: '',
  status: '1',
  typeid: '',
  remark: ''
})

// 表单验证规则
const rules = {
  agent_id: [
    { required: true, message: '请输入代理ID', trigger: 'blur' },
    { max: 50, message: '代理ID最多50个字符', trigger: 'blur' }
  ],
  typeid: [
    { required: true, message: '请选择类型ID', trigger: 'change' }
  ],
  api_key: [
    { required: true, message: '请输入API密钥', trigger: 'blur' }
  ],
  status: [
    { required: true, message: '请选择状态', trigger: 'change' }
  ]
}

// 组件实例
const formRef = ref()
const permissionTree = ref()

// 格式化API密钥显示
const formatApiKey = (key: string) => {
  if (!key || key.length <= 8) return key
  return key.substring(0, 4) + '****' + key.substring(key.length - 4)
}

// 获取API列表
const loadData = async () => {
  loading.value = true
  try {
    const params = {
      ...searchForm,
      page: pagination.currentPage,
      limit: pagination.pageSize
    }
    const res = await getExternalApiList(params)
    if (res.code === 1) {
      tableData.value = res.data.list
      total.value = res.data.total
    } else {
      message.error(res.msg || '获取数据失败')
    }
  } catch (error) {
    message.error('获取数据失败')
  } finally {
    loading.value = false
  }
}

// 搜索
const handleSearch = () => {
  pagination.currentPage = 1
  loadData()
}

// 重置
const handleReset = () => {
  searchForm.agent_id = ''
  searchForm.typename = ''
  searchForm.status = ''
  searchForm.typeid = '' // 重置分类搜索
  pagination.currentPage = 1
  loadData()
}

// 分页大小改变
const handleSizeChange = (size: number) => {
  pagination.pageSize = size
  loadData()
}

// 页码改变
const handleCurrentChange = (current: number) => {
  pagination.currentPage = current
  loadData()
}

// 添加
const handleAdd = () => {
  dialogType.value = 'add'
  // 重置表单数据
  formData.id = ''
  formData.agent_id = ''
  formData.api_key = ''
  formData.ip_whitelist = ''
  formData.status = '1'
  formData.typeid = ''
  formData.remark = ''
  dialogVisible.value = true
}

// 编辑
const handleEdit = async (row: any) => {
  dialogType.value = 'edit'
  try {
    const res = await getExternalApiInfo(row.id)
    if (res.code === 200) {
      Object.assign(formData, res.data)
      dialogVisible.value = true
    } else {
      message.error(res.msg || '获取详情失败')
    }
  } catch (error) {
    message.error('获取详情失败')
  }
}

// 删除
const handleDelete = async (row: any) => {
  try {
    await Modal.confirm({
      title: '删除确认',
      content: '确定要删除该API吗？',
      okText: '确定',
      cancelText: '取消',
      onOk: async () => {
        const res = await deleteExternalApi(row.id)
        if (res.code === 200) {
          message.success('删除成功')
          loadData()
        } else {
          message.error(res.msg || '删除失败')
        }
      },
      onCancel: () => {}
    })
  } catch (error) {
    message.error('删除失败')
  }
}

// 提交表单
const handleSubmit = async () => {
  try {
    await formRef.value.validate()
    let res
    if (dialogType.value === 'add') {
      res = await addExternalApi(formData)
    } else {
      res = await updateExternalApi(formData)
    }
    if (res.code === 1) {
      message.success(dialogType.value === 'add' ? '添加成功' : '编辑成功')
      dialogVisible.value = false
      loadData()
    } else {
      message.error(res.msg || '操作失败')
    }
  } catch (error) {
    // 表单验证失败
  }
}

// 改变状态
const handleStatusChange = async (row: any) => {
  try {
    const res = await updateExternalApi({
      id: row.id,
      status: row.status
    })
    if (res.code !== 1) {
      message.error(res.msg || '更新状态失败')
      row.status = row.status === '1' ? '0' : '1' // 恢复原状态
    }
  } catch (error) {
    message.error('更新状态失败')
    row.status = row.status === '1' ? '0' : '1' // 恢复原状态
  }
}

// 生成随机API密钥
const generateApiKey = () => {
  formData.api_key = Math.random().toString(36).substring(2, 15) + Math.random().toString(36).substring(2, 15)
}

// 分配权限
const handlePermission = (row: any) => {
  currentRow.value = row
  permissionDialogVisible.value = true
  // 获取权限组列表
  loadPermissionGroups()
  // 获取当前权限
  getCurrentPermissions(row.id)
}

// 获取权限组列表
const loadPermissionGroups = async () => {
  try {
    const res = await getPermissionGroups()
    if (res.code === 200) {
      permissionGroups.value = res.data || []
    } else {
      message.error(res.msg || '获取权限组失败')
    }
  } catch (error) {
    message.error('获取权限组失败')
  }
}

// 获取当前权限
const getCurrentPermissions = async (id: number) => {
  try {
    const res = await getExternalApiInfo(id)
    if (res.code === 200) {
      const permissions = res.data.permissions || []
      selectedPermissionKeys.value = permissions.map((item: any) => item.id)
    } else {
      message.error(res.msg || '获取权限失败')
    }
  } catch (error) {
    message.error('获取权限失败')
  }
}

// 确认权限分配
const confirmPermission = async () => {
  try {
    const res = await updateExternalApi({
      id: currentRow.value.id,
      permission_ids: selectedPermissionKeys.value
    })
    if (res.code === 200) {
      message.success('权限分配成功')
      permissionDialogVisible.value = false
    } else {
      message.error(res.msg || '权限分配失败')
    }
  } catch (error) {
    message.error('权限分配失败')
  }
}

// 初始化
onMounted(() => {
  loadData()
  loadApiTypes()
})

// 加载API分类列表
const loadApiTypes = async () => {
  try {
    const res = await getAllExternalApiTypes()
    if (res.code === 1) {
      apiTypes.value = res.data
    }
  } catch (error) {
    message.error('加载API分类失败')
  }
}
</script>

<style scoped>
.external-api-management {
  padding: 20px;
}

.form-item {
  margin-bottom: 16px;
}

.form-label {
  display: block;
  margin-bottom: 8px;
  font-weight: 500;
}

.form-input {
  width: 100%;
  padding: 8px 12px;
  border: 1px solid #dcdfe6;
  border-radius: 4px;
  transition: border-color 0.3s;
}

.form-input:focus {
  outline: none;
  border-color: #409eff;
}

.btn {
  padding: 8px 16px;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  transition: all 0.3s;
}

.btn-primary {
  background-color: #409eff;
  color: white;
}

.btn-primary:hover {
  background-color: #66b1ff;
}

.btn-default {
  background-color: #fff;
  color: #606266;
  border: 1px solid #dcdfe6;
}

.btn-default:hover {
  border-color: #c6e2ff;
  color: #409eff;
}

.btn-danger {
  background-color: #f56c6c;
  color: white;
}

.btn-danger:hover {
  background-color: #f78989;
}
</style>