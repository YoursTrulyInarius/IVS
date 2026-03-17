# School Access System (IVS)

> [!WARNING]
> **Project Status: UNDER PROD** (Active Development Phase)
> This system is currently under production and undergoing continuous architectural and UI refinements.

## Overview
A comprehensive School Access Control System repurposed from a high-security Identity Verification System. This platform manages secure access for Students, Teachers, and Administrators within an educational institution.

## Recent Updates (March 2026)
- **Unified UI Architecture**: Both the Admin Console and Student Dashboard have been completely refactored to use a matching, premium dual-column layout with a fixed left sidebar.
- **Indigo Theme Integration**: Implemented a strict, minimalist 3-color palette (Electric Indigo, Pure White, Slate Grey) eliminating old gradients and visual clutter.
- **SweetAlert2 Integration**: Completely removed native browser `alert()` and `confirm()` dialogs ("localhost says..."). All system notifications and admin approval actions now use stylish, asynchronous SweetAlert2 popups.
- **Enhanced Document Viewer**: Redesigned the admin verification modal to safely scale large document uploads without breaking the system layout.
- **Robust Layout Hardening**: Rebuilt the core CSS to prevent layout collapsing and ensure perfect cross-page consistency. 

## Key Features
-   **Role-Based Access Control (RBAC)**: Distinct portals and permissions for Students, Teachers, and Administrators.
-   **Secure Registration**: Role-specific data requirements during sign-up. 
-   **Admin Dashboard**: Centralized view for verifying user documents and managing access requests.
-   **Digital ID Verification**: Users can upload documents (IDs, Passports) for admin approval.
-   **Real-time Status Updates**: Users can track their verification status instantly.

## Tech Stack
-   **Frontend**: HTML5, Modular CSS (Indigo Premium Theme), JavaScript (Fetch API), SweetAlert2.
-   **Backend**: PHP (PDO) with Object-Oriented APIs.
-   **Database**: MySQL (Relational Schema with Foreign Keys).

## System Architecture & How It Works

### 1. Authentication Layer
-   **Registration**: Users select a role during sign-up. Passwords are securely hashed using `BCRYPT`.
-   **Login**: The system validates credentials and redirects users based on their role:
    -   **Admin** -> `admin.php`
    -   **Student/Teacher** -> `dashboard.php`

### 2. Verification Workflow
-   **Submission**: A user uploads a document via their dashboard creating a `pending` record.
-   **Review**: The Admin views the document in a secure, centered modal on their dashboard.
-   **Decision**: The Admin approves, rejects, or comments on the request using SweetAlert2 confirmations.
-   **Feedback**: The user's status updates in real-time on their dashboard.

## Installation & Setup
1.  **Clone/Download** the repository to your local server (e.g., XAMPP `htdocs/IVS`).
2.  **Database Setup**:
    -   Ensure MySQL is running.
    -   Run the automated script: `http://localhost/IVS/api/setup_db.php`.
    -   This sets up `ivs_db` and seeds the admin account.
3.  **Default Admin Credentials**:
    -   **Username**: `admin`
    -   **Password**: `admin123`

---
© 2026 SCHOOL ACCESS SYSTEM. **UNDER PROD.**
