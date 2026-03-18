-- ============================================================
-- Layer 3C: Domain Extensions — Manufacturing & Mills,
--           Medical Store, Seed Store
-- ============================================================

-- ─────────────────────────────────────────────
-- 3C.1  BILL OF MATERIALS (BOM)
-- ─────────────────────────────────────────────
CREATE TABLE bill_of_materials (
    id              UUID         PRIMARY KEY DEFAULT gen_random_uuid(),
    tenant_id       UUID         NOT NULL REFERENCES tenants(id),
    item_id         UUID         NOT NULL REFERENCES items(id),  -- finished/semi-finished item
    version         SMALLINT     NOT NULL DEFAULT 1,
    name            VARCHAR(200) NOT NULL,
    bom_type        VARCHAR(30)  NOT NULL DEFAULT 'MANUFACTURE',
                    -- MANUFACTURE, ASSEMBLY, PHANTOM, BYPRODUCT
    yield_qty       NUMERIC(14,4) NOT NULL DEFAULT 1,
    yield_uom_id    SMALLINT     NOT NULL REFERENCES units_of_measure(id),
    routing_id      UUID,                   -- FK to routings (below)
    is_default      BOOLEAN      NOT NULL DEFAULT FALSE,
    is_active       BOOLEAN      NOT NULL DEFAULT TRUE,
    created_at      TIMESTAMPTZ  NOT NULL DEFAULT NOW(),
    UNIQUE (item_id, version)
);

CREATE TABLE bom_components (
    id              BIGSERIAL    PRIMARY KEY,
    bom_id          UUID         NOT NULL REFERENCES bill_of_materials(id) ON DELETE CASCADE,
    component_item_id UUID       NOT NULL REFERENCES items(id),
    component_type  VARCHAR(20)  NOT NULL DEFAULT 'MATERIAL',
                    -- MATERIAL, LABOUR, OVERHEAD, BYPRODUCT, SCRAP
    qty             NUMERIC(14,4) NOT NULL,
    uom_id          SMALLINT     NOT NULL REFERENCES units_of_measure(id),
    waste_pct       NUMERIC(8,4) NOT NULL DEFAULT 0,
    cost            NUMERIC(14,4),
    is_optional     BOOLEAN      NOT NULL DEFAULT FALSE,
    operation_no    SMALLINT,
    sort_order      SMALLINT     NOT NULL DEFAULT 0,
    notes           VARCHAR(300)
);

-- ─────────────────────────────────────────────
-- 3C.2  WORK CENTERS & ROUTINGS
-- ─────────────────────────────────────────────
CREATE TABLE work_centers (
    id              UUID         PRIMARY KEY DEFAULT gen_random_uuid(),
    tenant_id       UUID         NOT NULL REFERENCES tenants(id),
    branch_id       UUID         NOT NULL REFERENCES branches(id),
    code            VARCHAR(30)  NOT NULL,
    name            VARCHAR(100) NOT NULL,
    center_type     VARCHAR(30)  NOT NULL DEFAULT 'MACHINE', -- MACHINE, LABOUR, MIXED
    capacity_per_hr NUMERIC(10,4),
    cost_per_hr     NUMERIC(10,2) NOT NULL DEFAULT 0,
    efficiency_pct  NUMERIC(6,2) NOT NULL DEFAULT 100,
    is_active       BOOLEAN      NOT NULL DEFAULT TRUE,
    UNIQUE (tenant_id, code)
);

CREATE TABLE routings (
    id              UUID         PRIMARY KEY DEFAULT gen_random_uuid(),
    tenant_id       UUID         NOT NULL REFERENCES tenants(id),
    item_id         UUID         NOT NULL REFERENCES items(id),
    name            VARCHAR(200) NOT NULL,
    is_active       BOOLEAN      NOT NULL DEFAULT TRUE,
    created_at      TIMESTAMPTZ  NOT NULL DEFAULT NOW()
);

CREATE TABLE routing_operations (
    id              BIGSERIAL    PRIMARY KEY,
    routing_id      UUID         NOT NULL REFERENCES routings(id) ON DELETE CASCADE,
    operation_no    SMALLINT     NOT NULL,
    name            VARCHAR(150) NOT NULL,
    work_center_id  UUID         NOT NULL REFERENCES work_centers(id),
    setup_minutes   NUMERIC(8,2) NOT NULL DEFAULT 0,
    run_minutes     NUMERIC(8,2) NOT NULL DEFAULT 0,
    cleanup_minutes NUMERIC(8,2) NOT NULL DEFAULT 0,
    notes           TEXT,
    UNIQUE (routing_id, operation_no)
);

-- ─────────────────────────────────────────────
-- 3C.3  PRODUCTION ORDERS
-- ─────────────────────────────────────────────
CREATE TABLE production_orders (
    id              UUID         PRIMARY KEY DEFAULT gen_random_uuid(),
    tenant_id       UUID         NOT NULL REFERENCES tenants(id),
    branch_id       UUID         NOT NULL REFERENCES branches(id),
    doc_no          VARCHAR(40)  NOT NULL,
    bom_id          UUID         NOT NULL REFERENCES bill_of_materials(id),
    item_id         UUID         NOT NULL REFERENCES items(id),
    planned_qty     NUMERIC(14,4) NOT NULL,
    produced_qty    NUMERIC(14,4) NOT NULL DEFAULT 0,
    rejected_qty    NUMERIC(14,4) NOT NULL DEFAULT 0,
    uom_id          SMALLINT     NOT NULL REFERENCES units_of_measure(id),
    warehouse_id    UUID         NOT NULL REFERENCES warehouses(id),
    status          VARCHAR(20)  NOT NULL DEFAULT 'DRAFT',
                    -- DRAFT, RELEASED, IN_PROGRESS, COMPLETED, CANCELLED, PARTIAL
    planned_start   DATE,
    planned_end     DATE,
    actual_start    TIMESTAMPTZ,
    actual_end      TIMESTAMPTZ,
    priority        SMALLINT     NOT NULL DEFAULT 3,  -- 1=highest
    sales_order_id  UUID         REFERENCES orders(id),
    total_raw_cost  NUMERIC(14,2) NOT NULL DEFAULT 0,
    total_labour_cost NUMERIC(14,2) NOT NULL DEFAULT 0,
    total_overhead  NUMERIC(14,2) NOT NULL DEFAULT 0,
    total_cost      NUMERIC(14,2) NOT NULL DEFAULT 0,
    notes           TEXT,
    created_by      UUID         REFERENCES users(id),
    created_at      TIMESTAMPTZ  NOT NULL DEFAULT NOW(),
    updated_at      TIMESTAMPTZ  NOT NULL DEFAULT NOW(),
    UNIQUE (tenant_id, doc_no)
);
CREATE INDEX idx_prod_orders_tenant_status ON production_orders(tenant_id, status);

CREATE TABLE production_material_consumption (
    id              BIGSERIAL    PRIMARY KEY,
    production_order_id UUID     NOT NULL REFERENCES production_orders(id),
    item_id         UUID         NOT NULL REFERENCES items(id),
    variant_id      UUID         REFERENCES item_variants(id),
    batch_id        UUID         REFERENCES batches(id),
    planned_qty     NUMERIC(14,4) NOT NULL,
    actual_qty      NUMERIC(14,4) NOT NULL DEFAULT 0,
    uom_id          SMALLINT     NOT NULL REFERENCES units_of_measure(id),
    unit_cost       NUMERIC(14,4),
    total_cost      NUMERIC(14,4),
    consumed_at     TIMESTAMPTZ,
    consumed_by     UUID         REFERENCES users(id)
);

CREATE TABLE production_outputs (
    id              BIGSERIAL    PRIMARY KEY,
    production_order_id UUID     NOT NULL REFERENCES production_orders(id),
    item_id         UUID         NOT NULL REFERENCES items(id),
    variant_id      UUID         REFERENCES item_variants(id),
    batch_id        UUID         REFERENCES batches(id),
    output_type     VARCHAR(20)  NOT NULL DEFAULT 'FINISHED', -- FINISHED, BYPRODUCT, SCRAP
    qty             NUMERIC(14,4) NOT NULL,
    uom_id          SMALLINT     NOT NULL REFERENCES units_of_measure(id),
    unit_cost       NUMERIC(14,4),
    warehouse_id    UUID         REFERENCES warehouses(id),
    produced_at     TIMESTAMPTZ  NOT NULL DEFAULT NOW()
);

-- ─────────────────────────────────────────────
-- 3C.4  QUALITY CONTROL
-- ─────────────────────────────────────────────
CREATE TABLE quality_checks (
    id              UUID         PRIMARY KEY DEFAULT gen_random_uuid(),
    tenant_id       UUID         NOT NULL REFERENCES tenants(id),
    reference_type  VARCHAR(40)  NOT NULL, -- 'production_orders','grn_lines'
    reference_id    TEXT         NOT NULL,
    item_id         UUID         NOT NULL REFERENCES items(id),
    batch_id        UUID         REFERENCES batches(id),
    check_date      DATE         NOT NULL DEFAULT CURRENT_DATE,
    qty_checked     NUMERIC(14,4) NOT NULL,
    qty_passed      NUMERIC(14,4) NOT NULL,
    qty_failed      NUMERIC(14,4) NOT NULL DEFAULT 0,
    result          VARCHAR(20)  NOT NULL, -- PASS, FAIL, CONDITIONAL
    checked_by      UUID         REFERENCES employees(id),
    notes           TEXT,
    created_at      TIMESTAMPTZ  NOT NULL DEFAULT NOW()
);

CREATE TABLE quality_check_parameters (
    id              BIGSERIAL    PRIMARY KEY,
    check_id        UUID         NOT NULL REFERENCES quality_checks(id) ON DELETE CASCADE,
    parameter_name  VARCHAR(100) NOT NULL,
    expected_value  VARCHAR(100),
    actual_value    VARCHAR(100),
    unit            VARCHAR(30),
    is_passed       BOOLEAN      NOT NULL DEFAULT TRUE,
    notes           VARCHAR(300)
);

-- ─────────────────────────────────────────────
-- 3C.5  MACHINE / EQUIPMENT LOGS
-- ─────────────────────────────────────────────
CREATE TABLE machines (
    id              UUID         PRIMARY KEY DEFAULT gen_random_uuid(),
    tenant_id       UUID         NOT NULL REFERENCES tenants(id),
    work_center_id  UUID         REFERENCES work_centers(id),
    code            VARCHAR(30)  NOT NULL,
    name            VARCHAR(150) NOT NULL,
    machine_type    VARCHAR(60),
    model_no        VARCHAR(80),
    serial_no       VARCHAR(80),
    purchase_date   DATE,
    last_service_date DATE,
    next_service_date DATE,
    is_active       BOOLEAN      NOT NULL DEFAULT TRUE,
    UNIQUE (tenant_id, code)
);

CREATE TABLE machine_logs (
    id              BIGSERIAL    PRIMARY KEY,
    machine_id      UUID         NOT NULL REFERENCES machines(id),
    log_type        VARCHAR(30)  NOT NULL, -- START, STOP, BREAKDOWN, MAINTENANCE, INSPECTION
    production_order_id UUID     REFERENCES production_orders(id),
    started_at      TIMESTAMPTZ  NOT NULL,
    ended_at        TIMESTAMPTZ,
    hours_run       NUMERIC(8,2),
    units_produced  NUMERIC(14,4),
    operator_id     UUID         REFERENCES employees(id),
    notes           TEXT
);

-- ─────────────────────────────────────────────
-- 3C.6  MILL-SPECIFIC — PROCESSING RUNS
--       (Flour Mill: wheat→flour; Rice Mill: paddy→rice; Cotton: raw→ginned)
-- ─────────────────────────────────────────────
CREATE TABLE mill_processing_runs (
    id              UUID         PRIMARY KEY DEFAULT gen_random_uuid(),
    tenant_id       UUID         NOT NULL REFERENCES tenants(id),
    branch_id       UUID         NOT NULL REFERENCES branches(id),
    production_order_id UUID     REFERENCES production_orders(id),
    doc_no          VARCHAR(40)  NOT NULL,
    run_date        DATE         NOT NULL DEFAULT CURRENT_DATE,
    mill_type       VARCHAR(20)  NOT NULL, -- FLOUR, RICE, COTTON, GENERAL
    raw_material_item_id UUID    NOT NULL REFERENCES items(id),
    raw_qty_kg      NUMERIC(14,4) NOT NULL,
    -- Flour mill outputs
    flour_qty_kg    NUMERIC(14,4),
    bran_qty_kg     NUMERIC(14,4),
    -- Rice mill outputs
    white_rice_qty  NUMERIC(14,4),
    broken_rice_qty NUMERIC(14,4),
    husk_qty        NUMERIC(14,4),
    bran_rice_qty   NUMERIC(14,4),
    -- Cotton mill outputs
    ginned_cotton_qty NUMERIC(14,4),
    cottonseed_qty  NUMERIC(14,4),
    lint_qty        NUMERIC(14,4),
    -- Common
    waste_qty       NUMERIC(14,4) NOT NULL DEFAULT 0,
    recovery_pct    NUMERIC(8,4),
    moisture_pct    NUMERIC(6,4),
    grade           VARCHAR(30),
    status          VARCHAR(20)  NOT NULL DEFAULT 'COMPLETED',
    operator_id     UUID         REFERENCES employees(id),
    notes           TEXT,
    created_at      TIMESTAMPTZ  NOT NULL DEFAULT NOW(),
    UNIQUE (tenant_id, doc_no)
);

-- ─────────────────────────────────────────────
-- 3C.7  MEDICAL STORE — PRESCRIPTIONS & DRUG SCHEDULES
-- ─────────────────────────────────────────────
CREATE TABLE drug_schedules (
    id              SMALLSERIAL  PRIMARY KEY,
    schedule_code   VARCHAR(10)  NOT NULL UNIQUE,  -- H, G, C, OTC, NARCOTIC
    name            VARCHAR(80)  NOT NULL,
    requires_prescription BOOLEAN NOT NULL DEFAULT FALSE,
    storage_conditions VARCHAR(200)
);

CREATE TABLE medicine_item_details (
    item_id             UUID         PRIMARY KEY REFERENCES items(id),
    tenant_id           UUID         NOT NULL REFERENCES tenants(id),
    generic_name        VARCHAR(200) NOT NULL,
    brand_name          VARCHAR(200),
    drug_schedule_id    SMALLINT     REFERENCES drug_schedules(id),
    dosage_form         VARCHAR(60),  -- TABLET, CAPSULE, SYRUP, INJECTION, CREAM, DROPS
    strength            VARCHAR(60),  -- '500mg', '10mg/5ml'
    packing_size        VARCHAR(60),  -- '1 Strip x 10 Tablets', '100ml Bottle'
    route_of_admin      VARCHAR(40),  -- ORAL, TOPICAL, INJECTION, INHALATION
    manufacturer        VARCHAR(200),
    requires_cold_chain BOOLEAN      NOT NULL DEFAULT FALSE,
    min_temp_celsius    NUMERIC(5,2),
    max_temp_celsius    NUMERIC(5,2),
    controlled_substance BOOLEAN     NOT NULL DEFAULT FALSE
);

CREATE TABLE prescriptions (
    id              UUID         PRIMARY KEY DEFAULT gen_random_uuid(),
    tenant_id       UUID         NOT NULL REFERENCES tenants(id),
    branch_id       UUID         NOT NULL REFERENCES branches(id),
    doc_no          VARCHAR(40)  NOT NULL,
    patient_id      UUID         NOT NULL REFERENCES persons(id),
    doctor_name     VARCHAR(200) NOT NULL,
    doctor_reg_no   VARCHAR(60),
    prescription_date DATE       NOT NULL DEFAULT CURRENT_DATE,
    diagnosis       TEXT,
    status          VARCHAR(20)  NOT NULL DEFAULT 'ACTIVE', -- ACTIVE, DISPENSED, EXPIRED
    expiry_date     DATE,
    dispensed_by    UUID         REFERENCES users(id),
    dispensed_at    TIMESTAMPTZ,
    notes           TEXT,
    created_at      TIMESTAMPTZ  NOT NULL DEFAULT NOW(),
    UNIQUE (tenant_id, doc_no)
);

CREATE TABLE prescription_lines (
    id              BIGSERIAL    PRIMARY KEY,
    prescription_id UUID         NOT NULL REFERENCES prescriptions(id) ON DELETE CASCADE,
    item_id         UUID         NOT NULL REFERENCES items(id),
    dosage          VARCHAR(100),   -- '1 tablet twice daily'
    duration_days   SMALLINT,
    qty_prescribed  NUMERIC(10,4) NOT NULL,
    qty_dispensed   NUMERIC(10,4) NOT NULL DEFAULT 0,
    qty_remaining   NUMERIC(10,4) GENERATED ALWAYS AS (qty_prescribed - qty_dispensed) STORED,
    instructions    TEXT
);

CREATE TABLE pharmacist_logs (
    id              BIGSERIAL    PRIMARY KEY,
    tenant_id       UUID         NOT NULL REFERENCES tenants(id),
    prescription_line_id BIGINT  REFERENCES prescription_lines(id),
    order_line_id   BIGINT       REFERENCES order_lines(id),
    item_id         UUID         NOT NULL REFERENCES items(id),
    batch_id        UUID         REFERENCES batches(id),
    qty_dispensed   NUMERIC(10,4) NOT NULL,
    dispensed_by    UUID         NOT NULL REFERENCES users(id),
    dispensed_at    TIMESTAMPTZ  NOT NULL DEFAULT NOW(),
    notes           TEXT
);

CREATE TABLE cold_chain_log (
    id              BIGSERIAL    PRIMARY KEY,
    tenant_id       UUID         NOT NULL REFERENCES tenants(id),
    item_id         UUID         NOT NULL REFERENCES items(id),
    batch_id        UUID         REFERENCES batches(id),
    logged_at       TIMESTAMPTZ  NOT NULL DEFAULT NOW(),
    location        VARCHAR(100),
    temperature     NUMERIC(6,2) NOT NULL,
    humidity_pct    NUMERIC(6,2),
    recorded_by     UUID         REFERENCES users(id),
    is_alert        BOOLEAN      NOT NULL DEFAULT FALSE,
    alert_reason    VARCHAR(300)
);

-- ─────────────────────────────────────────────
-- 3C.8  SEED STORE — AGRICULTURAL SPECIFICS
-- ─────────────────────────────────────────────
CREATE TABLE seed_varieties (
    id              UUID         PRIMARY KEY DEFAULT gen_random_uuid(),
    tenant_id       UUID         NOT NULL REFERENCES tenants(id),
    item_id         UUID         NOT NULL REFERENCES items(id),
    variety_code    VARCHAR(40)  NOT NULL,
    variety_name    VARCHAR(150) NOT NULL,
    crop_type       VARCHAR(80)  NOT NULL,   -- Wheat, Rice, Cotton, Maize, Vegetables
    origin          VARCHAR(100),
    registered_by   VARCHAR(200),            -- breeder/company
    registration_no VARCHAR(60),
    germination_rate_pct NUMERIC(6,2),
    purity_pct      NUMERIC(6,2),
    moisture_pct    NUMERIC(6,2),
    is_certified    BOOLEAN      NOT NULL DEFAULT FALSE,
    is_active       BOOLEAN      NOT NULL DEFAULT TRUE,
    UNIQUE (tenant_id, variety_code)
);

CREATE TABLE crop_seasons (
    id              SMALLSERIAL  PRIMARY KEY,
    tenant_id       UUID         NOT NULL REFERENCES tenants(id),
    name            VARCHAR(60)  NOT NULL,   -- 'Kharif 2024', 'Rabi 2024-25'
    season_type     VARCHAR(20)  NOT NULL,   -- KHARIF, RABI, ZAID
    start_date      DATE         NOT NULL,
    end_date        DATE         NOT NULL,
    is_current      BOOLEAN      NOT NULL DEFAULT FALSE,
    UNIQUE (tenant_id, name)
);

CREATE TABLE seed_stock_certifications (
    id              UUID         PRIMARY KEY DEFAULT gen_random_uuid(),
    tenant_id       UUID         NOT NULL REFERENCES tenants(id),
    item_id         UUID         NOT NULL REFERENCES items(id),
    batch_id        UUID         NOT NULL REFERENCES batches(id),
    variety_id      UUID         REFERENCES seed_varieties(id),
    lot_no          VARCHAR(60)  NOT NULL,
    cert_no         VARCHAR(80),
    cert_authority  VARCHAR(150),
    cert_date       DATE,
    test_results    JSONB,        -- {"germination": 95, "purity": 98, "moisture": 10}
    is_valid        BOOLEAN      NOT NULL DEFAULT TRUE,
    valid_until     DATE,
    created_at      TIMESTAMPTZ  NOT NULL DEFAULT NOW()
);

CREATE TABLE seed_sales_details (
    id              BIGSERIAL    PRIMARY KEY,
    order_line_id   BIGINT       NOT NULL REFERENCES order_lines(id) UNIQUE,
    variety_id      UUID         REFERENCES seed_varieties(id),
    season_id       SMALLINT     REFERENCES crop_seasons(id),
    cert_id         UUID         REFERENCES seed_stock_certifications(id),
    lot_no          VARCHAR(60),
    recommended_area_acres NUMERIC(10,2)  -- how much land this qty seeds
);
