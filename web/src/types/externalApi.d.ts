// 外部API类型声明

declare module '@/api/payfees/externalApi' {
  interface ApiResponse<T = any> {
    code: number;
    msg: string;
    data: T;
  }

  interface PaginationData<T> {
    list: T[];
    total: number;
  }

  interface ExternalApiData {
    id: string;
    agent_id: string;
    api_key: string;
    secret: string;
    ip_whitelist: string;
    status: string;
    typename: string;
    typeid: string;
    parent_user_id: string;
    creator_id?: string;
    create_time?: string;
    update_time?: string;
  }

  interface PermissionGroup {
    id: number;
    name: string;
    children?: PermissionGroup[];
  }

  export function getExternalApiList(params: any): Promise<ApiResponse<PaginationData<ExternalApiData>>>;
  export function getExternalApiInfo(id: number): Promise<ApiResponse<ExternalApiData>>;
  export function addExternalApi(data: ExternalApiData): Promise<ApiResponse>;
  export function updateExternalApi(data: ExternalApiData): Promise<ApiResponse>;
  export function deleteExternalApi(id: number): Promise<ApiResponse>;
  export function getPermissionGroups(): Promise<ApiResponse<PermissionGroup[]>>;
}