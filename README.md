# 📊 Financial Records Management System (Core PHP + MySQL)

## 🚀 Project Overview

This is a **role-based financial records management system** built using **Core PHP, MySQL, Bootstrap, and jQuery**.

The system allows users to:

* Manage financial records (income/expense)
* View dashboard summaries
* Perform CRUD operations
* Access features based on roles (Admin / Analyst / Viewer)

---

# 🛠️ Tech Stack

* Backend: Core PHP
* Database: MySQL
* Frontend: Bootstrap 5, jQuery
* Validation: jQuery Validation Plugin

---

# 📂 Project Setup Instructions

## 1️⃣ Clone / Download Project

Place the project folder inside your server directory:

```
htdocs/ (XAMPP)
or
www/ (WAMP)
```

---

## 2️⃣ Database Setup

### Create Database:

```sql
CREATE DATABASE finance_db;
```

### Import Tables:

Import the provided `.sql` file (or create manually):

Tables required:

* users
* records

---

## 3️⃣ Configure Database Connection

Edit:

```
config/db.php
```

Update credentials:

```php
$conn = new mysqli("localhost", "root", "", "finance_db");
```

---

## 4️⃣ Run Project

Open browser:

```
http://localhost/your-project-folder/
```

---

# 🔐 Authentication & Role System

## Roles Defined:

| Role    | Access                               |
| ------- | ------------------------------------ |
| Viewer  | Can only view dashboard & records    |
| Analyst | Can view records & insights          |
| Admin   | Full access (CRUD + user management) |

---

# 👤 Role Assignment (IMPORTANT)

### Default Behavior:

* All new users are registered as:

```text
role = viewer
status = active
```

---

### How to Become Admin / Analyst

Roles are **NOT selectable during registration** (for security reasons).

To change role manually:

```sql
UPDATE users SET role='admin' WHERE email='your_email@gmail.com';
```

or

```sql
UPDATE users SET role='analyst' WHERE email='user@gmail.com';
```

---

### Admin Panel Feature:

* Admin can:

  * Change role (viewer / analyst / admin)
  * Activate / deactivate users
  * Delete users

---

# 💰 Financial Records Management

Each record contains:

* Amount
* Type (income / expense)
* Category
* Date
* Description

---

### Supported Operations:

* Add Record
* View Records
* Update Record
* Delete Record
* Filter Records

---

# 📊 Dashboard Summary

The dashboard displays:

* Total Income
* Total Expenses
* Net Balance

---

### Backend Logic Example:

```php
$income = SELECT SUM(amount) FROM records;
$expense = SELECT SUM(amount) FROM records WHERE type='expense';
$balance = income - expense;
```

---

# 🔐 Access Control Logic

Access is enforced using helper functions:

```php
checkLogin();
checkActive();
checkRole(['admin']);
```

---

### Example Restrictions:

| Action              | Allowed Role    |
| ------------------- | --------------- |
| View Dashboard      | All             |
| Add Record          | Admin           |
| Manage Users        | Admin           |
| View Records        | Analyst / Admin |
| Edit/Delete Records | Admin           |

---

# ⚠️ Validation & Error Handling

### Implemented:

* Required field validation (jQuery)
* Password validation rules
* Server-side validation
* Prepared statements (SQL Injection protection)

---

# 💾 Data Persistence

* Database: MySQL
* Tables:

  * users
  * records

---

# ⚖️ Assumptions Made

* Only Admin manages roles and users
* Users start as Viewer by default
* No email verification required
* No password reset implemented
* Single currency system assumed

---

# 🔁 Trade-offs Considered

| Feature                                  | Trade-off                      |
| ---------------------------------------- | ------------------------------ |
| Role selection removed from registration | Improves security              |
| No JWT/Auth tokens                       | Simpler session-based auth     |
| No API layer                             | Faster development in Core PHP |
| Minimal UI                               | Focus on backend logic         |
| No audit logs                            | Reduced complexity             |

---

# 🚀 Future Improvements

* Add charts (Chart.js)
* Add pagination & search
* Export records (CSV/PDF)
* Password reset feature
* Email verification
* Audit logs
* REST API layer

---

# 👨‍💻 Author

Developed as part of assignment to demonstrate:

* Backend logic
* Role-based access control
* CRUD operations
* Secure coding practices

---

# ✅ Final Notes

This project demonstrates:

* Real-world backend design
* Secure role management
* Scalable structure
* Clean UI with Bootstrap

---

⭐ Ready for submission & interview discussion
