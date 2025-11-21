

CREATE TABLE IF NOT EXISTS `qr_codes` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `code` VARCHAR(64) NOT NULL,
    `label` VARCHAR(120) DEFAULT NULL,
    `status` ENUM('unused', 'registered', 'archived') NOT NULL DEFAULT 'unused',
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_code` (`code`)
);

CREATE TABLE IF NOT EXISTS `attendees` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `qr_code_id` INT UNSIGNED NOT NULL,
    `full_name` VARCHAR(180) NOT NULL,
    `student_number` VARCHAR(32) DEFAULT NULL,
    `course` VARCHAR(90) DEFAULT NULL,
    `year_level` VARCHAR(32) DEFAULT NULL,
    `email` VARCHAR(120) DEFAULT NULL,
    `contact_number` VARCHAR(32) DEFAULT NULL,
    `remarks` TEXT DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `attendees_qr_code_id_foreign` (`qr_code_id`),
    CONSTRAINT `attendees_qr_code_id_foreign` FOREIGN KEY (`qr_code_id`) REFERENCES `qr_codes` (`id`) ON DELETE CASCADE
);


