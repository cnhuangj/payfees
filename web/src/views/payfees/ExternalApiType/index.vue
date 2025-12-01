<template>
  <div class="external-api-type-management">
    <div class="header flex justify-between items-center mb-4">
      <h2 class="text-xl font-bold">外部API分类管理</h2>
      <a-button type="primary" @click="handleAdd">
        <template #icon><plus-outlined /></template>
        添加分类
      </a-button>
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
          <template v-if="column.key === 'status'">
            <a-tag :color="record.status === '1' ? 'green' : 'red'">
              {{ record.status === '1' ? '启用' : '禁用' }}
            </a-tag>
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
    <a-modal
      v-model:open="dialogVisible"
      :title="dialogType === 'add' ? '添加分类' : '编辑分类'"
      width="500px"
      @ok="handleSubmit"
      @cancel="dialogVisible = false"
    >
      <a-form ref="formRef" :model="formData" :rules="rules" :label-col="{ span: 4 }" :wrapper-col="{ span: 20 }">
        <a-form-item label="分类名称" name="typename">
          <a-input v-model:value="formData.typename" placeholder="请输入分类名称" />
        </a-form-item>
        <a-form-item label="描述" name="description">
          <a-textarea v-model:value="formData.description" placeholder="请输入描述" :rows="3" />
        </a-form-item>
        <a-form-item label="排序" name="sort">
          <a-input-number v-model:value="formData.sort" :min="0" :max="999" />
        </a-form-item>
        <a-form-item label="状态" name="status">
          <a-switch v-model:checked="formData.status" checked-value="1" unchecked-value="0" />
        </a-form-item>
      </a-form>
    </a-modal>
  </div>
</template>

<script setup lang="ts">
import { ref, reactive, onMounted } from 'vue'
import { message, Modal } from 'ant-design-vue'
import { PlusOutlined } from '@ant-design/icons-vue'
import {
  getExternalApiTypeList,
  getExternalApiTypeInfo,
  addExternalApiType,
  updateExternalApiType,
  deleteExternalApiType
} from '@/api/payfees/externalApi'

// 响应式数据
const loading = ref(false)
const tableData = ref([])
const total = ref(0)
const dialogVisible = ref(false)
const dialogType = ref('add')

// 表格列配置
const columns = [
  {
    title: 'ID',
    dataIndex: 'id',
    key: 'id',
    width: 80
  },
  {
    title: '分类名称',
    dataIndex: 'typename',
    key: 'typename'
  },
  {
    title: '描述',
    dataIndex: 'description',
    key: 'description'
  },
  {
    title: '排序',
    dataIndex: 'sort',
    key: 'sort',
    width: 100
  },
  {
    title: '状态',
    dataIndex: 'status',
    key: 'status',
    width: 100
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

// 分页配置
const pagination = reactive({
  currentPage: 1,
  pageSize: 10
})

// 表单数据
const formData = reactive({
  id: '',
  typename: '',
  description: '',
  sort: 0,
  status: '1'
})

// 表单验证规则
const rules = {
  typename: [
    { required: true, message: '请输入分类名称', trigger: 'blur' },
    { max: 50, message: '分类名称最多50个字符', trigger: 'blur' }
  ],
  description: [
    { max: 255, message: '描述最多255个字符', trigger: 'blur' }
  ],
  sort: [
    { type: 'number', message: '排序必须是数字', trigger: 'blur' }
  ],
  status: [
    { required: true, message: '请选择状态', trigger: 'change' }
  ]
}

// 组件实例
const formRef = ref()

// 获取分类列表
const loadData = async () => {
  loading.value = true
  try {
    const params = {
      page: pagination.currentPage,
      limit: pagination.pageSize
    }
    const res = await getExternalApiTypeList(params)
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

// 分页大小改变
const handleSizeChange = (current: number, size: number) => {
  pagination.pageSize = size
  pagination.currentPage = 1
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
  formData.typename = ''
  formData.description = ''
  formData.sort = 0
  formData.status = '1'
  dialogVisible.value = true
}

// 编辑
const handleEdit = async (row: any) => {
  dialogType.value = 'edit'
  try {
    const res = await getExternalApiTypeInfo(row.id)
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
const handleDelete = (row: any) => {
  Modal.confirm({
    title: '删除确认',
    content: `确定要删除分类 "${row.typename}" 吗？`,
    onOk: async () => {
      try {
        const res = await deleteExternalApiType(row.id)
        if (res.code === 200) {
          message.success('删除成功')
          loadData()
        } else {
          message.error(res.msg || '删除失败')
        }
      } catch (error) {
        message.error('删除失败')
      }
    }
  })
}

// 提交表单
const handleSubmit = async () => {
  try {
    await formRef.value.validate()
    let res
    if (dialogType.value === 'add') {
      res = await addExternalApiType(formData)
    } else {
      res = await updateExternalApiType(formData.id, formData)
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

// 初始化
onMounted(() => {
  loadData()
})
</script>

<style scoped>
.external-api-type-management {
  padding: 20px;
}

.pagination {
  margin-top: 16px;
}
</style>