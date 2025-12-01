import request from '@/utils/request'
import type { AxiosRequestConfig } from 'axios'

/**
 * 获取外部API列表
 * @param params 查询参数
 * @returns 响应数据
 */
export const getExternalApiList = (params: any) => {
  return request({
    url: '/payfees/externalapi',
    method: 'get',
    params
  })
}

/**
 * 获取外部API详情
 * @param id API ID
 * @returns 响应数据
 */
export const getExternalApiInfo = (id: number) => {
  return request({
    url: `/payfees/externalapi/${id}`,
    method: 'get'
  })
}

/**
 * 添加外部API
 * @param data API数据
 * @returns 响应数据
 */
export const addExternalApi = (data: any) => {
  return request({
    url: '/payfees/externalapi',
    method: 'post',
    data
  })
}

/**
 * 更新外部API
 * @param data API数据
 * @returns 响应数据
 */
export const updateExternalApi = (data: any) => {
  return request({
    url: `/payfees/externalapi/${data.id}`,
    method: 'put',
    data
  })
}

/**
 * 删除外部API
 * @param id API ID
 * @returns 响应数据
 */
export const deleteExternalApi = (id: number) => {
  return request({
    url: `/payfees/externalapi/${id}`,
    method: 'delete'
  })
}

/**
 * 获取权限组列表
 * @returns 响应数据
 */
export const getPermissionGroups = () => {
  return request({
    url: '/payfees/externalapi/getPermissionGroups',
    method: 'get'
  })
}

/**
 * 生成API密钥
 * @returns 响应数据
 */
export const generateApiKey = () => {
  return request({
    url: '/payfees/externalapi/generateApiKey',
    method: 'post'
  })
}

// 获取外部API分类列表
export const getExternalApiTypeList = (params?: any) => {
  return request.get('/payfees/externalapi/types', params)
}

// 获取外部API分类详情
export const getExternalApiTypeInfo = (id: number) => {
  return request.get(`/payfees/externalapi/type/${id}`)
}

// 添加外部API分类
export const addExternalApiType = (params: any) => {
  return request.post('/payfees/externalapi/type', params)
}

// 更新外部API分类
export const updateExternalApiType = (id: number, params: any) => {
  return request.put(`/payfees/externalapi/type/${id}`, params)
}

// 删除外部API分类
export const deleteExternalApiType = (id: number) => {
  return request.delete(`/payfees/externalapi/type/${id}`)
}

// 获取所有启用的分类（下拉选择用）
export const getAllExternalApiTypes = () => {
  return request.get('/payfees/externalapi/allTypes')
}