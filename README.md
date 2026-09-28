# Canteen Management System

> **A production-grade full-stack platform implementing role-based access control (RBAC), multi-step approval workflows, and live order analytics for institutional food services.**

[![Laravel](https://img.shields.io/badge/Laravel-10-FF2D20?logo=laravel&logoColor=white)](https://laravel.com)
[![MySQL](https://img.shields.io/badge/MySQL-00000F?logo=mysql&logoColor=white)](https://mysql.com)

---

## System Overview

This system manages the end-to-end lifecycle of a canteen operation — from user registration and admin approval to real-time order processing and automated billing. It is built to be secure, scalable, and responsive.

---

## Technical Architecture

The application follows a standard MVC pattern with enhanced security and real-time features:

```mermaid
graph TD
    A["User/Admin Client"] -->|AJAX/Vite| B["Laravel Web Server"]
    B --> C["Middleware: RBAC & Auth"]
    C --> D["Controllers"]
    D --> E["Eloquent Models"]
    E --> F["MySQL Database"]
    D --> G["Invoice Engine"]
    D --> H["Analytics Dashboard"]

    style C fill:#f8d7da,stroke:#58151c,color:#58151c
    style G fill:#d1e7dd,stroke:#0a3622,color:#0a3622
```

### Key Implementation Details

| Feature | Implementation | benefits |
|---------|----------------|----------|
| **RBAC** | Laravel Gates & Policies | Strict separation between Student, Staff, and Admin roles. |
| **Auth Pipeline** | 3-Stage Verification | Email validation + Admin manual approval for heightened security. |
| **Live Cart** | AJAX + jQuery | Real-time cart updates without page refreshes. |
| **Invoicing** | DomPDF / Native Print | Professional automated billing for every transaction. |

---

## Core Features

- **3-Stage Authentication**: Every user must be vetted by an administrator after email verification, preventing unauthorized access to internal systems.
- **Real-Time Inventory & Cart**: Seamless UX with instant feedback on order changes.
- **Admin Command Center**: Real-time statistics, order history management, and user control.
- **Accounting & Billing**: Automated generation of digital receipts and paper-ready invoices.

---

## Tech Stack

- **Backend**: Laravel 10 (PHP 8.2)
- **Frontend**: Blade, Bootstrap 5, Vite, jQuery
- **Database**: MySQL 8.0
- **Features**: RESTful API nodes, Role management, File exports.

---

## Author

**Farhan Muhammad Bashir**
*Building robust full-stack engineering solutions.*

## Deployment

This is a Laravel application, not a static Vite site. Vite builds the browser assets, while Laravel must run on a PHP web server with persistent storage and a MySQL-compatible database. Vercel does not provide the persistent PHP runtime and database required by this application, so importing this repository into Vercel alone will not produce a fully working login, ordering, or admin system.

For a working prototype, deploy the Laravel application to Laravel Cloud, Render, Railway, or another PHP host, and provision a managed MySQL database. Set the production environment variables in the host dashboard, including `APP_KEY`, `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL`, and the `DB_*` values. Run `php artisan migrate --force` during deployment, then run `php artisan storage:link` once when the host supports persistent public storage.

The frontend build command is `npm ci && npm run build`. Never commit `.env`, production credentials, or uploaded files to Git.
