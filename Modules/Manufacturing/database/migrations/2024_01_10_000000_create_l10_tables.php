<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<SQL
CREATE TABLE work_centers (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    business_id BIGINT UNSIGNED NOT NULL,
    branch_id BIGINT UNSIGNED NOT NULL,
    code VARCHAR(30) NOT NULL,
    name VARCHAR(100) NOT NULL,
    center_type ENUM('Machine','Labour','Mixed') DEFAULT 'Machine',
    capacity_per_hr DECIMAL(10,4),
    cost_per_hr DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    FOREIGN KEY (business_id) REFERENCES businesses(id) ON DELETE CASCADE,
    FOREIGN KEY (branch_id) REFERENCES branches(id) ON DELETE CASCADE
);

CREATE TABLE routings (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    business_id BIGINT UNSIGNED NOT NULL,
    product_id BIGINT UNSIGNED NOT NULL,
    name VARCHAR(200) NOT NULL,
    FOREIGN KEY (business_id) REFERENCES businesses(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

CREATE TABLE routing_operations (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    routing_id BIGINT UNSIGNED NOT NULL,
    operation_no INT NOT NULL,
    name VARCHAR(150) NOT NULL,
    work_center_id BIGINT UNSIGNED NOT NULL,
    setup_minutes DECIMAL(8,2) NOT NULL DEFAULT 0.00,
    run_minutes DECIMAL(8,2) NOT NULL DEFAULT 0.00,
    FOREIGN KEY (routing_id) REFERENCES routings(id) ON DELETE CASCADE,
    FOREIGN KEY (work_center_id) REFERENCES work_centers(id) ON DELETE CASCADE
);

CREATE TABLE bom_templates (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    business_id BIGINT UNSIGNED NOT NULL,
    product_id BIGINT UNSIGNED NOT NULL,
    routing_id BIGINT UNSIGNED NULL,
    output_quantity DECIMAL(15,3) NOT NULL,
    FOREIGN KEY (business_id) REFERENCES businesses(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (routing_id) REFERENCES routings(id) ON DELETE SET NULL
);

CREATE TABLE bom_components (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    bom_id BIGINT UNSIGNED NOT NULL,
    component_type ENUM('Material','Labour','Overhead','Scrap') DEFAULT 'Material',
    raw_material_id BIGINT UNSIGNED NULL,
    quantity DECIMAL(15,3) NOT NULL,
    wastage_pct DECIMAL(5,2) DEFAULT 0.00,
    operation_no INT NULL,
    FOREIGN KEY (bom_id) REFERENCES bom_templates(id) ON DELETE CASCADE,
    FOREIGN KEY (raw_material_id) REFERENCES products(id) ON DELETE CASCADE
);

CREATE TABLE production_orders (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    business_id BIGINT UNSIGNED NOT NULL,
    branch_id BIGINT UNSIGNED NOT NULL,
    bom_id BIGINT UNSIGNED NOT NULL,
    planned_qty DECIMAL(15,3) NOT NULL,
    produced_qty DECIMAL(15,3) DEFAULT 0.00,
    status ENUM('Planned','In-Progress','Completed') DEFAULT 'Planned',
    total_raw_cost DECIMAL(15,2) DEFAULT 0.00,
    total_labour_cost DECIMAL(15,2) DEFAULT 0.00,
    total_overhead DECIMAL(15,2) DEFAULT 0.00,
    FOREIGN KEY (business_id) REFERENCES businesses(id) ON DELETE CASCADE,
    FOREIGN KEY (branch_id) REFERENCES branches(id) ON DELETE CASCADE,
    FOREIGN KEY (bom_id) REFERENCES bom_templates(id) ON DELETE CASCADE
);

CREATE TABLE production_consumptions (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    production_order_id BIGINT UNSIGNED NOT NULL,
    product_id BIGINT UNSIGNED NOT NULL,
    planned_qty DECIMAL(15,3) NOT NULL,
    actual_qty DECIMAL(15,3) NOT NULL DEFAULT 0.00,
    FOREIGN KEY (production_order_id) REFERENCES production_orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

CREATE TABLE quality_checks (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    business_id BIGINT UNSIGNED NOT NULL,
    reference_type VARCHAR(50) NOT NULL,
    reference_id BIGINT UNSIGNED NOT NULL,
    product_id BIGINT UNSIGNED NOT NULL,
    qty_checked DECIMAL(15,3) NOT NULL,
    result ENUM('Pass','Fail','Conditional') NOT NULL,
    FOREIGN KEY (business_id) REFERENCES businesses(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

CREATE TABLE quality_check_parameters (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    check_id BIGINT UNSIGNED NOT NULL,
    parameter_name VARCHAR(100) NOT NULL,
    expected_value VARCHAR(100) NULL,
    actual_value VARCHAR(100) NULL,
    is_passed BOOLEAN DEFAULT 1,
    FOREIGN KEY (check_id) REFERENCES quality_checks(id) ON DELETE CASCADE
);

CREATE TABLE machines (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    business_id BIGINT UNSIGNED NOT NULL,
    work_center_id BIGINT UNSIGNED NULL,
    code VARCHAR(30) NOT NULL,
    name VARCHAR(150) NOT NULL,
    last_service_date DATE NULL,
    next_service_date DATE NULL,
    FOREIGN KEY (business_id) REFERENCES businesses(id) ON DELETE CASCADE,
    FOREIGN KEY (work_center_id) REFERENCES work_centers(id) ON DELETE SET NULL
);

CREATE TABLE machine_logs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    machine_id BIGINT UNSIGNED NOT NULL,
    log_type ENUM('Start','Stop','Breakdown','Maintenance') NOT NULL,
    production_order_id BIGINT UNSIGNED NULL,
    hours_run DECIMAL(8,2) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (machine_id) REFERENCES machines(id) ON DELETE CASCADE,
    FOREIGN KEY (production_order_id) REFERENCES production_orders(id) ON DELETE SET NULL
);
SQL
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('machine_logs');
        Schema::dropIfExists('machines');
        Schema::dropIfExists('quality_check_parameters');
        Schema::dropIfExists('quality_checks');
        Schema::dropIfExists('production_consumptions');
        Schema::dropIfExists('production_orders');
        Schema::dropIfExists('bom_components');
        Schema::dropIfExists('bom_templates');
        Schema::dropIfExists('routing_operations');
        Schema::dropIfExists('routings');
        Schema::dropIfExists('work_centers');
    }
};
