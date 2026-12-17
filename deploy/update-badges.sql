-- Run once in phpMyAdmin on your InfinityFree database (adds the Badges feature).
CREATE TABLE IF NOT EXISTS `badges` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `image_path` varchar(255) NOT NULL,
  `url` varchar(2048) NOT NULL,
  `sort_order` int(10) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO migrations (migration, batch) SELECT '2026_12_17_003159_create_badges_table', COALESCE(MAX(batch),0)+1 FROM migrations WHERE NOT EXISTS (SELECT 1 FROM migrations WHERE migration = '2026_12_17_003159_create_badges_table');
