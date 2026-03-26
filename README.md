# 📋 ACROPOLIS — Employee Leave Management System

> **BCA Project** | PHP + MySQL + WAMP |

---

## 🗂️ Folder Structure

```
leave-management/
│
├── index.php                    ← Landing page (role selector)
├── database.sql                 ← Run this FIRST to set up DB
│
├── config/
│   └── db.php                   ← Database connection config
│
├── includes/
│   └── auth.php                 ← Session, helpers, utilities
│
├── assets/
│   ├── css/
│   │   └── style.css            ← Complete stylesheet (1 file)
│   └── js/
│       └── main.js              ← Frontend validation & UI
│
├── admin/                       ← All admin pages
│   ├── login.php
│   ├── logout.php
│   ├── dashboard.php
│   ├── employees.php
│   ├── add_employee.php
│   ├── edit_employee.php
│   ├── leave_requests.php       ← Approve / Reject here
│   ├── all_leaves.php
│   └── includes/
│       └── sidebar.php
│
└── employee/                    ← All employee pages
    ├── login.php
    ├── logout.php
    ├── dashboard.php
    ├── apply_leave.php          ← Leave form with full validation
    ├── my_leaves.php
    ├── leave_status.php         ← Timeline tracker
    ├── notifications.php
    ├── profile.php
    └── includes/
        └── sidebar.php
```

---

## 🚀 How to Run on WAMP Server

### Step 1 — Install WAMP
Download and install **WampServer** from https://www.wampserver.com

### Step 2 — Copy Project Files
Copy the entire `leave-management` folder into:
```
C:\wamp64\www\leave-management\
```

### Step 3 — Start WAMP
- Open WAMP Server
- Wait until the taskbar icon turns **green** (all services running)

### Step 4 — Set Up the Database
1. Open your browser and go to: `http://localhost/phpmyadmin`
2. Log in (default: user = `root`, password = *(empty)*)
3. Click **"Import"** tab at the top
4. Click **"Choose File"** and select `leave-management/database.sql`
5. Click **"Go"** — the database will be created automatically

### Step 5 — Open the Project
Go to: **http://localhost/leave-management/**

---

## 🔑 Login Credentials

### Admin
| Field    | Value          |
|----------|----------------|
| Username | `admin`        |
| Password | `admin123`     |
| URL      | `/admin/login.php` |

### Sample Employees
| Email                  | Password | Name         |
|------------------------|----------|--------------|
| rahul@company.com      | emp123   | Rahul Sharma |
| priya@company.com      | emp123   | Priya Patel  |
| amit@company.com       | emp123   | Amit Kumar   |
| sneha@company.com      | emp123   | Sneha Joshi  |

---

## ✅ Features Checklist

### Admin Features
- [x] Login / Logout with session management
- [x] Dashboard with stats (employees, total requests, pending, approved)
- [x] Add, Edit, Delete employees
- [x] Approve / Reject leave requests with comment
- [x] View all leave applications
- [x] Search and filter functionality
- [x] Automatic leave balance deduction on approval

### Employee Features
- [x] Login / Logout with session management
- [x] Personal dashboard with leave statistics
- [x] Apply for leave (Annual, Sick, Casual, Maternity, Paternity, Unpaid)
- [x] Leave balance display with progress bars
- [x] View all applications with status
- [x] Timeline view of leave history
- [x] Notification system (receive alerts on approval/rejection)
- [x] Profile page with password change

### Validations
- [x] **Frontend (JavaScript):** Real-time date checks, empty fields, email format
- [x] **Backend (PHP):** All inputs sanitized and re-validated server-side
- [x] Past dates blocked (both JS and PHP)
- [x] From date cannot be > To date
- [x] Date fields are required
- [x] Email format validated
- [x] Password minimum 6 characters
- [x] Duplicate email prevention
- [x] Overlapping leave detection
- [x] Insufficient balance check

---

## 🛠️ Tech Stack

| Layer     | Technology          |
|-----------|---------------------|
| Frontend  | HTML, CSS, JavaScript |
| Backend   | PHP 7.4+            |
| Database  | MySQL 5.7+          |
| Server    | WAMP (Apache)       |
| Fonts     | Google Fonts (Playfair Display + DM Sans) |

---

## 🎨 Design Highlights

- **Color Scheme:** Deep Navy (#0d1b2a) + Gold (#c9a84c)
- **Typography:** Playfair Display (headings) + DM Sans (body)
- **Layout:** CSS Grid + Flexbox, fully responsive
- **Animations:** CSS transitions and keyframe animations
- **Icons:** Unicode emoji icons (no external icon library needed)

---

## 📝 Notes for Students

1. **MD5 Passwords:** This project uses MD5 hashing for simplicity. In production, always use `password_hash()` / `password_verify()`.
2. **SQL Injection Protection:** All queries use `mysqli_prepare()` with bound parameters.
3. **XSS Protection:** All output uses `htmlspecialchars()`.
4. **Session Security:** Sessions are checked on every protected page.

---

*Built with ❤️ for BCA Project*
