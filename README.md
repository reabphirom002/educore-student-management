# 🎓 EduCore — Multi-Tier Institutional Student Information System (SIS)

> A scalable, bilingual (Khmer / English) school and academic management platform handling multi-tiered education pipelines from Kindergarten to Doctoral levels, featuring interactive demographic analytics and nested taxonomy management.

![PHP](https://img.shields.io/badge/Backend-PHP_8.x_Vanilla-1E40AF?style=for-the-badge&logo=php&logoColor=white)
![Database](https://img.shields.io/badge/Database-MySQL_500+_Records-00758F?style=for-the-badge&logo=mysql&logoColor=white)
![Frontend](https://img.shields.io/badge/UI-Bootstrap_5.3_Custom-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)
![Analytics](https://img.shields.io/badge/Charts-Chart.js_Demographics-0D9488?style=for-the-badge)
![License](https://img.shields.io/badge/License-MIT-slate?style=for-the-badge)

---

### 🏛️ Executive Academic Dashboard

<p align="center">
  <img src="assets/student_system.png" alt="EduCore Student Management System Showcase" width="100%" style="border-radius: 12px; border: 1px solid #1E40AF; box-shadow: 0 10px 30px rgba(30, 64, 175, 0.2);" />
</p>

---

## 🏛️ Multi-Tier Educational Hierarchy

Unlike simple single-school databases, **EduCore** models the complete national education pipeline across five discrete tiers, providing scalable categorization for student bodies:

```text
  ┌─────────────────────────────────────────────────────────────┐
  │ 1. Preschool (Kindergarten)                                 │
  ├─────────────────────────────────────────────────────────────┤
  │ 2. Primary Education (Grades 1 to 6)                        │
  ├─────────────────────────────────────────────────────────────┤
  │ 3. Lower Secondary Education (Grades 7 to 9)                │
  ├─────────────────────────────────────────────────────────────┤
  │ 4. Upper Secondary Education (Grades 10 to 12 - Specialized)│
  ├─────────────────────────────────────────────────────────────┤
  │ 5. Higher Education (Bachelor Years 1-4, Master's & PhD)    │
  └─────────────────────────────────────────────────────────────┘
```

---

## ⚡ Core Operational Capabilities

### 1. 👥 Multi-Level Nested Accordion Directory

- **Hierarchical Drilling:** Navigates from broad education levels down into individual grades and academic sections without screen clutter.
- **Enrollment Badges:** Live counters calculate total registered student volume per educational tier and section.
- **Modal CRUD System:** Instant student creation and editing with AJAX-ready modal forms and automatic field population.

### 2. 📊 Demographic Intelligence & Analytics

- **Executive Metric Cards:** Real-time counters calculating Total Students, Classrooms (Sections), Faculty Members, and Academic Grades.
- **Chart.js Enrollment Graph:** Interactive bar graph illustrating dynamic student counts distributed across each education tier.
- **Recent Admissions Ledger:** Feed tracking the latest five student admissions with grade timestamps.

### 3. 🌐 Dual-Language Linguistic Parity

- **Bilingual Schema:** Complete database parity storing student names, grades, and academic sections in dual Khmer (`name_kh`) and English (`name_en`) fields.
- **Khmer Typography:** Integrated with Google's _Kantumruy Pro_ web font for balanced readability on institutional records.

---

## 🛠️ Technical Specifications

| Component              | Technical Specification                                        |
| :--------------------- | :------------------------------------------------------------- |
| **Backend Engine**     | Native PHP 8.x (MySQLi with Prepared Statements)               |
| **Database Engine**    | MySQL / MariaDB (InnoDB, Foreign Key Cascades, 500+ Seed Rows) |
| **Data Visualization** | Chart.js Bar Graph Framework                                   |
| **Frontend Framework** | Bootstrap 5.3, Bootstrap Icons, Custom CSS                     |
| **Server Stack**       | Apache Web Server (XAMPP)                                      |

---

## 📂 System Architecture & Layout

```text
student_system/
├── assets/
│   ├── css/style.css       # Academic theme stylesheet
│   └── student_system.png      # Application showcase preview
├── lang/
│   ├── en.php              # English UI localization dictionary
│   └── kh.php              # Khmer UI localization dictionary
├── templates/
│   ├── header.php          # Institutional navigation & session guardian
│   └── footer.php          # Layout termination & script dependencies
├── classes.php             # Academic section and classroom management
├── config.php              # Database connector & route security
├── index.php               # Central administrative analytics dashboard
├── login.php               # Administrative authentication portal
├── logout.php              # Session termination
├── register.php            # Faculty / Administrator registration portal
├── students.php            # Nested hierarchical student directory
├── school_management_db.sql# Complete database schema & 500+ records
└── README.md               # Documentation
```

---

## 🚀 Local Installation & Provisioning

### 1. Repository Clone

```bash
git clone https://github.com/reabphirom002/educore-student-management.git student_system
```

_(Place inside your web server directory, e.g. `htdocs/ResearchProject/student_system`)_

### 2. Database Provisioning

- Open **phpMyAdmin** (`http://localhost/phpmyadmin`).
- Create database **`school_management_db`** with collation **`utf8mb4_unicode_ci`**.
- Import the **`school_management_db.sql`** file provided in the repository root.

### 3. Launch System

- **Access Portal:** `http://localhost/ResearchProject/student_system/login.php`
- **Administrative Credentials:**
    - **Username:** `adminprmg`
    - **Password:** `adminprmg2050`

---

## 📜 License

Distributed under the **MIT License**.

---

<div align="center">

**Developed by Reab Phirom**  
[![GitHub](https://img.shields.io/badge/GitHub-reabphirom002-181717?style=flat-square&logo=github&logoColor=white)](https://github.com/reabphirom002)

</div>
