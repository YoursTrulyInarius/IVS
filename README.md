# School Access System (IVS Refactor)

> [!IMPORTANT]
> **Project Status:** Under Production (Current Completion: 59%)

## Overview
A comprehensive School Access Control System repurposed from a high-security Identity Verification System. This platform manages secure access for Students, Teachers, and Administrators within an educational institution.

## Key Features
-   **Role-Based Access Control (RBAC)**: Distinct portals and permissions for Students, Teachers, and Administrators.
-   **Secure Registration**:
    -   **Students**: Requires Student ID.
    -   **Teachers**: Requires Department Name.
    -   **Admins**: System-level control.
-   **Admin Dashboard**: Centralized view for verifying user documents and managing access requests.
-   **Digital ID Verification**: Users can upload documents (IDs, Passports) for admin approval.
-   **Real-time Status Updates**: Users can track their verification status (Pending, Verified, Rejected).

## Tech Stack
-   **Frontend**: HTML5, Vanilla CSS (School Branding), JavaScript (AJAX).
-   **Backend**: PHP (PDO) with Object-Oriented Architecture.
-   **Database**: MySQL (Relational Schema with Foreign Keys).

## System Architecture & How It Works

### 1. Authentication Layer
-   **Registration**: Users select a role during sign-up. The system dynamically adjusts required fields (e.g., hiding Department for Students). Passwords are hashed using `BCRYPT`.
-   **Login**: The system validates credentials and redirects users based on their role:
    -   **Admin** -> `admin.php`
    -   **Student/Teacher** -> `dashboard.php`

### 2. Verification Workflow
-   **Submission**: A user (Student/Teacher) uploads a document via their dashboard. This creates a `pending` record in the `verifications` table.
-   **Review**: The Admin sees this request on their dashboard, fetching data via `api/admin_stats.php`.
-   **Decision**: The Admin approves or rejects the request. The status is updated via `api/update_status.php`.
-   **Feedback**: The user sees the updated status immediately on their dashboard.

## Installation & Setup
1.  **Clone/Download** the repository to your local server (e.g., XAMPP `htdocs`).
2.  **Database Setup**:
    -   Ensure MySQL is running.
    -   Run the setup script: `http://localhost/IVS/api/setup_db.php`.
    -   This will create the `ivs_db` database and seed the default admin account.
3.  **Default Admin Credentials**:
    -   **Username**: `admin`
    -   **Password**: `admin123`

## Directory Structure
-   `/api`: RESTful PHP endpoints for Auth and Data.
-   `/assets`: Static resources (CSS, JS, Images).
-   `/config`: Database connection strategies.
-   `admin.php`: Administrative control panel.
-   `dashboard.php`: User-facing status portal.
-   `index.php`: Public landing page.

---
© 2026 SCHOOL ACCESS SYSTEM. UNDER ACTIVE DEVELOPMENT.
