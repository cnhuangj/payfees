-- 创建外部API管理表
CREATE TABLE IF NOT EXISTS `external_api` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `agent_id` varchar(50) NOT NULL DEFAULT '' COMMENT '代理ID',
  `typename` varchar(100) NOT NULL DEFAULT '' COMMENT '类型名称',
  `typeid` int(11) NOT NULL DEFAULT '0' COMMENT '类型ID',
  `api_key` varchar(255) NOT NULL DEFAULT '' COMMENT 'API密钥',
  `secret` varchar(255) NOT NULL DEFAULT '' COMMENT '密钥',
  `ip_whitelist` text COMMENT 'IP白名单',
  `status` tinyint(1) NOT NULL DEFAULT '1' COMMENT '状态：1启用，0禁用',
  `creator_id` int(11) NOT NULL DEFAULT '0' COMMENT '创建人ID',
  `parent_user_id` int(11) NOT NULL DEFAULT '0' COMMENT '上级用户ID',
  `create_time` datetime DEFAULT NULL COMMENT '创建时间',
  `update_time` datetime DEFAULT NULL COMMENT '更新时间',
  PRIMARY KEY (`id`),
  KEY `idx_agent_id` (`agent_id`),
  KEY `idx_typeid` (`typeid`),
  KEY `idx_status` (`status`),
  KEY `idx_creator_id` (`creator_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='外部API管理表';

-- 验证表创建结果
SHOW TABLES LIKE 'external_api';
DESCRIBE external_api;