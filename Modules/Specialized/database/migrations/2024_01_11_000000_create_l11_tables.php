<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<SQL
-- Pharma & Medical Store
CREATE TABLE drug_schedules (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    business_id BIGINT UNSIGNED NOT NULL,
    schedule_code VARCHAR(10) NOT NULL,
    name VARCHAR(80) NOT NULL,
    requires_prescription BOOLEAN DEFAULT 0,
    FOREIGN KEY (business_id) REFERENCES businesses(id) ON DELETE CASCADE
);

CREATE TABLE medicine_item_details (
    product_id BIGINT UNSIGNED PRIMARY KEY,
    business_id BIGINT UNSIGNED NOT NULL,
    generic_name VARCHAR(200) NOT NULL,
    drug_schedule_id BIGINT UNSIGNED NULL,
    dosage_form VARCHAR(60) NULL,
    requires_cold_chain BOOLEAN DEFAULT 0,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (business_id) REFERENCES businesses(id) ON DELETE CASCADE,
    FOREIGN KEY (drug_schedule_id) REFERENCES drug_schedules(id) ON DELETE SET NULL
);

CREATE TABLE prescriptions (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    business_id BIGINT UNSIGNED NOT NULL,
    customer_id BIGINT UNSIGNED NOT NULL,
    doctor_name VARCHAR(150) NULL,
    status ENUM('Active','Dispensed','Expired') DEFAULT 'Active',
    image TEXT NULL, -- Encrypted scan
    FOREIGN KEY (business_id) REFERENCES businesses(id) ON DELETE CASCADE,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE
);

CREATE TABLE prescription_lines (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    prescription_id BIGINT UNSIGNED NOT NULL,
    product_id BIGINT UNSIGNED NOT NULL,
    qty_prescribed DECIMAL(10,3) NOT NULL,
    qty_dispensed DECIMAL(10,3) DEFAULT 0.00,
    FOREIGN KEY (prescription_id) REFERENCES prescriptions(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

CREATE TABLE pharmacist_logs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    business_id BIGINT UNSIGNED NOT NULL,
    prescription_line_id BIGINT UNSIGNED NOT NULL,
    product_id BIGINT UNSIGNED NOT NULL,
    qty_dispensed DECIMAL(10,3) NOT NULL,
    dispensed_by BIGINT UNSIGNED NOT NULL, -- references users
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (business_id) REFERENCES businesses(id) ON DELETE CASCADE,
    FOREIGN KEY (prescription_line_id) REFERENCES prescription_lines(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (dispensed_by) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE cold_chain_log (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    business_id BIGINT UNSIGNED NOT NULL,
    product_id BIGINT UNSIGNED NOT NULL,
    temperature DECIMAL(6,2) NOT NULL,
    recorded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_alert BOOLEAN DEFAULT 0,
    FOREIGN KEY (business_id) REFERENCES businesses(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Agriculture & Seed Store
CREATE TABLE crop_seasons (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    business_id BIGINT UNSIGNED NOT NULL,
    name VARCHAR(100) NOT NULL,
    is_current BOOLEAN DEFAULT 0,
    FOREIGN KEY (business_id) REFERENCES businesses(id) ON DELETE CASCADE
);

CREATE TABLE seed_varieties (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    product_id BIGINT UNSIGNED NOT NULL,
    variety_name VARCHAR(100) NOT NULL,
    crop_type VARCHAR(100) NOT NULL,
    germination_rate DECIMAL(5,2) NULL,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

CREATE TABLE seed_stock_certifications (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    business_id BIGINT UNSIGNED NOT NULL,
    product_id BIGINT UNSIGNED NOT NULL,
    variety_id BIGINT UNSIGNED NOT NULL,
    lot_no VARCHAR(60) NOT NULL,
    cert_no VARCHAR(80) NULL,
    valid_until DATE NULL,
    FOREIGN KEY (business_id) REFERENCES businesses(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (variety_id) REFERENCES seed_varieties(id) ON DELETE CASCADE
);

CREATE TABLE seed_sales_details (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    sale_item_id BIGINT UNSIGNED NOT NULL,
    cert_id BIGINT UNSIGNED NOT NULL,
    lot_no VARCHAR(60) NULL,
    FOREIGN KEY (sale_item_id) REFERENCES sale_items(id) ON DELETE CASCADE,
    FOREIGN KEY (cert_id) REFERENCES seed_stock_certifications(id) ON DELETE CASCADE
);

-- Existing Misc Ad-Hoc Modules
CREATE TABLE serial_numbers (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    business_id BIGINT UNSIGNED NOT NULL,
    product_id BIGINT UNSIGNED NOT NULL,
    serial_no VARCHAR(100) NOT NULL,
    status ENUM('Available','Sold','RMA') DEFAULT 'Available',
    warranty_expiry DATE NULL,
    FOREIGN KEY (business_id) REFERENCES businesses(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

CREATE TABLE service_jobs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    business_id BIGINT UNSIGNED NOT NULL,
    customer_id BIGINT UNSIGNED NOT NULL,
    device_type VARCHAR(100) NOT NULL,
    status ENUM('Pending','Diagnosing','Repaired','Delivered') DEFAULT 'Pending',
    technician_id BIGINT UNSIGNED NULL,
    FOREIGN KEY (business_id) REFERENCES businesses(id) ON DELETE CASCADE,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE,
    FOREIGN KEY (technician_id) REFERENCES employees(id) ON DELETE SET NULL
);

CREATE TABLE jewelry_items (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    product_id BIGINT UNSIGNED NOT NULL,
    gross_weight DECIMAL(10,3) NOT NULL,
    karat INT NOT NULL DEFAULT 24,
    making_charges DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

CREATE TABLE gold_rates (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    business_id BIGINT UNSIGNED NOT NULL,
    date DATE NOT NULL,
    rate_per_gram_24k DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (business_id) REFERENCES businesses(id) ON DELETE CASCADE
);

CREATE TABLE tailoring_orders (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    business_id BIGINT UNSIGNED NOT NULL,
    customer_id BIGINT UNSIGNED NOT NULL,
    measurements JSON NULL,
    status ENUM('Draft','In-Stitching','Ready','Delivered') DEFAULT 'Draft',
    delivery_date DATE NOT NULL,
    FOREIGN KEY (business_id) REFERENCES businesses(id) ON DELETE CASCADE,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE
);

CREATE TABLE notifications (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    business_id BIGINT UNSIGNED NOT NULL,
    type VARCHAR(100) NOT NULL,
    recipient_type VARCHAR(50) NOT NULL,
    status ENUM('Pending','Sent','Failed') DEFAULT 'Pending',
    FOREIGN KEY (business_id) REFERENCES businesses(id) ON DELETE CASCADE
);

CREATE TABLE report_configs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    business_id BIGINT UNSIGNED NOT NULL,
    report_type VARCHAR(100) NOT NULL,
    filters JSON NULL,
    schedule VARCHAR(50) NULL,
    FOREIGN KEY (business_id) REFERENCES businesses(id) ON DELETE CASCADE
);
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('report_configs');
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('tailoring_orders');
        Schema::dropIfExists('gold_rates');
        Schema::dropIfExists('jewelry_items');
        Schema::dropIfExists('service_jobs');
        Schema::dropIfExists('serial_numbers');
        Schema::dropIfExists('seed_sales_details');
        Schema::dropIfExists('seed_stock_certifications');
        Schema::dropIfExists('seed_varieties');
        Schema::dropIfExists('crop_seasons');
        Schema::dropIfExists('cold_chain_log');
        Schema::dropIfExists('pharmacist_logs');
        Schema::dropIfExists('prescription_lines');
        Schema::dropIfExists('prescriptions');
        Schema::dropIfExists('medicine_item_details');
        Schema::dropIfExists('drug_schedules');
    }
};
