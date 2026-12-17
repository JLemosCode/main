-- ============================================================
-- FIX 2026-12-17: ficha de projetos (Projetos estilo loja de apps)
-- Banco: MySQL 5.7+/8 ou MariaDB 10.2+. Pode rodar mais de uma vez.
-- Equivale a: php artisan migrate  (migration 2026_12_17_000300_add_showcase_to_projects)
-- Use este arquivo SOMENTE se não puder rodar o artisan no servidor.
-- FAÇA BACKUP ANTES.
-- ============================================================

SET @s = (SELECT IF(COUNT(*)=0, 'ALTER TABLE `projects` ADD COLUMN `slug` VARCHAR(255) NULL', 'SELECT 1') FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='projects' AND COLUMN_NAME='slug');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

SET @s = (SELECT IF(COUNT(*)=0, 'ALTER TABLE `projects` ADD COLUMN `tagline` VARCHAR(255) NULL', 'SELECT 1') FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='projects' AND COLUMN_NAME='tagline');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

SET @s = (SELECT IF(COUNT(*)=0, 'ALTER TABLE `projects` ADD COLUMN `category` VARCHAR(255) NULL', 'SELECT 1') FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='projects' AND COLUMN_NAME='category');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

SET @s = (SELECT IF(COUNT(*)=0, 'ALTER TABLE `projects` ADD COLUMN `year` VARCHAR(4) NULL', 'SELECT 1') FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='projects' AND COLUMN_NAME='year');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

SET @s = (SELECT IF(COUNT(*)=0, 'ALTER TABLE `projects` ADD COLUMN `client` VARCHAR(255) NULL', 'SELECT 1') FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='projects' AND COLUMN_NAME='client');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

SET @s = (SELECT IF(COUNT(*)=0, 'ALTER TABLE `projects` ADD COLUMN `role` VARCHAR(255) NULL', 'SELECT 1') FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='projects' AND COLUMN_NAME='role');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

SET @s = (SELECT IF(COUNT(*)=0, 'ALTER TABLE `projects` ADD COLUMN `body` TEXT NULL', 'SELECT 1') FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='projects' AND COLUMN_NAME='body');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

SET @s = (SELECT IF(COUNT(*)=0, 'ALTER TABLE `projects` ADD COLUMN `features` JSON NULL', 'SELECT 1') FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='projects' AND COLUMN_NAME='features');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

SET @s = (SELECT IF(COUNT(*)=0, 'ALTER TABLE `projects` ADD COLUMN `stack` JSON NULL', 'SELECT 1') FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='projects' AND COLUMN_NAME='stack');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

SET @s = (SELECT IF(COUNT(*)=0, 'ALTER TABLE `projects` ADD COLUMN `gallery` JSON NULL', 'SELECT 1') FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='projects' AND COLUMN_NAME='gallery');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

SET @s = (SELECT IF(COUNT(*)=0, 'ALTER TABLE `projects` ADD COLUMN `accent` VARCHAR(7) NULL', 'SELECT 1') FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='projects' AND COLUMN_NAME='accent');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

-- endereço (slug) dos projetos que já existem: projeto-<id>
-- (depois pode ser trocado no banco; o painel não altera um slug já existente)
UPDATE `projects` SET `slug` = CONCAT('projeto-', `id`) WHERE `slug` IS NULL OR `slug` = '';

-- índice único do slug
SET @s = (SELECT IF(COUNT(*)=0, 'ALTER TABLE `projects` ADD UNIQUE `projects_slug_unique` (`slug`)', 'SELECT 1') FROM information_schema.STATISTICS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='projects' AND INDEX_NAME='projects_slug_unique');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

-- registra a migration, para o `php artisan migrate` futuro não tentar repetir
INSERT INTO `migrations` (`migration`, `batch`)
SELECT '2026_12_17_000300_add_showcase_to_projects', COALESCE(MAX(`batch`),0)+1 FROM `migrations`
WHERE NOT EXISTS (SELECT 1 FROM (SELECT 1 FROM `migrations` WHERE `migration`='2026_12_17_000300_add_showcase_to_projects') x);
