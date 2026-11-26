CREATE DATABASE IF NOT EXISTS alquilerlocal
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE alquilerlocal;

-- 1. USUARIOS
CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(120) NOT NULL,
    role ENUM('admin', 'operator') NOT NULL DEFAULT 'operator',
    active TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. INQUILINOS
CREATE TABLE IF NOT EXISTS tenants (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    identity_number VARCHAR(30),
    phone VARCHAR(30),
    email VARCHAR(120),
    address VARCHAR(255),
    notes TEXT,
    active TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_tenant_name (full_name),
    INDEX idx_tenant_ci (identity_number),
    INDEX idx_tenant_phone (phone)
) ENGINE=InnoDB;

-- 3. LOCALES E INMUEBLES
CREATE TABLE IF NOT EXISTS properties (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(30) NOT NULL UNIQUE,
    name VARCHAR(120) NOT NULL,
    property_type VARCHAR(50) NOT NULL DEFAULT 'Local',
    address VARCHAR(255),
    description TEXT,
    monthly_price DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    status ENUM('available', 'occupied', 'maintenance', 'inactive')
        NOT NULL DEFAULT 'available',
    notes TEXT,
    active TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_property_status (status),
    INDEX idx_property_name (name)
) ENGINE=InnoDB;

-- 4. CONTRATOS
CREATE TABLE IF NOT EXISTS contracts (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    contract_number VARCHAR(40) NOT NULL UNIQUE,
    tenant_id INT UNSIGNED NOT NULL,
    property_id INT UNSIGNED NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NULL,
    monthly_rent DECIMAL(12,2) NOT NULL,
    due_day TINYINT UNSIGNED NOT NULL DEFAULT 1,
    deposit_amount DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    status ENUM('active', 'finished', 'cancelled')
        NOT NULL DEFAULT 'active',
    notes TEXT,
    created_by INT UNSIGNED NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_contract_tenant
        FOREIGN KEY (tenant_id) REFERENCES tenants(id),

    CONSTRAINT fk_contract_property
        FOREIGN KEY (property_id) REFERENCES properties(id),

    CONSTRAINT fk_contract_user
        FOREIGN KEY (created_by) REFERENCES users(id)
        ON DELETE SET NULL,

    INDEX idx_contract_status (status),
    INDEX idx_contract_tenant (tenant_id),
    INDEX idx_contract_property (property_id),
    INDEX idx_contract_dates (start_date, end_date)
) ENGINE=InnoDB;

-- 5. MENSUALIDADES / CUOTAS POR COBRAR
CREATE TABLE IF NOT EXISTS monthly_charges (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    contract_id INT UNSIGNED NOT NULL,
    period_year SMALLINT UNSIGNED NOT NULL,
    period_month TINYINT UNSIGNED NOT NULL,
    amount DECIMAL(12,2) NOT NULL,
    due_date DATE NOT NULL,
    description VARCHAR(255),
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_charge_contract
        FOREIGN KEY (contract_id) REFERENCES contracts(id),

    UNIQUE KEY uq_contract_period
        (contract_id, period_year, period_month),

    INDEX idx_charge_due (due_date),
    INDEX idx_charge_period (period_year, period_month)
) ENGINE=InnoDB;

-- 6. PAGOS
CREATE TABLE IF NOT EXISTS payments (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    receipt_number VARCHAR(40) NOT NULL UNIQUE,
    tenant_id INT UNSIGNED NOT NULL,
    contract_id INT UNSIGNED NOT NULL,
    payment_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    amount DECIMAL(12,2) NOT NULL,
    payment_method ENUM('cash', 'transfer', 'other')
        NOT NULL DEFAULT 'cash',
    reference VARCHAR(100),
    notes TEXT,
    registered_by INT UNSIGNED NULL,
    status ENUM('confirmed', 'voided')
        NOT NULL DEFAULT 'confirmed',
    void_reason VARCHAR(255) NULL,
    voided_by INT UNSIGNED NULL,
    voided_at DATETIME NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_payment_tenant
        FOREIGN KEY (tenant_id) REFERENCES tenants(id),

    CONSTRAINT fk_payment_contract
        FOREIGN KEY (contract_id) REFERENCES contracts(id),

    CONSTRAINT fk_payment_user
        FOREIGN KEY (registered_by) REFERENCES users(id)
        ON DELETE SET NULL,

    CONSTRAINT fk_payment_void_user
        FOREIGN KEY (voided_by) REFERENCES users(id)
        ON DELETE SET NULL,

    INDEX idx_payment_date (payment_date),
    INDEX idx_payment_tenant (tenant_id),
    INDEX idx_payment_contract (contract_id),
    INDEX idx_payment_status (status)
) ENGINE=InnoDB;

-- 7. APLICACION DE PAGOS A MENSUALIDADES
CREATE TABLE IF NOT EXISTS payment_allocations (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    payment_id INT UNSIGNED NOT NULL,
    charge_id INT UNSIGNED NOT NULL,
    amount DECIMAL(12,2) NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_allocation_payment
        FOREIGN KEY (payment_id) REFERENCES payments(id),

    CONSTRAINT fk_allocation_charge
        FOREIGN KEY (charge_id) REFERENCES monthly_charges(id),

    UNIQUE KEY uq_payment_charge (payment_id, charge_id),
    INDEX idx_allocation_charge (charge_id)
) ENGINE=InnoDB;

-- 8. HISTORIAL / AUDITORIA
CREATE TABLE IF NOT EXISTS audit_logs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NULL,
    action VARCHAR(80) NOT NULL,
    entity VARCHAR(80) NOT NULL,
    entity_id BIGINT UNSIGNED NULL,
    details TEXT,
    ip_address VARCHAR(45),
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_audit_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE SET NULL,

    INDEX idx_audit_entity (entity, entity_id),
    INDEX idx_audit_date (created_at)
) ENGINE=InnoDB;    