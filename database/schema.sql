-- WorkFlowRH - Schéma complet MySQL 8+
-- Import via phpMyAdmin ou: mysql -u root workflowrh < schema.sql

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE DATABASE IF NOT EXISTS workflowrh CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE workflowrh;

-- ========== RÔLES & PERMISSIONS ==========
DROP TABLE IF EXISTS role_permissions;
DROP TABLE IF EXISTS permissions;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS roles;

CREATE TABLE roles (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(50) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    level INT UNSIGNED DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE permissions (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(100) NOT NULL UNIQUE,
    name VARCHAR(150) NOT NULL,
    module VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE role_permissions (
    role_id INT UNSIGNED NOT NULL,
    permission_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (role_id, permission_id),
    FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE CASCADE,
    FOREIGN KEY (permission_id) REFERENCES permissions(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ========== ENTREPRISE & DÉPARTEMENTS ==========
DROP TABLE IF EXISTS geofence_zones;
DROP TABLE IF EXISTS system_settings;
DROP TABLE IF EXISTS departments;

CREATE TABLE departments (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    code VARCHAR(20) UNIQUE,
    manager_id INT UNSIGNED NULL,
    description TEXT,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE system_settings (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT,
    setting_type ENUM('string','int','float','bool','json') DEFAULT 'string',
    description VARCHAR(255),
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE geofence_zones (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    latitude DECIMAL(10,8) NOT NULL,
    longitude DECIMAL(11,8) NOT NULL,
    radius_meters INT UNSIGNED DEFAULT 100,
    address TEXT,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ========== UTILISATEURS ==========
CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    role_id INT UNSIGNED NOT NULL,
    department_id INT UNSIGNED NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    phone VARCHAR(30),
    avatar VARCHAR(255),
    employee_number VARCHAR(50) UNIQUE,
    is_active TINYINT(1) DEFAULT 1,
    email_verified_at TIMESTAMP NULL,
    remember_token VARCHAR(100),
    remember_expires_at TIMESTAMP NULL,
    password_reset_token VARCHAR(100),
    password_reset_expires TIMESTAMP NULL,
    last_login_at TIMESTAMP NULL,
    last_login_ip VARCHAR(45),
    failed_login_attempts INT UNSIGNED DEFAULT 0,
    locked_until TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (role_id) REFERENCES roles(id),
    FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE SET NULL,
    INDEX idx_users_role (role_id),
    INDEX idx_users_department (department_id),
    INDEX idx_users_active (is_active)
) ENGINE=InnoDB;

ALTER TABLE departments ADD CONSTRAINT fk_dept_manager FOREIGN KEY (manager_id) REFERENCES users(id) ON DELETE SET NULL;

-- ========== EMPLOYÉS (profil étendu) ==========
DROP TABLE IF EXISTS employee_profiles;

CREATE TABLE employee_profiles (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL UNIQUE,
    date_of_birth DATE,
    gender ENUM('M','F','other') NULL,
    nationality VARCHAR(100),
    address TEXT,
    city VARCHAR(100),
    hire_date DATE NOT NULL,
    job_title VARCHAR(150),
    base_salary DECIMAL(12,2) DEFAULT 0,
    cnps_number VARCHAR(50),
    bank_name VARCHAR(100),
    bank_account VARCHAR(50),
    annual_leave_balance DECIMAL(5,2) DEFAULT 30,
    sick_leave_balance DECIMAL(5,2) DEFAULT 15,
    emergency_contact VARCHAR(255),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ========== SESSIONS & AUTH LOGS ==========
DROP TABLE IF EXISTS login_logs;
DROP TABLE IF EXISTS user_sessions;

CREATE TABLE user_sessions (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    session_token VARCHAR(128) NOT NULL UNIQUE,
    ip_address VARCHAR(45),
    user_agent TEXT,
    expires_at TIMESTAMP NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_session_token (session_token),
    INDEX idx_session_user (user_id)
) ENGINE=InnoDB;

CREATE TABLE login_logs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NULL,
    email VARCHAR(255),
    ip_address VARCHAR(45),
    user_agent TEXT,
    status ENUM('success','failed','locked','logout') NOT NULL,
    message VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_login_logs_user (user_id),
    INDEX idx_login_logs_date (created_at)
) ENGINE=InnoDB;

-- ========== QR CODES DYNAMIQUES ==========
DROP TABLE IF EXISTS qr_tokens;

CREATE TABLE qr_tokens (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    token VARCHAR(64) NOT NULL UNIQUE,
    user_id INT UNSIGNED NULL,
    zone_id INT UNSIGNED NULL,
    expires_at TIMESTAMP NOT NULL,
    used_at TIMESTAMP NULL,
    latitude DECIMAL(10,8),
    longitude DECIMAL(11,8),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_qr_token (token),
    INDEX idx_qr_expires (expires_at)
) ENGINE=InnoDB;

-- ========== PRÉSENCES ==========
DROP TABLE IF EXISTS attendance_records;
DROP TABLE IF EXISTS attendance_sessions;

CREATE TABLE attendance_sessions (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    work_date DATE NOT NULL,
    check_in DATETIME,
    check_out DATETIME,
    check_in_method ENUM('fingerprint','qr_code','gps','manual') DEFAULT 'manual',
    check_out_method ENUM('fingerprint','qr_code','gps','manual') NULL,
    check_in_lat DECIMAL(10,8),
    check_in_lng DECIMAL(11,8),
    check_out_lat DECIMAL(10,8),
    check_out_lng DECIMAL(11,8),
    total_minutes INT UNSIGNED DEFAULT 0,
    overtime_minutes INT UNSIGNED DEFAULT 0,
    is_late TINYINT(1) DEFAULT 0,
    late_minutes INT UNSIGNED DEFAULT 0,
    status ENUM('present','absent','half_day','holiday','leave') DEFAULT 'present',
    notes TEXT,
    validated_by INT UNSIGNED NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (validated_by) REFERENCES users(id) ON DELETE SET NULL,
    UNIQUE KEY uk_user_date (user_id, work_date),
    INDEX idx_attendance_date (work_date),
    INDEX idx_attendance_user (user_id)
) ENGINE=InnoDB;

CREATE TABLE attendance_records (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    session_id BIGINT UNSIGNED NOT NULL,
    user_id INT UNSIGNED NOT NULL,
    action ENUM('check_in','check_out','break_start','break_end') NOT NULL,
    recorded_at DATETIME NOT NULL,
    method ENUM('fingerprint','qr_code','gps','manual') NOT NULL,
    latitude DECIMAL(10,8),
    longitude DECIMAL(11,8),
    ip_address VARCHAR(45),
    device_info TEXT,
    FOREIGN KEY (session_id) REFERENCES attendance_sessions(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_records_session (session_id)
) ENGINE=InnoDB;

-- ========== TYPES CONGÉS ==========
DROP TABLE IF EXISTS leave_requests;
DROP TABLE IF EXISTS leave_types;

CREATE TABLE leave_types (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(50) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    is_paid TINYINT(1) DEFAULT 1,
    requires_proof TINYINT(1) DEFAULT 0,
    max_days_per_year DECIMAL(5,2),
    deducts_balance TINYINT(1) DEFAULT 1,
    color VARCHAR(7) DEFAULT '#3B82F6',
    is_active TINYINT(1) DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE leave_requests (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    leave_type_id INT UNSIGNED NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    days_count DECIMAL(5,2) NOT NULL,
    reason TEXT,
    proof_file VARCHAR(255),
    status ENUM('pending','manager_approved','manager_rejected','hr_approved','hr_rejected','cancelled') DEFAULT 'pending',
    manager_id INT UNSIGNED NULL,
    manager_comment TEXT,
    manager_action_at TIMESTAMP NULL,
    hr_id INT UNSIGNED NULL,
    hr_comment TEXT,
    hr_action_at TIMESTAMP NULL,
    pdf_generated TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (leave_type_id) REFERENCES leave_types(id),
    FOREIGN KEY (manager_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (hr_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_leave_user (user_id),
    INDEX idx_leave_status (status),
    INDEX idx_leave_dates (start_date, end_date)
) ENGINE=InnoDB;

-- ========== CONTRATS ==========
DROP TABLE IF EXISTS contracts;

CREATE TABLE contracts (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    contract_type ENUM('CDI','CDD','Stage','Consultant') NOT NULL,
    title VARCHAR(200),
    start_date DATE NOT NULL,
    end_date DATE NULL,
    salary DECIMAL(12,2),
    file_path VARCHAR(500),
    status ENUM('draft','active','expired','terminated','renewed') DEFAULT 'draft',
    signed_at TIMESTAMP NULL,
    renewal_of INT UNSIGNED NULL,
    alert_sent TINYINT(1) DEFAULT 0,
    notes TEXT,
    created_by INT UNSIGNED,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (renewal_of) REFERENCES contracts(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_contracts_user (user_id),
    INDEX idx_contracts_end (end_date),
    INDEX idx_contracts_status (status)
) ENGINE=InnoDB;

-- ========== DOCUMENTS ==========
DROP TABLE IF EXISTS documents;

CREATE TABLE documents (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    uploaded_by INT UNSIGNED NOT NULL,
    category ENUM('identity','diploma','contract','payslip','attestation','warning','other') NOT NULL,
    title VARCHAR(200) NOT NULL,
    file_path VARCHAR(500) NOT NULL,
    file_size INT UNSIGNED,
    mime_type VARCHAR(100),
    is_encrypted TINYINT(1) DEFAULT 0,
    access_roles JSON,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (uploaded_by) REFERENCES users(id),
    INDEX idx_documents_user (user_id)
) ENGINE=InnoDB;

-- ========== SALAIRES ==========
DROP TABLE IF EXISTS payroll_items;
DROP TABLE IF EXISTS payrolls;
DROP TABLE IF EXISTS salary_grades;

CREATE TABLE salary_grades (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    min_salary DECIMAL(12,2) NOT NULL,
    max_salary DECIMAL(12,2) NOT NULL,
    cnps_rate DECIMAL(5,4) DEFAULT 0.063,
    tax_rate DECIMAL(5,4) DEFAULT 0.10,
    description TEXT,
    is_active TINYINT(1) DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE payrolls (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    period_month TINYINT UNSIGNED NOT NULL,
    period_year SMALLINT UNSIGNED NOT NULL,
    base_salary DECIMAL(12,2) NOT NULL,
    overtime_amount DECIMAL(12,2) DEFAULT 0,
    bonuses DECIMAL(12,2) DEFAULT 0,
    deductions DECIMAL(12,2) DEFAULT 0,
    cnps_amount DECIMAL(12,2) DEFAULT 0,
    tax_amount DECIMAL(12,2) DEFAULT 0,
    gross_salary DECIMAL(12,2) NOT NULL,
    net_salary DECIMAL(12,2) NOT NULL,
    worked_days DECIMAL(5,2),
    overtime_hours DECIMAL(6,2) DEFAULT 0,
    status ENUM('draft','validated','paid','cancelled') DEFAULT 'draft',
    pdf_path VARCHAR(500),
    validated_by INT UNSIGNED NULL,
    validated_at TIMESTAMP NULL,
    paid_at TIMESTAMP NULL,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (validated_by) REFERENCES users(id) ON DELETE SET NULL,
    UNIQUE KEY uk_payroll_period (user_id, period_month, period_year),
    INDEX idx_payroll_period (period_year, period_month)
) ENGINE=InnoDB;

CREATE TABLE payroll_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    payroll_id INT UNSIGNED NOT NULL,
    item_type ENUM('bonus','deduction','allowance','overtime') NOT NULL,
    label VARCHAR(150) NOT NULL,
    amount DECIMAL(12,2) NOT NULL,
    FOREIGN KEY (payroll_id) REFERENCES payrolls(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ========== NOTIFICATIONS ==========
DROP TABLE IF EXISTS notifications;

CREATE TABLE notifications (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    type VARCHAR(50) NOT NULL,
    title VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    link VARCHAR(500),
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_notif_user (user_id),
    INDEX idx_notif_read (is_read)
) ENGINE=InnoDB;

-- ========== AUDIT & RATE LIMITING ==========
DROP TABLE IF EXISTS rate_limits;
DROP TABLE IF EXISTS audit_logs;

CREATE TABLE audit_logs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NULL,
    action VARCHAR(100) NOT NULL,
    entity_type VARCHAR(50),
    entity_id INT UNSIGNED,
    old_values JSON,
    new_values JSON,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_audit_user (user_id),
    INDEX idx_audit_action (action),
    INDEX idx_audit_date (created_at)
) ENGINE=InnoDB;

CREATE TABLE rate_limits (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    identifier VARCHAR(100) NOT NULL,
    endpoint VARCHAR(100) NOT NULL,
    attempts INT UNSIGNED DEFAULT 1,
    window_start TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uk_rate_limit (identifier, endpoint),
    INDEX idx_rate_window (window_start)
) ENGINE=InnoDB;

-- ========== API TOKENS ==========
DROP TABLE IF EXISTS api_tokens;

CREATE TABLE api_tokens (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    token_hash VARCHAR(64) NOT NULL UNIQUE,
    name VARCHAR(100),
    expires_at TIMESTAMP NULL,
    last_used_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

SET FOREIGN_KEY_CHECKS = 1;

-- ========== DONNÉES INITIALES ==========
INSERT INTO roles (slug, name, description, level) VALUES
('super_admin', 'Super Administrateur', 'Accès total au système', 100),
('admin_rh', 'Administrateur RH', 'Gestion RH complète', 80),
('manager', 'Manager', 'Gestion équipe', 50),
('employee', 'Employé', 'Accès personnel', 10);

INSERT INTO permissions (slug, name, module) VALUES
('users.view', 'Voir utilisateurs', 'users'),
('users.create', 'Créer utilisateurs', 'users'),
('users.edit', 'Modifier utilisateurs', 'users'),
('users.delete', 'Supprimer utilisateurs', 'users'),
('roles.manage', 'Gérer rôles', 'roles'),
('attendance.view_all', 'Voir toutes présences', 'attendance'),
('attendance.manage', 'Gérer présences', 'attendance'),
('leaves.view_all', 'Voir tous congés', 'leaves'),
('leaves.approve_hr', 'Valider congés RH', 'leaves'),
('leaves.approve_manager', 'Valider congés manager', 'leaves'),
('payroll.view_all', 'Voir toutes paies', 'payroll'),
('payroll.manage', 'Gérer paies', 'payroll'),
('contracts.manage', 'Gérer contrats', 'contracts'),
('documents.manage', 'Gérer documents', 'documents'),
('reports.export', 'Exporter rapports', 'reports'),
('settings.manage', 'Configuration système', 'settings'),
('logs.view', 'Voir logs', 'logs'),
('team.view', 'Voir équipe', 'team');

-- Super admin: toutes permissions
INSERT INTO role_permissions (role_id, permission_id)
SELECT 1, id FROM permissions;

-- Admin RH
INSERT INTO role_permissions (role_id, permission_id)
SELECT 2, id FROM permissions WHERE slug NOT IN ('roles.manage', 'settings.manage', 'logs.view');

INSERT INTO role_permissions (role_id, permission_id)
SELECT 2, id FROM permissions WHERE slug = 'logs.view';

-- Manager
INSERT INTO role_permissions (role_id, permission_id)
SELECT 3, id FROM permissions WHERE slug IN ('attendance.view_all', 'leaves.approve_manager', 'team.view', 'leaves.view_all');

-- Employee - minimal via app logic

INSERT INTO departments (name, code, description) VALUES
('Direction Générale', 'DG', 'Direction'),
('Ressources Humaines', 'RH', 'Service RH'),
('Informatique', 'IT', 'Département IT'),
('Commercial', 'COM', 'Ventes et marketing'),
('Finance', 'FIN', 'Comptabilité et finance');

INSERT INTO leave_types (slug, name, is_paid, requires_proof, max_days_per_year, deducts_balance, color) VALUES
('annual', 'Congé annuel payé', 1, 0, 30, 1, '#22C55E'),
('sick', 'Congé maladie', 1, 1, 15, 1, '#EF4444'),
('maternity', 'Congé maternité', 1, 1, 98, 0, '#EC4899'),
('paternity', 'Congé paternité', 1, 0, 10, 0, '#8B5CF6'),
('unpaid', 'Congé sans solde', 0, 0, NULL, 0, '#6B7280'),
('justified_absence', 'Absence justifiée', 0, 1, NULL, 0, '#F59E0B'),
('unjustified_absence', 'Absence non justifiée', 0, 0, NULL, 0, '#DC2626');

INSERT INTO system_settings (setting_key, setting_value, setting_type, description) VALUES
('company_name', 'WorkFlow RH SARL', 'string', 'Nom entreprise'),
('company_address', 'Abidjan, Côte d''Ivoire', 'string', 'Adresse'),
('company_logo', '/assets/images/logo.png', 'string', 'Logo'),
('work_start_time', '08:00', 'string', 'Heure début travail'),
('work_end_time', '17:00', 'string', 'Heure fin travail'),
('late_tolerance_minutes', '15', 'int', 'Tolérance retard (min)'),
('overtime_rate', '1.25', 'float', 'Taux heures sup'),
('qr_refresh_seconds', '60', 'int', 'Durée validité QR'),
('session_lifetime', '3600', 'int', 'Durée session (sec)'),
('cnps_rate', '0.063', 'float', 'Taux CNPS'),
('tax_rate', '0.10', 'float', 'Taux impôt'),
('currency', 'XOF', 'string', 'Devise'),
('smtp_enabled', '0', 'bool', 'Email activé');

INSERT INTO geofence_zones (name, latitude, longitude, radius_meters, address) VALUES
('Siège Principal', 5.3599517, -4.0082563, 150, 'Plateau, Abidjan');

INSERT INTO salary_grades (name, min_salary, max_salary, cnps_rate, tax_rate) VALUES
('Junior', 150000, 350000, 0.063, 0.08),
('Confirmé', 350001, 700000, 0.063, 0.10),
('Senior', 700001, 1500000, 0.063, 0.12),
('Direction', 1500001, 5000000, 0.063, 0.15);

-- Mot de passe initial : exécuter install.php pour définir Admin@2026
INSERT INTO users (role_id, department_id, email, password_hash, first_name, last_name, phone, employee_number, is_active) VALUES
(1, 1, 'superadmin@workflowrh.local', '$2y$12$19JUAeM8Ali5t/8Vir/SxuzxK2e3KIsCNPJSyhTG5t61F3UVQzBc.', 'Super', 'Admin', '+2250700000001', 'EMP001', 1),
(2, 2, 'admin.rh@workflowrh.local', '$2y$12$19JUAeM8Ali5t/8Vir/SxuzxK2e3KIsCNPJSyhTG5t61F3UVQzBc.', 'Marie', 'Koné', '+2250700000002', 'EMP002', 1),
(3, 4, 'manager@workflowrh.local', '$2y$12$19JUAeM8Ali5t/8Vir/SxuzxK2e3KIsCNPJSyhTG5t61F3UVQzBc.', 'Kouassi', 'Traoré', '+2250700000003', 'EMP003', 1),
(4, 4, 'employe@workflowrh.local', '$2y$12$19JUAeM8Ali5t/8Vir/SxuzxK2e3KIsCNPJSyhTG5t61F3UVQzBc.', 'Awa', 'Diallo', '+2250700000004', 'EMP004', 1);

UPDATE departments SET manager_id = 3 WHERE id = 4;

UPDATE users SET password_hash = '$2y$12$GQODHN.BN5J6y3Tr/8X84eb.r0//v9eoHNevUMGqEjiCYQJ4ch2j6' WHERE id IN (1,2,3,4);

INSERT INTO employee_profiles (user_id, hire_date, job_title, base_salary, annual_leave_balance, sick_leave_balance, address, city) VALUES
(1, '2020-01-15', 'Directeur Technique', 2500000, 30, 15, 'Cocody', 'Abidjan'),
(2, '2021-03-01', 'Responsable RH', 1200000, 28, 14, 'Plateau', 'Abidjan'),
(3, '2022-06-15', 'Chef Commercial', 900000, 25, 12, 'Marcory', 'Abidjan'),
(4, '2023-09-01', 'Commercial Junior', 450000, 22, 10, 'Yopougon', 'Abidjan');

INSERT INTO contracts (user_id, contract_type, title, start_date, end_date, salary, status, created_by) VALUES
(4, 'CDD', 'Contrat Commercial CDD', '2023-09-01', '2025-12-31', 450000, 'active', 2),
(3, 'CDI', 'Contrat CDI Chef Commercial', '2022-06-15', NULL, 900000, 'active', 2),
(2, 'CDI', 'Contrat CDI RH', '2021-03-01', NULL, 1200000, 'active', 1);

INSERT INTO attendance_sessions (user_id, work_date, check_in, check_out, check_in_method, check_out_method, total_minutes, overtime_minutes, is_late, late_minutes, status) VALUES
(4, CURDATE(), CONCAT(CURDATE(), ' 08:12:00'), NULL, 'gps', NULL, 0, 0, 0, 0, 'present'),
(3, CURDATE(), CONCAT(CURDATE(), ' 08:28:00'), NULL, 'qr_code', NULL, 0, 0, 1, 13, 'present'),
(2, DATE_SUB(CURDATE(), INTERVAL 1 DAY), CONCAT(DATE_SUB(CURDATE(), INTERVAL 1 DAY), ' 07:55:00'), CONCAT(DATE_SUB(CURDATE(), INTERVAL 1 DAY), ' 17:20:00'), 'gps', 'gps', 565, 85, 0, 0, 'present');

INSERT INTO leave_requests (user_id, leave_type_id, start_date, end_date, days_count, reason, status, manager_id, hr_id) VALUES
(4, 1, DATE_ADD(CURDATE(), INTERVAL 7 DAY), DATE_ADD(CURDATE(), INTERVAL 10 DAY), 4, 'Repos annuel familial', 'pending', 3, NULL),
(3, 2, DATE_SUB(CURDATE(), INTERVAL 12 DAY), DATE_SUB(CURDATE(), INTERVAL 10 DAY), 3, 'Repos médical', 'hr_approved', NULL, 2);

INSERT INTO payrolls (user_id, period_month, period_year, base_salary, overtime_amount, bonuses, deductions, cnps_amount, tax_amount, gross_salary, net_salary, worked_days, overtime_hours, status, validated_by, validated_at) VALUES
(4, MONTH(CURDATE()), YEAR(CURDATE()), 450000, 25000, 50000, 10000, 33075, 52500, 525000, 429425, 22, 10, 'validated', 2, NOW()),
(3, MONTH(CURDATE()), YEAR(CURDATE()), 900000, 30000, 75000, 0, 63315, 100500, 1005000, 841185, 22, 8, 'draft', NULL, NULL);

INSERT INTO notifications (user_id, type, title, message, link) VALUES
(3, 'leave', 'Nouvelle demande de congé', 'Awa Diallo attend votre validation manager.', 'manager/leaves.php'),
(4, 'payroll', 'Fiche de paie disponible', 'Votre fiche du mois courant est prête.', 'employee/payroll.php'),
(2, 'contract', 'Contrat à surveiller', 'Un CDD expire bientôt.', 'admin/contracts.php');

-- Triggers
DELIMITER //
CREATE TRIGGER tr_leave_days_before_insert
BEFORE INSERT ON leave_requests
FOR EACH ROW
BEGIN
    SET NEW.days_count = DATEDIFF(NEW.end_date, NEW.start_date) + 1;
END//

CREATE TRIGGER tr_attendance_calc_on_checkout
BEFORE UPDATE ON attendance_sessions
FOR EACH ROW
BEGIN
    IF NEW.check_out IS NOT NULL AND OLD.check_out IS NULL AND NEW.check_in IS NOT NULL THEN
        SET NEW.total_minutes = TIMESTAMPDIFF(MINUTE, NEW.check_in, NEW.check_out);
    END IF;
END//

CREATE TRIGGER tr_contract_expiry_alert
BEFORE UPDATE ON contracts
FOR EACH ROW
BEGIN
    IF NEW.end_date IS NOT NULL AND NEW.end_date <= DATE_ADD(CURDATE(), INTERVAL 30 DAY) AND NEW.status = 'active' THEN
        SET NEW.alert_sent = 0;
    END IF;
END//
DELIMITER ;
