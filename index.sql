
-- Cutmelink Database Schema
-- Versión: 1.0
-- Autor: Sistema Cutmelink

CREATE TABLE IF NOT EXISTS `urls` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `hash` VARCHAR(12) NOT NULL UNIQUE,
  `original_url` TEXT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `hash_UNIQUE` (`hash`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
