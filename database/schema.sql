-- LCO Management System - Database Schema
-- MySQL 8 / MariaDB compatible, InnoDB, utf8mb4
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE TABLE IF NOT EXISTS roles (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE,
    slug VARCHAR(50) NOT NULL UNIQUE,
    description VARCHAR(255) NULL,
    is_system TINYINT(1) NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS permissions (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE,
    module VARCHAR(50) NOT NULL,
    description VARCHAR(255) NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS role_permissions (
    role_id INT UNSIGNED NOT NULL,
    permission_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (role_id, permission_id),
    CONSTRAINT fk_rp_role FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE CASCADE,
    CONSTRAINT fk_rp_perm FOREIGN KEY (permission_id) REFERENCES permissions(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    role_id INT UNSIGNED NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(150) NOT NULL,
    mobile VARCHAR(20) NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    force_password_change TINYINT(1) NOT NULL DEFAULT 0,
    last_login_at DATETIME NULL,
    last_login_ip VARCHAR(45) NULL,
    password_reset_token VARCHAR(100) NULL,
    password_reset_expires DATETIME NULL,
    created_by INT UNSIGNED NULL,
    updated_by INT UNSIGNED NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
    is_deleted TINYINT(1) NOT NULL DEFAULT 0,
    deleted_at DATETIME NULL,
    deleted_by INT UNSIGNED NULL,
    CONSTRAINT fk_users_role FOREIGN KEY (role_id) REFERENCES roles(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS user_permissions (
    user_id INT UNSIGNED NOT NULL,
    permission_id INT UNSIGNED NOT NULL,
    granted TINYINT(1) NOT NULL DEFAULT 1,
    PRIMARY KEY (user_id, permission_id),
    CONSTRAINT fk_up_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_up_perm FOREIGN KEY (permission_id) REFERENCES permissions(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS user_login_attempts (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username_or_email VARCHAR(150) NOT NULL,
    ip_address VARCHAR(45) NOT NULL,
    user_agent VARCHAR(500) NULL,
    success TINYINT(1) NOT NULL DEFAULT 0,
    attempted_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_login_attempts_user (username_or_email),
    INDEX idx_login_attempts_ip (ip_address),
    INDEX idx_login_attempts_at (attempted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS states (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    code VARCHAR(10) NULL,
    is_ut TINYINT(1) NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uk_states_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS districts (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    state_id INT UNSIGNED NOT NULL,
    name VARCHAR(100) NOT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uk_district_state_name (state_id, name),
    CONSTRAINT fk_districts_state FOREIGN KEY (state_id) REFERENCES states(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS cities (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    district_id INT UNSIGNED NOT NULL,
    name VARCHAR(100) NOT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uk_city_district_name (district_id, name),
    CONSTRAINT fk_cities_district FOREIGN KEY (district_id) REFERENCES districts(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS pincodes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    pincode CHAR(6) NOT NULL,
    city_id INT UNSIGNED NULL,
    district_id INT UNSIGNED NULL,
    state_id INT UNSIGNED NULL,
    locality VARCHAR(150) NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_pincode (pincode),
    CONSTRAINT fk_pincodes_city FOREIGN KEY (city_id) REFERENCES cities(id),
    CONSTRAINT fk_pincodes_district FOREIGN KEY (district_id) REFERENCES districts(id),
    CONSTRAINT fk_pincodes_state FOREIGN KEY (state_id) REFERENCES states(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS mso_companies (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    code VARCHAR(50) NULL,
    contact_person VARCHAR(150) NULL,
    mobile VARCHAR(20) NULL,
    email VARCHAR(150) NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    notes TEXT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uk_mso_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS isp_companies (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    code VARCHAR(50) NULL,
    contact_person VARCHAR(150) NULL,
    mobile VARCHAR(20) NULL,
    email VARCHAR(150) NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    notes TEXT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uk_isp_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS business_types (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    sort_order INT NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS area_types (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    sort_order INT NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS lco_statuses (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    slug VARCHAR(50) NOT NULL UNIQUE,
    color VARCHAR(20) NULL DEFAULT '#6c757d',
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    sort_order INT NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS followup_types (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    sort_order INT NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS document_categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    slug VARCHAR(50) NOT NULL UNIQUE,
    is_sensitive TINYINT(1) NOT NULL DEFAULT 0,
    requires_expiry TINYINT(1) NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    sort_order INT NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS services (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    category VARCHAR(100) NULL,
    description TEXT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uk_services_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS service_areas (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    area_name VARCHAR(150) NOT NULL,
    area_type_id INT UNSIGNED NULL,
    ward_number VARCHAR(50) NULL,
    village_town VARCHAR(150) NULL,
    city_id INT UNSIGNED NULL,
    city_other VARCHAR(100) NULL,
    block_name VARCHAR(100) NULL,
    district_id INT UNSIGNED NULL,
    district_other VARCHAR(100) NULL,
    state_id INT UNSIGNED NULL,
    state_other VARCHAR(100) NULL,
    pincode CHAR(6) NULL,
    latitude DECIMAL(10,7) NULL,
    longitude DECIMAL(10,7) NULL,
    status ENUM('active','inactive') NOT NULL DEFAULT 'active',
    notes TEXT NULL,
    created_by INT UNSIGNED NULL,
    updated_by INT UNSIGNED NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
    is_deleted TINYINT(1) NOT NULL DEFAULT 0,
    INDEX idx_sa_name (area_name),
    INDEX idx_sa_pincode (pincode),
    CONSTRAINT fk_sa_area_type FOREIGN KEY (area_type_id) REFERENCES area_types(id),
    CONSTRAINT fk_sa_city FOREIGN KEY (city_id) REFERENCES cities(id),
    CONSTRAINT fk_sa_district FOREIGN KEY (district_id) REFERENCES districts(id),
    CONSTRAINT fk_sa_state FOREIGN KEY (state_id) REFERENCES states(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS lcos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    lco_code VARCHAR(30) NOT NULL,
    company_name VARCHAR(200) NOT NULL,
    legal_name VARCHAR(200) NULL,
    owner_name VARCHAR(150) NOT NULL,
    primary_contact_name VARCHAR(150) NULL,
    contact_designation VARCHAR(100) NULL,
    primary_mobile VARCHAR(15) NOT NULL,
    alternate_mobile VARCHAR(15) NULL,
    whatsapp_number VARCHAR(15) NULL,
    landline_number VARCHAR(20) NULL,
    email VARCHAR(150) NULL,
    alternate_email VARCHAR(150) NULL,
    website VARCHAR(255) NULL,
    preferred_communication ENUM('mobile','whatsapp','email','landline') NULL DEFAULT 'mobile',
    profile_photo VARCHAR(255) NULL,
    company_logo VARCHAR(255) NULL,
    operator_type ENUM('independent_lco','mso_affiliated','cable_tv','isp','cable_and_internet','franchise','other') NULL DEFAULT 'independent_lco',
    mso_id INT UNSIGNED NULL,
    isp_id INT UNSIGNED NULL,
    mso_name_other VARCHAR(150) NULL,
    isp_name_other VARCHAR(150) NULL,
    status_id INT UNSIGNED NULL,
    status_reason VARCHAR(500) NULL,
    status_changed_at DATETIME NULL,
    status_changed_by INT UNSIGNED NULL,
    verification_status ENUM('pending','verified','rejected') NOT NULL DEFAULT 'pending',
    verified_by INT UNSIGNED NULL,
    verified_at DATETIME NULL,
    risk_level ENUM('low','medium','high') NOT NULL DEFAULT 'low',
    priority ENUM('low','normal','high','urgent') NOT NULL DEFAULT 'normal',
    assigned_to INT UNSIGNED NULL,
    remarks TEXT NULL,
    profile_stage ENUM('basic','detailed') NOT NULL DEFAULT 'basic',
    details_completed_at DATETIME NULL,
    created_by INT UNSIGNED NULL,
    updated_by INT UNSIGNED NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
    is_deleted TINYINT(1) NOT NULL DEFAULT 0,
    deleted_at DATETIME NULL,
    deleted_by INT UNSIGNED NULL,
    UNIQUE KEY uk_lco_code (lco_code),
    INDEX idx_lco_name (company_name),
    INDEX idx_lco_owner (owner_name),
    INDEX idx_lco_mobile (primary_mobile),
    INDEX idx_lco_email (email),
    INDEX idx_lco_status (status_id),
    INDEX idx_lco_verification (verification_status),
    INDEX idx_lco_profile_stage (profile_stage),
    INDEX idx_lco_created (created_at),
    INDEX idx_lco_deleted (is_deleted),
    CONSTRAINT fk_lcos_mso FOREIGN KEY (mso_id) REFERENCES mso_companies(id),
    CONSTRAINT fk_lcos_isp FOREIGN KEY (isp_id) REFERENCES isp_companies(id),
    CONSTRAINT fk_lcos_status FOREIGN KEY (status_id) REFERENCES lco_statuses(id),
    CONSTRAINT fk_lcos_assigned FOREIGN KEY (assigned_to) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS lco_addresses (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    lco_id INT UNSIGNED NOT NULL,
    address_line1 VARCHAR(255) NOT NULL,
    address_line2 VARCHAR(255) NULL,
    landmark VARCHAR(150) NULL,
    locality VARCHAR(150) NULL,
    village_town VARCHAR(150) NULL,
    city_id INT UNSIGNED NULL,
    city_other VARCHAR(100) NULL,
    block_name VARCHAR(100) NULL,
    district_id INT UNSIGNED NULL,
    district_other VARCHAR(100) NULL,
    state_id INT UNSIGNED NULL,
    state_other VARCHAR(100) NULL,
    pincode CHAR(6) NULL,
    country VARCHAR(100) NOT NULL DEFAULT 'India',
    latitude DECIMAL(10,7) NULL,
    longitude DECIMAL(10,7) NULL,
    maps_url VARCHAR(500) NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uk_lco_address (lco_id),
    INDEX idx_addr_pincode (pincode),
    INDEX idx_addr_city (city_id),
    INDEX idx_addr_district (district_id),
    INDEX idx_addr_state (state_id),
    CONSTRAINT fk_addr_lco FOREIGN KEY (lco_id) REFERENCES lcos(id) ON DELETE CASCADE,
    CONSTRAINT fk_addr_city FOREIGN KEY (city_id) REFERENCES cities(id),
    CONSTRAINT fk_addr_district FOREIGN KEY (district_id) REFERENCES districts(id),
    CONSTRAINT fk_addr_state FOREIGN KEY (state_id) REFERENCES states(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS lco_business_details (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    lco_id INT UNSIGNED NOT NULL,
    business_type_id INT UNSIGNED NULL,
    year_started YEAR NULL,
    gst_registered TINYINT(1) NOT NULL DEFAULT 0,
    gstin VARCHAR(15) NULL,
    pan VARCHAR(10) NULL,
    tan VARCHAR(10) NULL,
    udyam_number VARCHAR(50) NULL,
    lco_registration_number VARCHAR(100) NULL,
    postal_registration_number VARCHAR(100) NULL,
    registration_authority VARCHAR(150) NULL,
    registration_date DATE NULL,
    registration_expiry DATE NULL,
    licence_number VARCHAR(100) NULL,
    licence_issue_date DATE NULL,
    licence_expiry_date DATE NULL,
    billing_name VARCHAR(200) NULL,
    billing_address TEXT NULL,
    bank_account_name VARCHAR(150) NULL,
    bank_name VARCHAR(150) NULL,
    bank_account_number VARCHAR(50) NULL,
    bank_ifsc VARCHAR(20) NULL,
    bank_branch VARCHAR(150) NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uk_lco_business (lco_id),
    UNIQUE KEY uk_gstin (gstin),
    UNIQUE KEY uk_pan (pan),
    INDEX idx_reg_expiry (registration_expiry),
    INDEX idx_licence_expiry (licence_expiry_date),
    CONSTRAINT fk_biz_lco FOREIGN KEY (lco_id) REFERENCES lcos(id) ON DELETE CASCADE,
    CONSTRAINT fk_biz_type FOREIGN KEY (business_type_id) REFERENCES business_types(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS lco_network_details (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    lco_id INT UNSIGNED NOT NULL,
    headend_name VARCHAR(150) NULL,
    network_type ENUM('coaxial','optical_fibre','hybrid_fibre_coaxial','wireless','mixed') NULL,
    est_cable_subscribers INT UNSIGNED NULL DEFAULT 0,
    est_broadband_subscribers INT UNSIGNED NULL DEFAULT 0,
    est_total_subscribers INT UNSIGNED NULL DEFAULT 0,
    active_connections INT UNSIGNED NULL DEFAULT 0,
    inactive_connections INT UNSIGNED NULL DEFAULT 0,
    employee_count INT UNSIGNED NULL DEFAULT 0,
    field_teams INT UNSIGNED NULL DEFAULT 0,
    office_opening_time TIME NULL,
    office_closing_time TIME NULL,
    emergency_contact VARCHAR(20) NULL,
    service_support_number VARCHAR(20) NULL,
    billing_cycle VARCHAR(50) NULL,
    collection_method VARCHAR(100) NULL,
    monthly_turnover_range VARCHAR(50) NULL,
    remarks TEXT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uk_lco_network (lco_id),
    CONSTRAINT fk_net_lco FOREIGN KEY (lco_id) REFERENCES lcos(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS lco_contacts (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    lco_id INT UNSIGNED NOT NULL,
    name VARCHAR(150) NOT NULL,
    designation VARCHAR(100) NULL,
    department VARCHAR(100) NULL,
    primary_mobile VARCHAR(15) NOT NULL,
    alternate_mobile VARCHAR(15) NULL,
    whatsapp_number VARCHAR(15) NULL,
    email VARCHAR(150) NULL,
    address TEXT NULL,
    contact_type ENUM('owner','manager','technical','accounts','billing','field_support','emergency','other') NOT NULL DEFAULT 'other',
    is_primary TINYINT(1) NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    notes TEXT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_contacts_lco (lco_id),
    CONSTRAINT fk_contacts_lco FOREIGN KEY (lco_id) REFERENCES lcos(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS lco_service_areas (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    lco_id INT UNSIGNED NOT NULL,
    service_area_id INT UNSIGNED NOT NULL,
    is_primary TINYINT(1) NOT NULL DEFAULT 0,
    service_start_date DATE NULL,
    approx_subscribers INT UNSIGNED NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    notes TEXT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uk_lco_area (lco_id, service_area_id),
    CONSTRAINT fk_lsa_lco FOREIGN KEY (lco_id) REFERENCES lcos(id) ON DELETE CASCADE,
    CONSTRAINT fk_lsa_area FOREIGN KEY (service_area_id) REFERENCES service_areas(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS lco_services (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    lco_id INT UNSIGNED NOT NULL,
    service_id INT UNSIGNED NOT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    notes TEXT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uk_lco_service (lco_id, service_id),
    CONSTRAINT fk_ls_lco FOREIGN KEY (lco_id) REFERENCES lcos(id) ON DELETE CASCADE,
    CONSTRAINT fk_ls_service FOREIGN KEY (service_id) REFERENCES services(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS lco_area_services (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    lco_service_area_id INT UNSIGNED NOT NULL,
    service_id INT UNSIGNED NOT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uk_area_service (lco_service_area_id, service_id),
    CONSTRAINT fk_las_lsa FOREIGN KEY (lco_service_area_id) REFERENCES lco_service_areas(id) ON DELETE CASCADE,
    CONSTRAINT fk_las_service FOREIGN KEY (service_id) REFERENCES services(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS lco_status_history (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    lco_id INT UNSIGNED NOT NULL,
    from_status_id INT UNSIGNED NULL,
    to_status_id INT UNSIGNED NOT NULL,
    reason VARCHAR(500) NULL,
    changed_by INT UNSIGNED NULL,
    changed_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_status_hist_lco (lco_id),
    CONSTRAINT fk_sh_lco FOREIGN KEY (lco_id) REFERENCES lcos(id) ON DELETE CASCADE,
    CONSTRAINT fk_sh_from FOREIGN KEY (from_status_id) REFERENCES lco_statuses(id),
    CONSTRAINT fk_sh_to FOREIGN KEY (to_status_id) REFERENCES lco_statuses(id),
    CONSTRAINT fk_sh_user FOREIGN KEY (changed_by) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS lco_documents (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    lco_id INT UNSIGNED NOT NULL,
    category_id INT UNSIGNED NOT NULL,
    document_name VARCHAR(200) NOT NULL,
    document_number VARCHAR(100) NULL,
    issue_date DATE NULL,
    expiry_date DATE NULL,
    issuing_authority VARCHAR(150) NULL,
    file_path VARCHAR(500) NOT NULL,
    original_filename VARCHAR(255) NOT NULL,
    file_type VARCHAR(50) NOT NULL,
    file_size INT UNSIGNED NOT NULL,
    verification_status ENUM('pending','verified','rejected') NOT NULL DEFAULT 'pending',
    verified_by INT UNSIGNED NULL,
    verified_at DATETIME NULL,
    rejection_reason VARCHAR(500) NULL,
    notes TEXT NULL,
    uploaded_by INT UNSIGNED NULL,
    uploaded_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    is_deleted TINYINT(1) NOT NULL DEFAULT 0,
    deleted_at DATETIME NULL,
    deleted_by INT UNSIGNED NULL,
    INDEX idx_docs_lco (lco_id),
    INDEX idx_docs_expiry (expiry_date),
    INDEX idx_docs_verification (verification_status),
    CONSTRAINT fk_docs_lco FOREIGN KEY (lco_id) REFERENCES lcos(id) ON DELETE CASCADE,
    CONSTRAINT fk_docs_cat FOREIGN KEY (category_id) REFERENCES document_categories(id),
    CONSTRAINT fk_docs_uploader FOREIGN KEY (uploaded_by) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS lco_interactions (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    lco_id INT UNSIGNED NOT NULL,
    interaction_at DATETIME NOT NULL,
    interaction_type ENUM('call','whatsapp','email','meeting','site_visit','complaint','note','other') NOT NULL DEFAULT 'note',
    contact_person VARCHAR(150) NULL,
    subject VARCHAR(255) NOT NULL,
    discussion_details TEXT NULL,
    outcome TEXT NULL,
    priority ENUM('low','normal','high','urgent') NOT NULL DEFAULT 'normal',
    created_by INT UNSIGNED NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_interactions_lco (lco_id),
    INDEX idx_interactions_at (interaction_at),
    CONSTRAINT fk_int_lco FOREIGN KEY (lco_id) REFERENCES lcos(id) ON DELETE CASCADE,
    CONSTRAINT fk_int_user FOREIGN KEY (created_by) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS lco_followups (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    lco_id INT UNSIGNED NOT NULL,
    interaction_id BIGINT UNSIGNED NULL,
    followup_type_id INT UNSIGNED NULL,
    subject VARCHAR(255) NOT NULL,
    details TEXT NULL,
    next_action_date DATE NOT NULL,
    assigned_to INT UNSIGNED NULL,
    status ENUM('pending','in_progress','completed','cancelled','overdue') NOT NULL DEFAULT 'pending',
    priority ENUM('low','normal','high','urgent') NOT NULL DEFAULT 'normal',
    completed_at DATETIME NULL,
    completion_remarks TEXT NULL,
    created_by INT UNSIGNED NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_fu_lco (lco_id),
    INDEX idx_fu_date (next_action_date),
    INDEX idx_fu_status (status),
    INDEX idx_fu_assigned (assigned_to),
    CONSTRAINT fk_fu_lco FOREIGN KEY (lco_id) REFERENCES lcos(id) ON DELETE CASCADE,
    CONSTRAINT fk_fu_interaction FOREIGN KEY (interaction_id) REFERENCES lco_interactions(id) ON DELETE SET NULL,
    CONSTRAINT fk_fu_type FOREIGN KEY (followup_type_id) REFERENCES followup_types(id),
    CONSTRAINT fk_fu_assigned FOREIGN KEY (assigned_to) REFERENCES users(id),
    CONSTRAINT fk_fu_creator FOREIGN KEY (created_by) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS activity_logs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NULL,
    action VARCHAR(100) NOT NULL,
    module VARCHAR(50) NOT NULL,
    record_id VARCHAR(50) NULL,
    old_values JSON NULL,
    new_values JSON NULL,
    ip_address VARCHAR(45) NULL,
    user_agent VARCHAR(500) NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_alog_user (user_id),
    INDEX idx_alog_action (action),
    INDEX idx_alog_module (module),
    INDEX idx_alog_created (created_at),
    CONSTRAINT fk_alog_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS import_history (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    filename VARCHAR(255) NOT NULL,
    original_filename VARCHAR(255) NOT NULL,
    total_rows INT UNSIGNED NOT NULL DEFAULT 0,
    success_rows INT UNSIGNED NOT NULL DEFAULT 0,
    failed_rows INT UNSIGNED NOT NULL DEFAULT 0,
    status ENUM('pending','validated','importing','completed','failed') NOT NULL DEFAULT 'pending',
    error_report_path VARCHAR(500) NULL,
    summary JSON NULL,
    imported_by INT UNSIGNED NULL,
    started_at DATETIME NULL,
    completed_at DATETIME NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_import_user FOREIGN KEY (imported_by) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS export_history (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NULL,
    export_type VARCHAR(50) NOT NULL,
    filters_used JSON NULL,
    record_count INT UNSIGNED NOT NULL DEFAULT 0,
    file_path VARCHAR(500) NULL,
    ip_address VARCHAR(45) NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_export_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS application_settings (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT NULL,
    setting_group VARCHAR(50) NOT NULL DEFAULT 'general',
    updated_by INT UNSIGNED NULL,
    updated_at DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS backups (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    filename VARCHAR(255) NOT NULL,
    file_path VARCHAR(500) NOT NULL,
    file_size BIGINT UNSIGNED NOT NULL DEFAULT 0,
    created_by INT UNSIGNED NULL,
    notes VARCHAR(255) NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_backup_user FOREIGN KEY (created_by) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS install_lock (
    id TINYINT UNSIGNED NOT NULL PRIMARY KEY DEFAULT 1,
    installed_at DATETIME NOT NULL,
    installed_by VARCHAR(100) NULL,
    app_version VARCHAR(20) NOT NULL DEFAULT '1.0.0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
