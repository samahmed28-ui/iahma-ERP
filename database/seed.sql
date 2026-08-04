-- LCO Management System - Seed Data
SET NAMES utf8mb4;

-- Roles
INSERT INTO roles (id, name, slug, description, is_system, is_active) VALUES
(1, 'Super Admin', 'super_admin', 'Full system access', 1, 1),
(2, 'Admin', 'admin', 'Administrative access without system-critical deletes', 1, 1),
(3, 'Data Entry User', 'data_entry', 'Can add and edit assigned LCO records', 1, 1),
(4, 'Viewer', 'viewer', 'Read-only access', 1, 1);

-- Permissions
INSERT INTO permissions (id, name, slug, module, description) VALUES
(1, 'View Dashboard', 'dashboard.view', 'dashboard', 'Access dashboard'),
(2, 'View LCOs', 'lco.view', 'lco', 'View LCO records'),
(3, 'Create LCO', 'lco.create', 'lco', 'Create LCO records'),
(4, 'Edit LCO', 'lco.edit', 'lco', 'Edit LCO records'),
(5, 'Delete LCO', 'lco.delete', 'lco', 'Soft delete LCO records'),
(6, 'Restore LCO', 'lco.restore', 'lco', 'Restore archived LCO records'),
(7, 'Permanent Delete LCO', 'lco.purge', 'lco', 'Permanently delete LCO records'),
(8, 'Change LCO Status', 'lco.status', 'lco', 'Change LCO status'),
(9, 'View Sensitive Data', 'lco.sensitive', 'lco', 'View PAN, bank, Aadhaar fields'),
(10, 'Manage Service Areas', 'service_area.manage', 'service_area', 'Manage service areas'),
(11, 'Manage Services', 'service.manage', 'service', 'Manage services master'),
(12, 'Upload Documents', 'document.upload', 'document', 'Upload LCO documents'),
(13, 'Verify Documents', 'document.verify', 'document', 'Verify LCO documents'),
(14, 'Delete Documents', 'document.delete', 'document', 'Delete LCO documents'),
(15, 'Manage Notes', 'note.manage', 'note', 'Add interaction notes'),
(16, 'Manage Follow-ups', 'followup.manage', 'followup', 'Manage follow-ups'),
(17, 'View Reports', 'report.view', 'report', 'View reports'),
(18, 'Export Data', 'export.run', 'export', 'Export data'),
(19, 'Import Data', 'import.run', 'import', 'Import CSV data'),
(20, 'Manage Users', 'user.manage', 'user', 'Manage application users'),
(21, 'Manage Roles', 'role.manage', 'role', 'Manage roles and permissions'),
(22, 'Manage Masters', 'master.manage', 'master', 'Manage master data'),
(23, 'View Audit Logs', 'audit.view', 'audit', 'View activity logs'),
(24, 'Manage Settings', 'settings.manage', 'settings', 'Change application settings'),
(25, 'Manage Backups', 'backup.manage', 'backup', 'Create and download backups'),
(26, 'Restore Backups', 'backup.restore', 'backup', 'Restore database backups');

-- Super Admin: all permissions
INSERT INTO role_permissions (role_id, permission_id)
SELECT 1, id FROM permissions;

-- Admin permissions
INSERT INTO role_permissions (role_id, permission_id)
SELECT 2, id FROM permissions WHERE slug NOT IN ('lco.purge', 'backup.restore', 'role.manage');

-- Data Entry permissions
INSERT INTO role_permissions (role_id, permission_id)
SELECT 3, id FROM permissions WHERE slug IN (
    'dashboard.view','lco.view','lco.create','lco.edit','lco.status',
    'service_area.manage','document.upload','note.manage','followup.manage'
);

-- Viewer permissions
INSERT INTO role_permissions (role_id, permission_id)
SELECT 4, id FROM permissions WHERE slug IN ('dashboard.view','lco.view','report.view');

-- Business types
INSERT INTO business_types (name, sort_order) VALUES
('Proprietorship', 1), ('Partnership', 2), ('LLP', 3), ('Private Limited', 4),
('Public Limited', 5), ('Society', 6), ('Individual', 7), ('Other', 8);

-- Area types
INSERT INTO area_types (name, sort_order) VALUES
('Colony', 1), ('Locality', 2), ('Ward', 3), ('Village', 4), ('Panchayat', 5),
('Block', 6), ('Town', 7), ('City zone', 8), ('District zone', 9), ('Other', 10);

-- LCO statuses
INSERT INTO lco_statuses (name, slug, color, sort_order) VALUES
('Lead', 'lead', '#6c757d', 1),
('Contacted', 'contacted', '#0dcaf0', 2),
('Verification Pending', 'verification_pending', '#ffc107', 3),
('Active', 'active', '#198754', 4),
('Temporarily Inactive', 'temporarily_inactive', '#fd7e14', 5),
('Suspended', 'suspended', '#dc3545', 6),
('Closed', 'closed', '#343a40', 7),
('Blacklisted', 'blacklisted', '#212529', 8);

-- Follow-up types
INSERT INTO followup_types (name, sort_order) VALUES
('Call', 1), ('WhatsApp', 2), ('Email', 3), ('Meeting', 4),
('Site visit', 5), ('Complaint', 6), ('Other', 7);

-- Document categories
INSERT INTO document_categories (name, slug, is_sensitive, requires_expiry, sort_order) VALUES
('Owner photograph', 'owner_photo', 0, 0, 1),
('Company logo', 'company_logo', 0, 0, 2),
('PAN card', 'pan_card', 1, 0, 3),
('Aadhaar card', 'aadhaar_card', 1, 0, 4),
('GST certificate', 'gst_certificate', 1, 1, 5),
('UDYAM certificate', 'udyam_certificate', 0, 1, 6),
('LCO registration', 'lco_registration', 0, 1, 7),
('Postal registration', 'postal_registration', 0, 1, 8),
('Licence', 'licence', 0, 1, 9),
('Address proof', 'address_proof', 0, 0, 10),
('Cancelled cheque', 'cancelled_cheque', 1, 0, 11),
('Agreement', 'agreement', 0, 1, 12),
('Authorization letter', 'authorization_letter', 0, 1, 13),
('Network diagram', 'network_diagram', 0, 0, 14),
('Other', 'other', 0, 0, 15);

-- Services
INSERT INTO services (name, category, description) VALUES
('Digital cable TV', 'Cable TV', 'Digital cable television service'),
('Analogue cable TV', 'Cable TV', 'Analogue cable television service'),
('Broadband internet', 'Internet', 'Broadband internet service'),
('Fibre-to-the-home', 'Internet', 'FTTH broadband service'),
('Leased line', 'Internet', 'Dedicated leased line connectivity'),
('IPTV', 'Cable TV', 'Internet Protocol Television'),
('OTT package', 'Value Added', 'Over-the-top content packages'),
('CCTV connectivity', 'Enterprise', 'CCTV network connectivity'),
('Enterprise internet', 'Enterprise', 'Enterprise-grade internet'),
('Public Wi-Fi', 'Internet', 'Public Wi-Fi hotspot service'),
('Other', 'Other', 'Other services');

-- Indian States and Union Territories
INSERT INTO states (name, code, is_ut) VALUES
('Andhra Pradesh', 'AP', 0),
('Arunachal Pradesh', 'AR', 0),
('Assam', 'AS', 0),
('Bihar', 'BR', 0),
('Chhattisgarh', 'CG', 0),
('Goa', 'GA', 0),
('Gujarat', 'GJ', 0),
('Haryana', 'HR', 0),
('Himachal Pradesh', 'HP', 0),
('Jharkhand', 'JH', 0),
('Karnataka', 'KA', 0),
('Kerala', 'KL', 0),
('Madhya Pradesh', 'MP', 0),
('Maharashtra', 'MH', 0),
('Manipur', 'MN', 0),
('Meghalaya', 'ML', 0),
('Mizoram', 'MZ', 0),
('Nagaland', 'NL', 0),
('Odisha', 'OD', 0),
('Punjab', 'PB', 0),
('Rajasthan', 'RJ', 0),
('Sikkim', 'SK', 0),
('Tamil Nadu', 'TN', 0),
('Telangana', 'TS', 0),
('Tripura', 'TR', 0),
('Uttar Pradesh', 'UP', 0),
('Uttarakhand', 'UK', 0),
('West Bengal', 'WB', 0),
('Andaman and Nicobar Islands', 'AN', 1),
('Chandigarh', 'CH', 1),
('Dadra and Nagar Haveli and Daman and Diu', 'DN', 1),
('Delhi', 'DL', 1),
('Jammu and Kashmir', 'JK', 1),
('Ladakh', 'LA', 1),
('Lakshadweep', 'LD', 1),
('Puducherry', 'PY', 1);

-- Sample districts for demo (major states)
INSERT INTO districts (state_id, name)
SELECT id, 'Lucknow' FROM states WHERE code='UP'
UNION ALL SELECT id, 'Kanpur Nagar' FROM states WHERE code='UP'
UNION ALL SELECT id, 'Varanasi' FROM states WHERE code='UP'
UNION ALL SELECT id, 'Agra' FROM states WHERE code='UP'
UNION ALL SELECT id, 'Ghaziabad' FROM states WHERE code='UP'
UNION ALL SELECT id, 'Mumbai' FROM states WHERE code='MH'
UNION ALL SELECT id, 'Pune' FROM states WHERE code='MH'
UNION ALL SELECT id, 'Nagpur' FROM states WHERE code='MH'
UNION ALL SELECT id, 'Nashik' FROM states WHERE code='MH'
UNION ALL SELECT id, 'Jaipur' FROM states WHERE code='RJ'
UNION ALL SELECT id, 'Jodhpur' FROM states WHERE code='RJ'
UNION ALL SELECT id, 'Udaipur' FROM states WHERE code='RJ'
UNION ALL SELECT id, 'Bengaluru Urban' FROM states WHERE code='KA'
UNION ALL SELECT id, 'Mysuru' FROM states WHERE code='KA'
UNION ALL SELECT id, 'Chennai' FROM states WHERE code='TN'
UNION ALL SELECT id, 'Coimbatore' FROM states WHERE code='TN'
UNION ALL SELECT id, 'New Delhi' FROM states WHERE code='DL'
UNION ALL SELECT id, 'South Delhi' FROM states WHERE code='DL'
UNION ALL SELECT id, 'Ahmedabad' FROM states WHERE code='GJ'
UNION ALL SELECT id, 'Surat' FROM states WHERE code='GJ'
UNION ALL SELECT id, 'Patna' FROM states WHERE code='BR'
UNION ALL SELECT id, 'Gaya' FROM states WHERE code='BR'
UNION ALL SELECT id, 'Kolkata' FROM states WHERE code='WB'
UNION ALL SELECT id, 'Howrah' FROM states WHERE code='WB'
UNION ALL SELECT id, 'Hyderabad' FROM states WHERE code='TS'
UNION ALL SELECT id, 'Warangal' FROM states WHERE code='TS';

-- Sample cities
INSERT INTO cities (district_id, name)
SELECT d.id, d.name FROM districts d;

-- Sample PIN codes
INSERT INTO pincodes (pincode, city_id, district_id, state_id, locality)
SELECT '226001', c.id, d.id, d.state_id, 'Hazratganj'
FROM cities c JOIN districts d ON c.district_id = d.id WHERE d.name = 'Lucknow' LIMIT 1;

INSERT INTO pincodes (pincode, city_id, district_id, state_id, locality)
SELECT '400001', c.id, d.id, d.state_id, 'Fort'
FROM cities c JOIN districts d ON c.district_id = d.id WHERE d.name = 'Mumbai' LIMIT 1;

INSERT INTO pincodes (pincode, city_id, district_id, state_id, locality)
SELECT '302001', c.id, d.id, d.state_id, 'Bani Park'
FROM cities c JOIN districts d ON c.district_id = d.id WHERE d.name = 'Jaipur' LIMIT 1;

INSERT INTO pincodes (pincode, city_id, district_id, state_id, locality)
SELECT '560001', c.id, d.id, d.state_id, 'Cubbon Park'
FROM cities c JOIN districts d ON c.district_id = d.id WHERE d.name = 'Bengaluru Urban' LIMIT 1;

INSERT INTO pincodes (pincode, city_id, district_id, state_id, locality)
SELECT '110001', c.id, d.id, d.state_id, 'Connaught Place'
FROM cities c JOIN districts d ON c.district_id = d.id WHERE d.name = 'New Delhi' LIMIT 1;

-- Sample MSO / ISP
INSERT INTO mso_companies (name, code, contact_person, mobile) VALUES
('Demo MSO Cable Network', 'MSO-DEMO', 'Demo Contact', '9999900001'),
('Sample Digital MSO', 'MSO-SMP', 'Sample Manager', '9999900002');

INSERT INTO isp_companies (name, code, contact_person, mobile) VALUES
('Demo Fibre ISP', 'ISP-DEMO', 'ISP Contact', '9999900011'),
('Sample Broadband ISP', 'ISP-SMP', 'BB Manager', '9999900012');

-- Application settings
INSERT INTO application_settings (setting_key, setting_value, setting_group) VALUES
('app_name', 'LCO Management System', 'general'),
('company_name', 'Your Organization', 'general'),
('company_address', '', 'general'),
('company_phone', '', 'general'),
('company_email', '', 'general'),
('app_logo', '', 'general'),
('date_format', 'd-m-Y', 'general'),
('timezone', 'Asia/Kolkata', 'general'),
('lco_code_prefix', 'LCO', 'lco'),
('lco_code_year_format', 'Y', 'lco'),
('records_per_page', '25', 'general'),
('upload_max_size_mb', '5', 'uploads'),
('document_expiry_alert_days', '7,15,30,60,90', 'documents'),
('session_timeout_minutes', '120', 'security'),
('enable_registration_fields', '1', 'features'),
('enable_subscriber_fields', '1', 'features'),
('enable_bank_fields', '1', 'features'),
('viewer_can_export', '0', 'security'),
('app_version', '1.0.0', 'general');
