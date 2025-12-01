-- 创建外部API分类表
CREATE TABLE IF NOT EXISTS `external_api_type` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT COMMENT '分类ID',
  `typename` varchar(50) NOT NULL DEFAULT '' COMMENT '分类名称',
  `description` varchar(255) DEFAULT '' COMMENT '分类描述',
  `sort` int(11) unsigned NOT NULL DEFAULT '0' COMMENT '排序',
  `status` tinyint(1) unsigned NOT NULL DEFAULT '1' COMMENT '状态：0-禁用，1-启用',
  `create_time` int(11) unsigned NOT NULL DEFAULT '0' COMMENT '创建时间',
  `update_time` int(11) unsigned NOT NULL DEFAULT '0' COMMENT '更新时间',
  PRIMARY KEY (`id`),
  KEY `idx_status` (`status`),
  KEY `idx_sort` (`sort`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='外部API分类表';

-- 添加默认分类数据
INSERT INTO `external_api_type` (`typename`, `description`, `sort`, `status`, `create_time`, `update_time`) VALUES
('支付接口', '支付相关API接口', 1, 1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
('查询接口', '数据查询API接口', 2, 1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
('通知接口', '消息通知API接口', 3, 1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
('其他接口', '其他类型的API接口', 99, 1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP());

-- 验证表创建成功
SHOW TABLES LIKE '%external%';
DESCRIBE external_api_type;