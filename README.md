# 🏢 ASSET MANAGEMENT SYSTEM (AMS) 2.0
## *Enterprise-Grade Inventory Solutions for Modern Organizations*

---

## 📌 Project Overview
The **Asset Management System (AMS)** is a robust, secure, and user-centric web application designed to track and manage organizational assets. Built with a focus on **Role-Based Access Control (RBAC)** and data integrity, it allows departments (IT, HR, Finance) to maintain their own inventory while providing administrators with a global overview of the organization's resources.

## 🔑 Login Credentials (Demo)

| Role | Username | Password | Access Level |
| :--- | :--- | :--- | :--- |
| **Administrator** | `admin` | `admin123` | Global Access |



---

## ✨ What It Can Do (Core Features)

### 1. Unified Dashboard
- **Real-time Metrics:** Instantly view total assets, value of inventory, and low-stock alerts.
- **Visual Insights:** Dynamic count updates for active, repaired, and retired items.

### 2. Intelligent Inventory Management
- **Full CRUD Support:** Create, Read, Update, and Delete assets with ease.
- **Stock Status Toggle:** Simple "In Stock" and "Out of Stock" controls for rapid updates.
- **Image Integration:** Upload and maintain visual records of every asset.
- **Department Isolation:** Staff members only see assets belonging to their specific department.

### 3. Advanced Search & Visibility
- **Live Search:** Instant filtering of assets by name, category, or serial number.
- **Multi-Criteria Filtering:** Narrow down items by price range, department, and current status.
- **Global Visibility (Admin):** Admins can monitor assets across the entire organization.

### 4. Admin Command Center
- **User Management:** Approve, reject, or modify user account statuses.
- **System Audit:** Monitor who has access and control the organizational structure.

---

## 🌐 Scopes of the Website

### **Educational Scope**
This project demonstrates the practical application of:
- **Relational Database Design:** Normalization and complex queries.
- **Security Engineering:** Implementing industry-standard protections (CSRF, XSS, SQLi).
- **UI/UX Design:** Creating a premium, "Soft-Dark" executive interface based on modern dashboard aesthetics.

### **Organizational Scope**
- **SME Readiness:** Perfect for small to medium enterprises needing a centralized tool.
- **Scalability:** The modular PHP structure allows for easy addition of new departments or asset types.

### **Limitations & Future Scopes**
- **Current Limitation:** Single-photo support for assets.
- **Future Scope:** Implementation of QR code/Barcode scanning for rapid check-ins.
- **Future Scope:** Automated email alerts for warranty expirations or repair deadlines.

---

## 📂 System Architecture (Folder Structure)

```text
/assets-management-system-2.0
├── admin/                  # Admin-only panels (User approval, global stats)
├── assets/                 # Asset CRUD operations (Add, Edit, List, Delete)
│   ├── uploads/            # Secure storage for asset images
│   └── img/                # Static UI images and logos
├── config/                 # Core system configuration
│   ├── db.php              # PDO Database connection
│   └── security.php        # CSRF tokens, Session guards, Authentication logic
├── css/                    # Custom styling (Premium Sidebar + Dashboard)
├── includes/               # Reusable components
│   ├── header.php          # Global sidebar navigation
│   ├── footer.php          # System copyright and script inclusions
│   └── functions.php       # Global helper functions (Currency formatting, status checks)
├── search/                 # Advanced searching and AJAX autocomplete
├── database.sql            # Full database deployment script (Tables + Seed Data)
└── index.php               # Login portal / Entry point
```

---

## 🛠️ Step-by-Step: How to Use the Website

### **1. Setting Up (Deployment)**
1.  **Server:** Upload the folder to a PHP-enabled server (XAMPP/MAMP).
2.  **Database:** Import `database.sql` into phpMyAdmin. It creates the database and populates it with realistic demo data.
3.  **Config:** Update `config/db.php` with your database credentials.

### **2. For Staff Users**
- **Login:** Use `hruser` / `user123`.
- **View Assets:** You will only see assets for the **HR** department.
- **Register Assets:** Use the "+ Add New Asset" button. Ensure you use a unique serial number.
- **Update Stock:** When an item is issued, edit the asset and toggle the "Stock Status" to **Out of Stock**.

### **3. For Administrators**
- **Login:** Use `admin` / `admin123`.
- **Dashboard:** View global statistics aggregated across all departments.
- **User Approvals:** Navigate to the **Admin Panel** to approve new staff registrations.
- **Global Control:** Edit any asset from any department.

---

## 🔒 Security & Performance

- **CSRF Protection:** Every form submission requires a unique, session-bound token to prevent cross-site request forgery.
- **SQLi Prevention:** 100% of database interactions use **PDO Prepared Statements**.
- **XSS Sanitization:** All user-generated content is escaped using `htmlspecialchars()` before rendering.
- **Password Security:** Credentials stored using `BCRYPT` salted hashes (industry standard).
- **Responsive Logic:** Built to work on laptops, tablets, and desktops using a custom CSS Grid system.

---

## 📊 Technical Talking Points (Viva Preparation)

1.  **RBAC Logic:** "The `check_department_access()` function in `functions.php` ensures that staff cannot 'guess' URLs to see other departments' data."
2.  **Stock Status:** "We use a `quantity` integer field (0 or 1) which the UI represents through radio buttons as 'In Stock' and 'Out of Stock' for user simplicity."
3.  **AJAX Implementation:** "The search feature uses the Fetch API to query `autocomplete.php` in real-time without reloading the page."
4.  **Premium Aesthetics:** "The design uses a curated HSL palette and CSS variables (`--accent-green`, `--bg-main`) to provide a consistent, executive feel."

---
*Developed for University Assessment Submission.*
