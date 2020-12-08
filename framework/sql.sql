-- 17 Nov 2020
ALTER TABLE `customers` ADD `created_by` BIGINT(20) NULL AFTER `phone_number`, ADD `updated_by` BIGINT(20) NULL AFTER `created_by`, ADD `approved_by` BIGINT(20) NULL AFTER `updated_by`;
ALTER TABLE `customers` ADD `is_approve` BOOLEAN NOT NULL DEFAULT FALSE AFTER `phone_number`;

-- 18 Nov 2020
ALTER TABLE `customers` ADD `id_image` VARCHAR(255) NULL AFTER `phone_number`, ADD `id_issued_date` DATE NULL AFTER `id_image`, ADD `id_expiry_date` DATE NULL AFTER `id_issued_date`, ADD `credit_term` DECIMAL NOT NULL DEFAULT '0' AFTER `id_expiry_date`, ADD `credit_limit` DECIMAL NOT NULL DEFAULT '0' AFTER `credit_term`, ADD `contract_number` INT NOT NULL DEFAULT '0' AFTER `credit_limit`, ADD `contract_expriy_date` DATE NULL AFTER `contract_number`, ADD `billing_address` TEXT NULL AFTER `contract_expriy_date`;

-- 19 Nov 2020
ALTER TABLE `drivers` ADD `license_type` VARCHAR(255) NULL AFTER `phone_number`;

==============================================================================
ALTER TABLE `vehicle_types` ADD `is_approve` BOOLEAN NULL DEFAULT FALSE AFTER `seats`, ADD `approved_by` BIGINT(20) NULL AFTER `is_approve`;
ALTER TABLE `vehicles` CHANGE `color` `brand` VARCHAR(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL;
ALTER TABLE `vehicles` CHANGE `color_kh` `brand_kh` VARCHAR(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL;
ALTER TABLE `vehicles` ADD `is_approve` BOOLEAN NOT NULL DEFAULT FALSE AFTER `fuel_for_mission`, ADD `approved_by` BIGINT(20) NULL AFTER `is_approve`;

-- 20 Nov 2020 
ALTER TABLE `vehicles` CHANGE `license_plate` `license_plate` VARCHAR(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL;
ALTER TABLE `provinces` ADD `is_approve` BOOLEAN NULL DEFAULT FALSE AFTER `noted`, ADD `created_by` BIGINT(20) NULL AFTER `is_approve`, ADD `updated_by` BIGINT(20) NULL AFTER `created_by`, ADD `approved_by` BIGINT(20) NULL AFTER `updated_by`;
ALTER TABLE `maintenances` ADD `is_approve` BOOLEAN NULL DEFAULT FALSE AFTER `note`;
ALTER TABLE `maintenances` ADD `updated_by` BIGINT(20) NULL AFTER `created_by`, ADD `approved_by` BIGINT(20) NULL AFTER `updated_by`;

ALTER TABLE `maintenance_vendors` CHANGE `vendor_id` `vendor_id` BIGINT(20) UNSIGNED NULL;
ALTER TABLE `maintenance_types` CHANGE `icon` `icon` VARCHAR(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL;
ALTER TABLE `inspection_questions` ADD `is_approve` BOOLEAN NULL DEFAULT FALSE AFTER `sort`, ADD `created_by` BIGINT(20) NULL AFTER `is_approve`, ADD `updated_by` BIGINT(20) NULL AFTER `created_by`, ADD `approved_by` BIGINT(20) NULL AFTER `updated_by`;
ALTER TABLE `inspection_question_groups` ADD `is_approve` BOOLEAN NULL DEFAULT FALSE AFTER `sort`, ADD `created_by` BIGINT(20) NULL AFTER `is_approve`, ADD `updated_by` BIGINT(20) NULL AFTER `created_by`, ADD `approved_by` BIGINT(20) NULL AFTER `updated_by`;
ALTER TABLE `daily_inspection_questions` ADD `is_approve` BOOLEAN NULL DEFAULT FALSE AFTER `sort`, ADD `created_by` BIGINT(20) NULL AFTER `is_approve`, ADD `updated_by` BIGINT(20) NULL AFTER `created_by`, ADD `approved_by` BIGINT(20) NULL AFTER `updated_by`;

-- 24 Nov 2020
ALTER TABLE `daily_inspection_questions` ADD `group_id` BIGINT(20) NULL AFTER `name`;

-- 01 Dec 2020
ALTER TABLE `provinces` CHANGE `name_kh` `name_kh` VARCHAR(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL;
ALTER TABLE `provinces` CHANGE `code` `code` VARCHAR(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL;

UPDATE `customer_locations` SET `district`=NULL,`commune`=NULL,`village`=NULL WHERE id IS NOT NULL;
ALTER TABLE `customer_locations` CHANGE `district` `district_id` BIGINT(20) NULL DEFAULT NULL;
ALTER TABLE `customer_locations` CHANGE `commune` `commune_id` BIGINT(20) NULL DEFAULT NULL;
ALTER TABLE `customer_locations` CHANGE `village` `village_id` BIGINT(20) NULL DEFAULT NULL;

-- 04 Dec 2020
ALTER TABLE `deliveries` ADD `driver_id` BIGINT NULL DEFAULT NULL AFTER `vehicle_id`;