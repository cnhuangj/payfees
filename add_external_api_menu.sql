-- 修复外部API菜单的component路径
UPDATE speed_menu SET component = 'views/payfees/ExternalApi/index.vue' WHERE id = 239;

-- 验证更新结果
SELECT id, pid, path, component, title FROM speed_menu WHERE id = 239;