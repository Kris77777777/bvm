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

-- ================== 24-03-2021 ====================
ALTER TABLE `customers` ADD `customer_type` VARCHAR(255) NOT NULL AFTER `id`;
ALTER TABLE `customers` ADD `customer_no` VARCHAR(255) NULL DEFAULT NULL AFTER `customer_type`;

ALTER TABLE `customers`  
    ADD `district_id` INT NULL DEFAULT NULL  AFTER `billing_address`,  
    ADD `commune_id` INT NULL DEFAULT NULL  AFTER `district_id`,  
    ADD `village_id` INT NULL DEFAULT NULL  AFTER `commune_id`,  
    ADD `customer_category_id` INT NULL DEFAULT NULL  AFTER `village_id`,  
    ADD `id_number` VARCHAR(255) NULL DEFAULT NULL  AFTER `customer_category_id`,  
    ADD `id_type` CHAR(20) NULL DEFAULT NULL  AFTER `id_number`,  
    ADD `gender` CHAR(20) NULL DEFAULT NULL  AFTER `id_type`,  
    ADD `st_house_number` VARCHAR(255) NULL DEFAULT NULL  AFTER `gender`,  
    ADD `represent_legal_id_date` DATE NULL DEFAULT NULL  AFTER `st_house_number`,  
    ADD `represent_legal_id_number` VARCHAR(255) NULL DEFAULT NULL  AFTER `represent_legal_id_date`,  
    ADD `represent_legal_id_type` CHAR(20) NULL DEFAULT NULL  AFTER `represent_legal_id_number`,  
    ADD `representative_full_name` VARCHAR(255) NULL DEFAULT NULL  AFTER `represent_legal_id_type`,  
    ADD `patent_number` VARCHAR(255) NULL DEFAULT NULL  AFTER `representative_full_name`,  
    ADD `registration_number` VARCHAR(255) NULL DEFAULT NULL  AFTER `patent_number`,  
    ADD `wholesaler_id` BIGINT(255) NULL DEFAULT NULL  AFTER `registration_number`,  
    ADD `wholesaler_name` VARCHAR(255) NULL DEFAULT NULL  AFTER `wholesaler_id`,  
    ADD `customer_location_code` VARCHAR(255) NULL DEFAULT NULL  AFTER `wholesaler_name`,  
    ADD `customer_reference` VARCHAR(255) NULL DEFAULT NULL  AFTER `customer_location_code`;

ALTER TABLE `customers` ADD `province_id` INT NULL AFTER `billing_address`;
ALTER TABLE `customers` CHANGE `contract_number` `contract_number` VARCHAR(255) NULL DEFAULT NULL;
ALTER TABLE `customers` CHANGE `credit_term` `credit_term` INT NOT NULL DEFAULT '0';
ALTER TABLE `customers` ADD `represent_legal_id_expiry_date` DATE NULL AFTER `represent_legal_id_date`;
ALTER TABLE `customers` ADD `image` VARCHAR(255) NULL DEFAULT NULL AFTER `customer_reference`;

/**==================== 09-04-2021 ================*/
ALTER TABLE `compartments` ADD `description` TEXT NULL DEFAULT NULL AFTER `is_booked`;

ALTER TABLE `drivers` CHANGE `name` `first_name` VARCHAR(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL, 
    CHANGE `email` `last_name` VARCHAR(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL;

ALTER TABLE `drivers` ADD `vehicle_id` BIGINT NULL DEFAULT NULL AFTER `phone_number`, 
    ADD `license_number` VARCHAR(255) NULL DEFAULT NULL AFTER `vehicle_id`, 
    ADD `license_type` CHAR(10) NULL DEFAULT NULL AFTER `license_number`, 
    ADD `license_issue_date` DATE NULL DEFAULT NULL AFTER `license_type`, 
    ADD `license_expiry_date` DATE NULL DEFAULT NULL AFTER `license_issue_date`, 
    ADD `gender` CHAR(10) NULL DEFAULT NULL AFTER `license_expiry_date`, 
    ADD `status` BOOLEAN NOT NULL DEFAULT TRUE AFTER `gender`;

    ALTER TABLE `drivers` ADD `image` VARCHAR(255) NULL DEFAULT NULL AFTER `status`, ADD `reference` VARCHAR(255) NULL DEFAULT NULL AFTER `image`;
    ALTER TABLE `drivers` ADD `is_active` BOOLEAN NOT NULL DEFAULT TRUE AFTER `reference`;

/**==================== 13-04-2021 ================*/
ALTER TABLE `vehicle_inspections`
  DROP `registration_number`,
  DROP `meter_reading_outgoing`,
  DROP `meter_reading_incoming`;

ALTER TABLE `vehicle_inspections` 
    ADD `inspection_date` DATE NULL DEFAULT NULL AFTER `status`, 
    ADD `mileage` VARCHAR(255) NULL DEFAULT NULL AFTER `inspection_date`;
ALTER TABLE `vehicle_inspections` ADD `type` VARCHAR(255) NULL DEFAULT NULL AFTER `vehicle_id`;

/**==================== 17-05-2021 ================*/
ALTER TABLE `products` ADD `booked_qty` BIGINT NOT NULL DEFAULT '0' AFTER `reserved_qty`, 
    ADD `available_qty` BIGINT NOT NULL DEFAULT '0' AFTER `booked_qty`;

/**==================== 22-05-2021 ================*/
ALTER TABLE `deliveries` ADD `seal_number` VARCHAR(255) NULL DEFAULT NULL AFTER `trip_order`, 
ADD `delivery_note` VARCHAR(255) NULL DEFAULT NULL AFTER `seal_number`, 
ADD `custom_delivery_note` VARCHAR(255) NULL DEFAULT NULL AFTER `delivery_note`;

/**==================== 25-05-2021 ================*/
ALTER TABLE `orders` CHANGE `discharge_date` `drop_off_date` DATETIME NULL DEFAULT NULL;

/**==================== 26-05-2021 ================*/
ALTER TABLE `vehicles` ADD `travel_status` CHAR(15) NULL DEFAULT NULL AFTER `is_approve`;

/**==================== 30-05-2021 ================*/

ALTER TABLE `vehicles` ADD `semitrailer_calibration_expiry_date` DATE NULL DEFAULT NULL AFTER `semitrailer_calibration_date`;

/**==================== 01-06-2021 ================*/

ALTER TABLE `product_inventory_trackings` ADD `stock_adjustment_type_id` INT NULL DEFAULT NULL AFTER `product_id`;

/**==================== 03-06-2021 ================*/

ALTER TABLE `compartments` ADD `status` CHAR(15) NOT NULL DEFAULT 'pending' AFTER `updated_at`, 
    ADD `created_by` INT NULL DEFAULT NULL AFTER `status`, 
    ADD `updated_by` INT NULL DEFAULT NULL AFTER `created_by`, 
    ADD `approved_at` DATETIME NULL DEFAULT NULL AFTER `updated_by`, 
    ADD `approved_by` INT NULL DEFAULT NULL AFTER `approved_at`;

/**==================== 03-06-2021 ================*/

ALTER TABLE `deliveries` 
    ADD `additional_fuel_for_mission` INT NOT NULL DEFAULT '0' AFTER `custom_delivery_note`, 
    ADD `additional_mission_allowance` DECIMAL(10,2) NOT NULL DEFAULT '0' AFTER `additional_fuel_for_mission`, 
    ADD `created_by` INT NULL DEFAULT NULL AFTER `additional_mission_allowance`, 
    ADD `updated_by` INT NULL DEFAULT NULL AFTER `created_by`, 
    ADD `approved_by` INT NULL DEFAULT NULL AFTER `updated_by`;

/**==================== 09-06-2021 ================*/
ALTER TABLE `vehicles` ADD `created_by` BIGINT NULL DEFAULT NULL AFTER `travel_status`, 
    ADD `updated_by` BIGINT NULL DEFAULT NULL AFTER `created_by`;

/**==================== 09-06-2021 ================*/

ALTER TABLE `stations` ADD `latitude` VARCHAR(255) NULL DEFAULT NULL AFTER `status`, 
    ADD `longitude` VARCHAR(255) NULL DEFAULT NULL AFTER `latitude`;
ALTER TABLE `drivers` ADD `latitude` VARCHAR(255) NULL DEFAULT NULL AFTER `is_approved`, 
    ADD `longitude` VARCHAR(255) NULL DEFAULT NULL AFTER `latitude`;
ALTER TABLE `stations` CHANGE `route_id` `route_id` INT(11) NULL DEFAULT NULL;

/**==================== 15-06-2021 ================*/
ALTER TABLE `vehicles` CHANGE `fuel_consumption_rate` `fuel_consumption_rate` DECIMAL(10,2) NULL DEFAULT '0';

/**==================== 16-06-2021 ================*/
ALTER TABLE `orders` ADD `arrive_thirty_km_date` DATETIME NULL DEFAULT NULL AFTER `start_date`;

/**==================== 30-06-2021 ================*/
ALTER TABLE `users` ADD `status` CHAR(15) NOT NULL DEFAULT 'pending' AFTER `remember_token`, 
    ADD `created_by` INT NULL DEFAULT NULL AFTER `status`, 
    ADD `updated_by` INT NULL DEFAULT NULL AFTER `created_by`, 
    ADD `approved_by` INT NULL DEFAULT NULL AFTER `updated_by`;

ALTER TABLE `products` 
    ADD `created_by` INT NULL DEFAULT NULL AFTER `image`, 
    ADD `updated_by` INT NULL DEFAULT NULL AFTER `created_by`, 
    ADD `approved_by` INT NULL DEFAULT NULL AFTER `updated_by`;

/**==================== 01-07-2021 ================*/
ALTER TABLE `station_type` 
    ADD `status` CHAR(15) NOT NULL DEFAULT 'pending' AFTER `noted`, 
    ADD `created_by` INT NULL DEFAULT NULL AFTER `status`, 
    ADD `updated_by` INT NULL DEFAULT NULL AFTER `created_by`, 
    ADD `approved_by` INT NULL DEFAULT NULL AFTER `updated_by`;

ALTER TABLE `directions` 
    ADD `status` CHAR(15) NOT NULL DEFAULT 'pending' AFTER `description`, 
    ADD `created_by` INT NULL DEFAULT NULL AFTER `status`, 
    ADD `updated_by` INT NULL DEFAULT NULL AFTER `created_by`, 
    ADD `approved_by` INT NULL DEFAULT NULL AFTER `updated_by`;

/**==================== 14-07-2021 ================*/
ALTER TABLE `settings` CHANGE `value` `value` LONGTEXT CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL;

/**==================== 06-08-2021 ================*/
ALTER TABLE `users` ADD `image` VARCHAR(255) NULL DEFAULT NULL AFTER `status`;
ALTER TABLE `users` CHANGE `group_id` `manager_id` INT(11) NULL DEFAULT NULL;

/**==================== 10-08-2021 ================*/
ALTER TABLE `bookings` ADD `cancelled_date` DATETIME NULL DEFAULT NULL AFTER `updated_at`;

/**==================== 13-08-2021 ================*/
ALTER TABLE `deliveries` ADD `max_delivery_distance` DECIMAL(10,2) NOT NULL DEFAULT '0' AFTER `custom_delivery_note`;

/**==================== 21-10-2021 ================*/
ALTER TABLE `deliveries` CHANGE `direction_id` `direction_id` BIGINT(20) UNSIGNED NULL DEFAULT NULL;