-- ========================================================
-- 1. DATABASE CREATION
-- ========================================================

DROP DATABASE IF EXISTS asset_management_system;
CREATE DATABASE IF NOT EXISTS asset_management_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE asset_management_system;

-- ========================================================
-- 2. TABLE CREATION
-- ========================================================

-- Table: users
-- Purpose: Stores login credentials, roles, and account status.
-- Security: Passwords are stored using BCRYPT hash (compatible with PHP password_hash).

CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL, -- Hashed Password
    department VARCHAR(50) NOT NULL,
    access_level ENUM('Admin', 'Staff', 'View-Only', 'Department Head') NOT NULL DEFAULT 'Staff',
    status ENUM('Active', 'Pending', 'Rejected', 'Approved') NOT NULL DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: assets
-- Purpose: Stores inventory items tracked by the organization.

CREATE TABLE assets (
    asset_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    serial_number VARCHAR(100) NOT NULL UNIQUE,
    category VARCHAR(50) NOT NULL,
    department VARCHAR(50) NOT NULL,
    status ENUM('Active', 'In Repair', 'Retired', 'Lost', 'Stolen') NOT NULL DEFAULT 'Active',
    purchase_date DATE,
    price_npr DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    quantity INT NOT NULL DEFAULT 1 CHECK (quantity >= 0),
    image_path VARCHAR(255) DEFAULT NULL,
    location VARCHAR(100) DEFAULT NULL,
    assigned_to VARCHAR(100) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ========================================================
-- 3. DEMO DATA INSERTION (ORIGINAL ASSETS & USERS)
-- ========================================================

-- Users (Mapping passwords to admin123 and user123 for simplicity)
-- Password 'admin123' -> $2y$10$By3kW2e9X6wWBGZXthN/d.HOSfaNJ8JaUZG6r5jkj/ATjmR22oyAy
-- Password 'user123'  -> $2y$10$LxgRfeebebrlDGF2ZOSm7eCmnrfjoiEP6KwXyDf4AxB7JjjSveTES

INSERT INTO users (user_id, username, password, full_name, email, department, access_level, status) VALUES 
(1, 'admin', '$2y$10$By3kW2e9X6wWBGZXthN/d.HOSfaNJ8JaUZG6r5jkj/ATjmR22oyAy', 'System Administrator', 'admin@ams.local', 'IT', 'Admin', 'Approved'),
(2, 'hruser', '$2y$10$LxgRfeebebrlDGF2ZOSm7eCmnrfjoiEP6KwXyDf4AxB7JjjSveTES', 'Sarah Johnson', 'sarah.hr@ams.local', 'HR', 'Department Head', 'Approved'),
(3, 'david_it', '$2y$10$LxgRfeebebrlDGF2ZOSm7eCmnrfjoiEP6KwXyDf4AxB7JjjSveTES', 'David Martinez', 'david.it@ams.local', 'IT', 'Department Head', 'Approved'),
(4, 'patricia_fin', '$2y$10$LxgRfeebebrlDGF2ZOSm7eCmnrfjoiEP6KwXyDf4AxB7JjjSveTES', 'Patricia Brown', 'patricia.fin@ams.local', 'Finance', 'Department Head', 'Approved'),
(5, 'mike_hr', '$2y$10$LxgRfeebebrlDGF2ZOSm7eCmnrfjoiEP6KwXyDf4AxB7JjjSveTES', 'Michael Chen', 'mike.chen@ams.local', 'HR', 'Staff', 'Approved'),
(6, 'emma_it', '$2y$10$LxgRfeebebrlDGF2ZOSm7eCmnrfjoiEP6KwXyDf4AxB7JjjSveTES', 'Emma Williams', 'emma.w@ams.local', 'IT', 'Staff', 'Approved'),
(7, 'robert_fin', '$2y$10$LxgRfeebebrlDGF2ZOSm7eCmnrfjoiEP6KwXyDf4AxB7JjjSveTES', 'Robert Davis', 'robert.d@ams.local', 'Finance', 'Staff', 'Approved'),
(8, 'james_it', '$2y$10$LxgRfeebebrlDGF2ZOSm7eCmnrfjoiEP6KwXyDf4AxB7JjjSveTES', 'James Taylor', 'james.t@ams.local', 'IT', 'Staff', 'Approved'),
(9, 'new_user', '$2y$10$LxgRfeebebrlDGF2ZOSm7eCmnrfjoiEP6KwXyDf4AxB7JjjSveTES', 'New Employee', 'new@ams.local', 'IT', 'Staff', 'Pending'),
(10, 'rejected_user', '$2y$10$LxgRfeebebrlDGF2ZOSm7eCmnrfjoiEP6KwXyDf4AxB7JjjSveTES', 'Bad Actor', 'fake@ams.local', 'IT', 'Staff', 'Rejected');

-- Assets (25 Items distributed strictly to IT, HR, Finance)
INSERT INTO assets (asset_id, name, description, serial_number, category, department, status, purchase_date, price_npr, quantity, location, assigned_to, image_path) VALUES 

-- 1. Cisco Switch (Networking - IT)
(1, 'Cisco Catalyst 48-Port Switch', 'Managed Gigabit Switch, PoE+', 'NET-SW-001', 'Electronics', 'IT', 'Active', '2023-01-10', 120000.00, 1, 'Server Room A', NULL, 'assets/img/Cisco Switch 48-Port.png'),

-- 2. Custom PCs (Workstations - IT)
(2, 'Dev Workstation - Alpha', 'Ryzen 9, RTX 4090, 64GB RAM', 'WS-IT-001', 'Electronics', 'IT', 'Active', '2024-01-15', 350000.00, 1, 'Dev Lab', 'Emma Williams', 'assets/img/Custom Gaming PC.png'),
(3, 'Design Workstation - Beta', 'Ryzen 9, RTX 4090, 64GB RAM', 'WS-IT-002', 'Electronics', 'IT', 'Active', '2024-01-15', 350000.00, 1, 'Design Studio', 'David Martinez', 'assets/img/Custom Gaming PC.png'),
(4, 'Video Editing Rig', 'Ryzen 9, RTX 4090, 128GB RAM', 'WS-IT-003', 'Electronics', 'IT', 'Active', '2024-01-20', 380000.00, 1, 'Media Room', 'James Taylor', 'assets/img/Custom Gaming PC.png'),

-- 3. Office Desktops (Standard PCs - All Depts)
(5, 'Reception PC', 'Dell OptiPlex, i5, 16GB RAM', 'PC-IT-004', 'Electronics', 'IT', 'Active', '2023-06-10', 75000.00, 1, 'Front Desk', 'Admin', 'assets/img/Dell OptiPlex Desktop.png'),
(6, 'HR Staff PC', 'Dell OptiPlex, i5, 16GB RAM', 'PC-HR-002', 'Electronics', 'HR', 'Active', '2023-06-10', 75000.00, 1, 'HR Office', 'Mike Chen', 'assets/img/Dell OptiPlex Desktop.png'),
(7, 'Finance Staff PC', 'Dell OptiPlex, i5, 16GB RAM', 'PC-FIN-003', 'Electronics', 'Finance', 'Active', '2023-06-10', 75000.00, 1, 'Finance Office', 'Robert Davis', 'assets/img/Dell OptiPlex Desktop.png'),

-- 4. Servers (Modern - IT)
(8, 'Primary Domain Controller', 'Dell PowerEdge R750, Dual Xeon', 'SRV-PDC-001', 'Electronics', 'IT', 'Active', '2023-11-01', 550000.00, 1, 'Server Room Rack 1', NULL, 'assets/img/Dell PowerEdge Server.png'),
(9, 'Rackmount Storage Server', 'High capacity storage server, 100TB', 'SRV-STO-001', 'Electronics', 'IT', 'Active', '2024-02-01', 500000.00, 1, 'Server Room A', NULL, 'assets/img/real_server.png.png'),

-- 5. Furniture (Desks - HR and Finance)
(10, 'Executive Desk (HR Head)', 'Mahogany L-Shape Desk', 'FUR-HR-001', 'Furniture', 'HR', 'Active', '2022-05-15', 120000.00, 1, 'HR Manager Office', 'Sarah Johnson', 'assets/img/Executive Desk.png'),
(11, 'Executive Desk (Fin Head)', 'Mahogany L-Shape Desk', 'FUR-FIN-001', 'Furniture', 'Finance', 'Active', '2022-05-15', 120000.00, 1, 'Finance Office', 'Patricia Brown', 'assets/img/Executive Desk.png'),

-- 6. Furniture (Cabinets - HR and Finance)
(12, 'Lateral Filing Cabinet', 'Wide storage for HR records', 'FUR-HR-002', 'Furniture', 'HR', 'Active', '2022-03-10', 45000.00, 1, 'HR Office', NULL, 'assets/img/Filing Cabinet (2).png'),
(13, 'Vertical Filing Cabinet', 'Standard 4-drawer cabinet', 'FUR-FIN-002', 'Furniture', 'Finance', 'Active', '2022-03-10', 35000.00, 1, 'Finance Office', NULL, 'assets/img/Filing Cabinet.png'),

-- 7. Printers (Finance and IT)
(14, 'Logistics Label Printer', 'Zebra ZD421 Thermal', 'PRN-FIN-001', 'Electronics', 'Finance', 'Active', '2023-09-01', 42000.00, 1, 'Warehouse Desk', 'Robert Davis', 'assets/img/Label Printer.png'),
(15, 'IT Asset Tag Printer', 'Zebra ZD421 Thermal', 'PRN-IT-001', 'Electronics', 'IT', 'Active', '2023-09-01', 42000.00, 1, 'IT Lab', 'David Martinez', 'assets/img/Label Printer.png'),

-- 8. Legacy Tech (IT)
(16, 'Legacy Archive Server', 'Retired Dell PowerEdge 2950', 'SRV-OLD-001', 'Electronics', 'IT', 'Retired', '2015-06-01', 15000.00, 1, 'Basement Storage', NULL, 'assets/img/Old Server Dell.png'),

-- 9. Calculators (Finance)
(17, 'Finance Canon Calculator', 'Heavy Duty Printing Calculator', 'EQP-CALC-001', 'Electronics', 'Finance', 'Active', '2023-02-15', 15000.00, 1, 'Finance Desk', 'Patricia Brown', 'assets/img/Printing Calculator.png'),

-- 10. Networking (WiFi - IT)
(18, 'Lobby Access Point', 'Ubiquiti UniFi 6 Pro', 'NET-AP-101', 'Electronics', 'IT', 'Active', '2024-02-01', 25000.00, 1, 'Lobby Ceiling', NULL, 'assets/img/Ubiquiti WiFi AP.png'),
(19, 'Cafeteria Access Point', 'Ubiquiti UniFi 6 Pro', 'NET-AP-102', 'Electronics', 'IT', 'Active', '2024-02-01', 25000.00, 1, 'Cafeteria', NULL, 'assets/img/Ubiquiti WiFi AP.png'),

-- 11. Peripherals (IT and Finance)
(20, 'Mechanical Keyboard', 'RGB Mechanical Keyboard Blue Switch', 'PER-KB-001', 'Electronics', 'IT', 'Active', '2023-12-01', 8500.00, 5, 'IT Lab', NULL, 'assets/img/real_keyboard.png.png'),
(21, 'Dell 27 Monitor', '4K IPS Monitor', 'PER-MON-001', 'Electronics', 'IT', 'Active', '2023-11-20', 45000.00, 2, 'Design Studio', 'David Martinez', 'assets/img/real_monitor.png.png'),
(22, 'Dell 27 Monitor (Secondary)', '4K IPS Monitor', 'PER-MON-002', 'Electronics', 'IT', 'Active', '2023-11-20', 45000.00, 1, 'IT Lab', 'David Martinez', 'assets/img/real_monitor.png.png'),

-- 12. Office Equipment (HR and Finance)
(23, 'Conference Projector', 'Epson 4K Laser Projector', 'EQP-PROJ-001', 'Electronics', 'HR', 'Active', '2023-05-01', 180000.00, 1, 'Conference Room', NULL, 'assets/img/real_projector.png.png'),
(24, 'Fireproof Safe', 'Heavy Duty Security Safe', 'EQP-SAFE-001', 'Electronics', 'Finance', 'Active', '2022-01-01', 65000.00, 1, 'Finance Office', 'Patricia Brown', 'assets/img/real_safe.png.png'),
(25, 'Confidential Shredder', 'Cross Cut Paper Shredder', 'EQP-SHRED-001', 'Electronics', 'HR', 'Active', '2023-03-01', 22000.00, 1, 'HR Office', NULL, 'assets/img/real_shredder.png.png');

-- ========================================================
-- END OF SCRIPT
-- ========================================================
