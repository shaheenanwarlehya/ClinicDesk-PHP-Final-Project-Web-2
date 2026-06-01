# <div align="center">:hospital: ClinicDesk</div>

<div align="center">

# Secure Clinic Management Dashboard

### Clinic Management System

<p>
  <img src="https://img.shields.io/badge/PHP-8%2B-777BB4?style=for-the-badge&logo=php" />
  <img src="https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql" />
  <img src="https://img.shields.io/badge/MVC-Architecture-success?style=for-the-badge" />
  <img src="https://img.shields.io/badge/OOP-Design-orange?style=for-the-badge" />
  <img src="https://img.shields.io/badge/Security-Hardened-red?style=for-the-badge" />
  <img src="https://img.shields.io/badge/AdminLTE-3-blue?style=for-the-badge" />
</p>

### Healthcare • Security • Scalability • Performance

</div>

---

# Table of Contents

- Overview
- Features
- Security Architecture
- System Architecture
- Project Structure
- Database Design
- Dashboard Analytics
- Reporting Module
- Upload Management
- Installation Guide
- Development Principles
- Future Enhancements

---

# :book: Overview

ClinicDesk is a modern clinic management platform built using:

| Technology | Purpose               |
| ---------- | --------------------- |
| PHP 8+     | Backend Development   |
| MySQL      | Database Management   |
| MVC        | Architectural Pattern |
| OOP        | Software Design       |
| AdminLTE 3 | User Interface        |
| RBAC       | Access Control        |

> Designed to streamline healthcare operations through a secure role-based environment for administrators, doctors, and patients.

---

# :star: Core Features

## :shield: Administrator Panel

| Feature             | Description                              |
| ------------------- | ---------------------------------------- |
| User Management     | Create, edit, activate, deactivate users |
| Doctor Management   | Manage doctors and specializations       |
| Analytics Dashboard | Real-time statistics                     |
| Reports             | Generate reports and export CSV          |
| Monitoring          | System-wide oversight                    |

---

## :stethoscope: Doctor Portal

- Appointment Management
- Prescription Creation
- PDF Upload Support
- Consultation Notes
- Patient History
- Profile Management

---

## :bust_in_silhouette: Patient Portal

- Appointment Booking
- Appointment Tracking
- Appointment History
- Prescription Download
- Profile Management

---

# :lock: Security Architecture

## Authentication Security

| Protection             | Status |
| ---------------------- | ------ |
| Session Authentication | ✅     |
| Password Hashing       | ✅     |
| Password Verification  | ✅     |
| Session Regeneration   | ✅     |
| Secure Logout          | ✅     |

## Authorization Security

| Protection            | Status |
| --------------------- | ------ |
| RBAC                  | ✅     |
| Route Protection      | ✅     |
| Ownership Validation  | ✅     |
| Protected Controllers | ✅     |

## Application Security

| Security Layer              | Status |
| --------------------------- | ------ |
| CSRF Protection             | ✅     |
| XSS Protection              | ✅     |
| SQL Injection Prevention    | ✅     |
| File Validation             | ✅     |
| Session Fixation Protection | ✅     |
| Secure Error Handling       | ✅     |

---

# :triangular_ruler: System Architecture

```text
┌──────────────────┐
│   Controllers    │
└────────┬─────────┘
         │
         ▼
┌──────────────────┐
│      Models      │
└────────┬─────────┘
         │
         ▼
┌──────────────────┐
│     Database     │
└──────────────────┘

Controllers
      │
      ▼
Views (Presentation Layer)
```

---

# :file_folder: Project Structure

```text
clinicdesk/
│
├── config/
├── core/
├── models/
├── controllers/
├── views/
├── public/
└── uploads/
```

---

# :floppy_disk: Database Design

## Core Entities

| Entity          | Responsibility  |
| --------------- | --------------- |
| Users           | System Accounts |
| Doctors         | Doctor Profiles |
| Specializations | Medical Fields  |
| Appointments    | Scheduling      |
| Prescriptions   | Medical Records |

### Relationships

```text
Users
 │
 ├── Doctors
 │
 └── Patients

Specializations
        │
        ▼
     Doctors
        │
        ▼
  Appointments
        │
        ▼
  Prescriptions
```

---

# :bar_chart: Dashboard Analytics

### Administrator Dashboard

- User Statistics
- Appointment Statistics
- Activity Overview
- Recent Appointments

### Doctor Dashboard

- Today's Schedule
- Pending Appointments
- Completed Visits

### Patient Dashboard

- Active Appointments
- Available Prescriptions
- Upcoming Visits

---

# :page_facing_up: Reporting Module

### Supported Filters

- Date Range
- Doctor
- Appointment Status
- Summary Statistics

### Export Formats

| Format | Supported |
| ------ | --------- |
| CSV    | ✅        |
| PDF    | Future    |
| Excel  | Future    |

---

# :outbox_tray: Upload Management

| Resource     | Type      | Limit |
| ------------ | --------- | ----- |
| User Avatar  | JPG / PNG | 1 MB  |
| Doctor Photo | JPG / PNG | 1 MB  |
| Prescription | PDF       | 3 MB  |

Additional Validation:

- MIME Type Validation
- Access Protection
- Secure Download Logic

---

# :arrow_down: AdminLTE Requirement

Before starting the installation process, you must download AdminLTE v3.x and place it in the correct project directory.

## Download AdminLTE

Official Website:

https://adminlte.io

Requirements:

- Download the free AdminLTE v3.x release (MIT License).
- Extract the downloaded archive.
- Copy the extracted AdminLTE files to:

```text
public/assets/adminlte/
```

- Keep the original internal folder structure unchanged.

Expected Structure:

```text
public/
└── assets/
    └── adminlte/
        ├── dist/
        ├── plugins/
        ├── build/
        └── ...
```

> The application depends on AdminLTE assets for the dashboard interface. Failure to place the files in the correct directory may result in missing styles, scripts, or broken dashboard pages.

# :rocket: Installation Guide

## Clone Repository

```bash
git clone https://github.com/your-repository/clinicdesk.git
```

## Create Database

```sql
CREATE DATABASE clinicdesk_db;
```

## Configure Database

```text
config/database.php
```

## Start Services

- Apache
- MySQL

## Launch

```text
http://localhost/clinicdesk
```

---

# :computer: Development Principles

- MVC Architecture
- OOP Design
- Separation of Concerns
- Reusable Components
- Security First
- Clean Code
- Database Normalization

---

# :bulb: Future Enhancements

- REST API
- Audit Logging
- Chart.js Analytics
- Calendar Scheduler
- First Login Password Change
- Advanced Reporting
- Notification System

---

# :trophy: Project Highlights

✅ Enterprise Architecture

✅ Role-Based Access Control

✅ Security-Hardened Design

✅ MVC + OOP

✅ Clean Folder Structure

✅ Scalable Foundation

---

<div align="center">

## ClinicDesk © 2026

### Designed & Developed By

# Eng. Shaheen Anwar Mohammed Abu Lehya

</div>
