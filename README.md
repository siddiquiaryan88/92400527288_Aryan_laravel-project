# Student Document Management System (DMS)

A production-grade, secure, and modern **Student Document Management System** built with **PHP Laravel 11**, **MySQL**, **Bootstrap 5**, and **Laravel Blade**.

---

## 🚀 Key Features

### 1. Modern Admin Dashboard & Analytics
- **Summary Metrics**: Total Students, Total Uploaded Documents, Verified Documents, Pending Review, Rejected Documents.
- **Interactive Visualizations (Chart.js)**:
  - Monthly student enrollment trends (bar chart).
  - Document verification status distribution (doughnut chart).
- **Recent Feeds**: Recently enrolled students and latest document upload activity with live status indicators.

### 2. Complete Student Management (CRUD)
- **Auto-Generated Student IDs**: Automatic generation format: `STU-YYYY-XXXX` (e.g. `STU-2026-0001`).
- **Comprehensive Profiles**: Full Name, Email, Mobile Number, Date of Birth, Gender, Residential Address, Academic Department, Course Program, Semester, Admission Date, and Profile Photograph.
- **Search & Multi-Criteria Filtering**: Filter students by name, institutional ID, email, phone, department, course, semester, admission date range, and document verification status.
- **Reports & Exporting**:
  - Export filtered / all students to Microsoft Excel (`.csv` format with UTF-8 BOM encoding).
  - Print / Save as PDF student directory summary report.
  - Print individual official Student Dossier report cards.

### 3. Secure Document Repository
- **11 Supported Institutional Documents**:
  - Aadhaar Card
  - PAN Card
  - Passport
  - 10th Marksheet
  - 12th Marksheet
  - Graduation Marksheet
  - Transfer Certificate
  - Migration Certificate
  - Caste Certificate
  - Income Certificate
  - Other Documents
- **File Constraints**: Maximum **5 MB**; accepted formats: **PDF, JPG, JPEG, PNG**.
- **Actions**:
  - In-browser inline viewing / streaming (`/documents/{id}/view`).
  - Direct secure downloading (`/documents/{id}/download`).
  - Single-click document replacement (resets status to `pending`).
  - Document deletion with confirmation dialog.
- **Administrative Verification**:
  - One-click **Approve** or **Reject**.
  - **Mandatory Admin Remarks** when rejecting a document to give clear feedback.
  - Audit stamping: tracks who verified each document and the exact timestamp.

### 4. Authentication, Authorization & Roles
- **Admin**:
  - Full CRUD on students and documents.
  - Approve or reject document submissions.
  - Manage faculty departments and courses.
  - Manage staff user accounts (create, edit, activate/deactivate, delete).
  - View full system audit logs.
- **Staff**:
  - Register new students and edit student details.
  - Upload student documents and view/download files.
  - Restricted from document approval/rejection and administrative settings.

### 5. System Audit Trail
- Automated logging for all critical operations: Student registration, profile updates, document uploads, document verifications, status changes, logins, and logouts with IP address recording.

---

## 🛠 Technology Stack

- **Backend Framework**: Laravel 11.x (PHP 8.2+)
- **Database**: MySQL / MariaDB (Database: `student_dms`)
- **Frontend / UI**: Laravel Blade, Bootstrap 5.3, Font Awesome 6.5, Chart.js 4.4, Google Fonts (Inter)
- **Storage**: Laravel Public Disk (`storage/app/public` linked to `public/storage`)
- **Testing**: PHPUnit 11 with automated feature tests

---

## 📂 Project Directory Structure

```text
laravel/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── ActivityLogController.php        # Audit trail controller
│   │   │   ├── AuthController.php               # Login, logout, user profile
│   │   │   ├── DashboardController.php          # Admin analytics & statistics
│   │   │   ├── DepartmentCourseController.php   # Departments & Courses CRUD
│   │   │   ├── DocumentController.php           # Document upload, view, verify, replace
│   │   │   ├── StaffController.php              # Admin staff management
│   │   │   └── StudentController.php            # Student CRUD, exports, and dossier print
│   │   ├── Middleware/
│   │   │   ├── AdminMiddleware.php              # Admin-only gatekeeper
│   │   │   └── RoleMiddleware.php               # Multi-role verification & active check
│   │   └── Requests/
│   │       ├── StoreDocumentRequest.php         # Document upload validation (5MB, types)
│   │       ├── StoreStaffRequest.php            # Staff user creation validation
│   │       ├── StoreStudentRequest.php          # Student registration validation
│   │       ├── UpdateStaffRequest.php           # Staff user update validation
│   │       ├── UpdateStudentRequest.php         # Student update validation
│   │       └── VerifyDocumentRequest.php        # Approval/Rejection remarks validation
│   ├── Models/
│   │   ├── ActivityLog.php                      # Audit log model
│   │   ├── Course.php                           # Academic course program model
│   │   ├── Department.php                       # Faculty department model
│   │   ├── Document.php                         # Student document record model
│   │   ├── Student.php                          # Student master record model
│   │   └── User.php                             # User model (Admin / Staff)
│   └── Policies/
│       ├── DocumentPolicy.php                   # Document authorization logic
│       └── StudentPolicy.php                    # Student authorization logic
├── database/
│   ├── migrations/
│   │   ├── 0001_01_01_000000_create_users_table.php
│   │   ├── 2026_01_01_000001_create_departments_table.php
│   │   ├── 2026_01_01_000002_create_courses_table.php
│   │   ├── 2026_01_01_000003_create_students_table.php
│   │   ├── 2026_01_01_000004_create_documents_table.php
│   │   └── 2026_01_01_000005_create_activity_logs_table.php
│   └── seeders/
│       └── DatabaseSeeder.php                   # Pre-populates Admin, Staff, Depts, Courses, Students & Docs
├── resources/
│   └── views/
│       ├── academics/
│       │   └── index.blade.php                  # Departments & Courses management
│       ├── activity_logs/
│       │   └── index.blade.php                  # Audit log viewer
│       ├── auth/
│       │   └── login.blade.php                  # Modern login with demo account auto-fill
│       ├── dashboard/
│       │   └── index.blade.php                  # Dashboard with metrics cards and charts
│       ├── documents/
│       │   └── index.blade.php                  # Master document repository
│       ├── layouts/
│       │   ├── app.blade.php                    # Main dashboard layout (sidebar + topbar + modals)
│       │   └── auth.blade.php                   # Authentication layout
│       ├── profile/
│       │   └── show.blade.php                   # Profile settings & password change
│       ├── staff/
│       │   ├── create.blade.php                 # Add staff user form
│       │   ├── edit.blade.php                   # Edit staff user form
│       │   └── index.blade.php                  # Staff list with active toggle
│       └── students/
│           ├── create.blade.php                 # Student registration form
│           ├── edit.blade.php                   # Student edit form
│           ├── export_pdf.blade.php             # Printable student directory report
│           ├── index.blade.php                  # Student directory with search & filters
│           ├── print_profile.blade.php          # Printable student dossier card
│           └── show.blade.php                   # Student profile & document center
├── routes/
│   └── web.php                                  # All application routes and middleware groups
└── tests/
    └── Feature/
        └── StudentDocumentManagementTest.php    # Automated feature test suite
```

---

## 🔑 Default Login Credentials

The database seeder configures the following accounts:

| Role | Email Address | Password | Permissions |
| :--- | :--- | :--- | :--- |
| **Administrator** | `admin@studentdms.com` | `password123` | Full access, document verification, staff & academic management |
| **Staff Member** | `staff@studentdms.com` | `password123` | Register students, upload & view documents |
| **Verification Staff** | `rahul.sharma@studentdms.com` | `password123` | Student operations & document uploads |

---

## ⚙️ Installation & Running Guide

### Step 1: Ensure MySQL Server is Running
Start MySQL via your XAMPP Control Panel or start the MySQL daemon:
```powershell
# If using XAMPP:
C:\xampp\mysql_start.bat
```

### Step 2: Database Configuration
The `.env` file is already configured with MySQL credentials:
```ini
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=student_dms
DB_USERNAME=root
DB_PASSWORD=
```

### Step 3: Run Database Migrations & Seeders
If not already executed:
```powershell
php artisan migrate --force
php artisan db:seed --force
```

### Step 4: Link Storage for Uploaded Documents
```powershell
php artisan storage:link
```

### Step 5: Start Development Server
```powershell
php artisan serve
```
Open your browser and navigate to:
**`http://127.0.0.1:8000`** (or **`http://localhost:8000`**)

---

## 🧪 Automated Testing

Execute the test suite to verify full functionality:
```powershell
php vendor/phpunit/phpunit/phpunit
```
All feature tests will run and assert:
- Authentication & guest redirects
- Admin dashboard calculations & charts
- Student ID generation (`STU-YYYY-XXXX`)
- Document uploads, 5 MB file constraint, approval & rejection workflows
- Excel/CSV streaming exports
- Role-based authorization policies (Staff restricted from deletions)
