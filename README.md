# 💰 OmniSalary Pro — Enterprise Payroll & Salary Management System

### 👨‍💻 Created & Handcrafted by **[Husnain Ahmad](https://github.com/itsHusnainAhmad)**

[![PHP](https://img.shields.io/badge/PHP-8.0+-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://www.mysql.com/)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)](https://getbootstrap.com/)
[![FPDF](https://img.shields.io/badge/PDF-FPDF%20Generator-red?style=for-the-badge)](http://www.fpdf.org/)
[![License](https://img.shields.io/badge/license-MIT-blue?style=for-the-badge)](https://choosealicense.com/licenses/mit/)

> **A dual-portal payroll management system with HR admin controls, employee self-service, Excel bulk import, PDF salary slip generation, and document management — built with PHP & MySQL.**

---

<p align="center">
  <img src="OmniSalary Pro.webp" alt="OmniSalary Pro Live Preview" width="100%" style="border-radius: 16px; border: 1px solid rgba(255,255,255,0.1); box-shadow: 0 20px 40px rgba(0,0,0,0.5);" />
</p>


## 📖 Overview

**OmniSalary Pro** is a comprehensive web-based payroll and salary management platform designed for small-to-medium businesses, HR departments, and accounting teams. It features a dual-portal architecture — an HR Admin panel for managing employees, uploading salary data, and generating reports, and an Employee Self-Service portal where staff can securely log in to view and download their salary slips.

The system supports Excel-based bulk import for both employee records and salary slips, allowing HR teams to upload monthly payroll data from spreadsheets in seconds. It generates professional PDF salary slips using FPDF with branded headers, deduction breakdowns, and net pay calculations. The platform also includes a document management system for uploading company policies, contracts, and HR documents.

Built with PHP, MySQL, and Bootstrap 5, OmniSalary Pro is designed for easy deployment on any shared hosting, XAMPP environment, or Docker-based infrastructure.

---

## ✨ Features

- 👥 **Dual Portal System** — Separate HR Admin and Employee Self-Service interfaces with role-based access
- 📥 **Excel Bulk Import** — Upload employee lists and salary slips via `.xlsx` files
- 📄 **PDF Salary Slips** — Professional FPDF-generated salary slips with company branding
- 📊 **HR Dashboard** — Comprehensive overview of employee count, payroll totals, and pending tasks
- 🔐 **Secure Authentication** — Separate login systems for HR admins and employees with password hashing
- 📎 **Document Upload** — HR can upload policies, contracts, and memos accessible to employees
- 💵 **Deduction Management** — Track allowances, deductions, taxes, and net pay calculations
- 📋 **Employee Directory** — Complete employee database with personal details, department, and designation
- 📱 **Responsive Design** — Mobile-optimized Bootstrap 5 interface for both portals
- 🗃️ **Auto Database Setup** — First-run wizard creates all required MySQL tables automatically
- 📥 **Employee Download Portal** — Employees can download their own salary slips as PDFs
- 📈 **Salary History** — Month-by-month salary record tracking for each employee

---

## 🛠️ Tech Stack

| Technology | Purpose | Version |
|---|---|---|
| PHP | Server-Side Logic | 8.0+ |
| MySQL | Relational Database | 8.0 |
| Bootstrap 5 | Frontend CSS Framework | 5.3 |
| FPDF | PDF Generation Library | 1.8+ |
| PhpSpreadsheet | Excel Import Processing | Latest |
| JavaScript | Client-Side Interactivity | ES6+ |
| HTML5/CSS3 | Page Structure & Styling | 5/3 |
| XAMPP/LAMP | Development Stack | Latest |

---

## 📂 Folder Structure

```
OmniSalary Pro/
├── index.php                    # Landing page & portal selector
├── setup.php                    # Auto database setup wizard
├── db_connect.php               # MySQL database connection
├── demo_employees.xlsx          # Sample employee import template
├── demo_salary_slips.xlsx       # Sample salary slip import template
├── hr/
│   ├── login.php                # HR admin authentication
│   ├── logout.php               # HR session termination
│   ├── dashboard.php            # HR admin dashboard & management panel
│   ├── upload_employees.php     # Excel employee bulk import
│   ├── upload_slips.php         # Excel salary slip bulk import
│   └── upload_document.php      # Document upload handler
├── employee/
│   ├── login.php                # Employee self-service login
│   ├── logout.php               # Employee session termination
│   ├── dashboard.php            # Employee portal & salary slip viewer
│   └── download.php             # Salary slip PDF download handler
├── fpdf/                        # FPDF library for PDF generation
├── assets/                      # CSS, JavaScript, images, logos
├── uploads/                     # Uploaded documents storage
└── vendor/                      # PHP dependencies
```

---

## 🎯 Use Cases

1. **Small Businesses** — Generate and distribute monthly salary slips to employees digitally
2. **HR Departments** — Manage employee records, upload payroll data, and track salary history
3. **Accounting Teams** — Maintain payroll records with detailed deduction and allowance breakdowns
4. **Schools & Colleges** — Manage teaching and non-teaching staff salary distribution
5. **Freelance HR Consultants** — Deploy branded payroll portals for multiple clients
6. **NGOs & Non-Profits** — Track volunteer stipends and employee compensation
7. **Startups** — Set up a lightweight payroll system without expensive enterprise software

---

## 💻 System Requirements

| Requirement | Minimum | Recommended |
|---|---|---|
| Operating System | Any (Web-based) | Windows/Linux |
| Web Server | Apache 2.4+ | Apache 2.4+ (XAMPP) |
| PHP | 8.0+ | 8.2+ |
| MySQL | 5.7+ | 8.0+ |
| RAM (Server) | 512 MB | 2 GB+ |
| Storage | 100 MB | 1 GB+ |

---

## 🚀 Installation & Setup

### 1. Clone the Repository
```bash
git clone https://github.com/itsHusnainAhmad/OmniSalary-Pro.git
cd "OmniSalary-Pro"
```

### 2. Configure XAMPP
- Install [XAMPP](https://www.apachefriends.org/)
- Start Apache and MySQL services
- Place project folder in `htdocs/`

### 3. Database Configuration
Edit `db_connect.php`:
```php
$host = "localhost";
$dbname = "omni_salary";
$username = "root";
$password = "";
```

### 4. Run Setup Wizard
Navigate to `http://localhost/OmniSalary Pro/setup.php` to auto-create database tables.

### 5. Access the Portals
- **Main Page:** `http://localhost/OmniSalary Pro/`
- **HR Admin:** `http://localhost/OmniSalary Pro/hr/login.php`
- **Employee Portal:** `http://localhost/OmniSalary Pro/employee/login.php`

---

## 📘 How to Use

### For HR Administrators
1. **Login** to the HR Admin dashboard
2. **Import Employees** — Upload the Excel template with employee details
3. **Upload Salary Slips** — Upload monthly payroll Excel files
4. **Generate PDFs** — Salary slips are auto-generated as downloadable PDFs
5. **Upload Documents** — Share company policies and HR documents
6. **Manage Records** — Edit, add, or remove employee profiles

### For Employees
1. **Login** to the Employee Self-Service portal
2. **View Dashboard** — See personal details and latest salary information
3. **Download Slips** — Access and download salary slips as PDF files
4. **View Documents** — Access uploaded HR documents and company policies

---

## 📦 Deployment

### Deploy to Shared Hosting
1. Upload all project files via FTP to `public_html/`
2. Create a MySQL database via cPanel
3. Update `db_connect.php` with production credentials
4. Run `setup.php` once to initialize tables
5. Delete `setup.php` after initialization for security

### Deploy with Docker
```dockerfile
FROM php:8.2-apache
RUN docker-php-ext-install mysqli pdo pdo_mysql
COPY . /var/www/html/
EXPOSE 80
```

---

## 🔧 Troubleshooting

| Issue | Cause | Solution |
|---|---|---|
| Setup page blank | PHP errors | Enable `display_errors` in `php.ini` |
| Excel upload fails | Missing extension | Install `php-xml` and `php-zip` |
| PDF not generating | FPDF path wrong | Verify `fpdf/` directory exists |
| Login not working | Tables not created | Run `setup.php` first |
| Employee can't see slips | No data uploaded | HR must upload salary data first |
| Database connection error | Wrong credentials | Check `db_connect.php` settings |
| File upload size limit | PHP config | Increase `upload_max_filesize` in `php.ini` |

---

## 🗺️ Roadmap

- [ ] 📧 **Email Notifications** — Auto-email employees when new salary slips are available
- [ ] 📊 **Payroll Reports** — Monthly/quarterly/annual payroll summary charts
- [ ] 🏦 **Bank Transfer Export** — Generate bank transfer files for bulk salary disbursement
- [ ] 📱 **Mobile App** — Employee mobile app for viewing salary slips on the go
- [ ] 🔒 **Two-Factor Auth** — Enhanced security for HR admin accounts
- [ ] 🌍 **Multi-Currency** — Support for international payroll in different currencies
- [ ] 📋 **Leave Management** — Integrated leave tracking and attendance system

---

## 👨‍💻 Developer

<table>
  <tr>
    <td><strong>Husnain Ahmad</strong></td>
  </tr>
  <tr>
    <td>📍 Sahiwal, Punjab, Pakistan</td>
  </tr>
</table>

<p>
  <a href="https://wa.me/923446672065"><img src="https://img.shields.io/badge/WhatsApp-25D366?style=for-the-badge&logo=whatsapp&logoColor=white" alt="WhatsApp" /></a>
  <a href="https://github.com/itsHusnainAhmad"><img src="https://img.shields.io/badge/GitHub-181717?style=for-the-badge&logo=github&logoColor=white" alt="GitHub" /></a>
  <a href="https://www.linkedin.com/in/husnain-ahmad-undefined-9763992a5/"><img src="https://img.shields.io/badge/LinkedIn-0077B5?style=for-the-badge&logo=linkedin&logoColor=white" alt="LinkedIn" /></a>
  <a href="https://x.com/itshusnainahmad"><img src="https://img.shields.io/badge/Twitter-1DA1F2?style=for-the-badge&logo=twitter&logoColor=white" alt="X/Twitter" /></a>
  <a href="https://www.facebook.com/husnain.ahmad.246152/"><img src="https://img.shields.io/badge/Facebook-1877F2?style=for-the-badge&logo=facebook&logoColor=white" alt="Facebook" /></a>
  <a href="https://www.instagram.com/mortal_bhai_jaan/"><img src="https://img.shields.io/badge/Instagram-E4405F?style=for-the-badge&logo=instagram&logoColor=white" alt="Instagram" /></a>
  <a href="https://www.tiktok.com/@mortalxhusnain"><img src="https://img.shields.io/badge/TikTok-000000?style=for-the-badge&logo=tiktok&logoColor=white" alt="TikTok" /></a>
  <a href="https://www.youtube.com/@MortalkayPets"><img src="https://img.shields.io/badge/YouTube-FF0000?style=for-the-badge&logo=youtube&logoColor=white" alt="YouTube" /></a>
  <a href="https://husnainahmad.vercel.app/"><img src="https://img.shields.io/badge/Portfolio-%23FF6900.svg?style=for-the-badge&logo=vercel&logoColor=white" alt="Portfolio" /></a>
</p>

---

## 📄 License

```
MIT License

Copyright (c) 2026 Husnain Ahmad
```

---

<p align="center">Built with ❤️ by <strong>Husnain Ahmad</strong></p>