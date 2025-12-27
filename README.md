# Canteen Management System

A comprehensive Laravel-based Canteen Management System with role-based authentication, admin approval workflow, automated billing, and a modern premium UI.

## 🚀 Key Features

### Core Functionality
- **Role-Based Authentication**: 
  - **Admin**: Full system control.
  - **User**: Restricted access with Admin Approval required.
- **Email Verification**: Secure registration loop (Verify Email -> Pending Approval -> Approved).
- **Password Reset**: Built-in recovery system.

### 🍽️ Ordering & Billing System (NEW)
- **Premium User Dashboard**: High-end grid layout with hero banners and smart filtering.
- **Shopping Cart**: Real-time floating cart with AJAX updates (SweetAlert2).
- **Automated Billing**: 
  - Instant Order Number generation.
  - **Auto-Redirect to Invoice**: Users see a professional bill immediately after checkout.
  - **Printable Invoices**: One-click printing for thermal or A4 printers.
- **Order History**: Users can track all past orders and bills.

### 👨‍💼 Admin Panel
- **Dashboard**: Live statistics and "User Management" for Approving/Disapproving users.
- **Menu Management**: CRUD for Categories and Items (with Image Uploads).
- **User Control**: See who is verified and approved at a glance.

## 🛠️ Technology Stack
- **Backend**: Laravel 10.x
- **Frontend**: Bootstrap 5, SweetAlert2, Animate.css, Blade Templates
- **Database**: MySQL
- **Build Tool**: Vite

## 📋 Prerequisites
- PHP 8.1+
- Composer
- Node.js & NPM
- MySQL
- XAMPP/WAMP (Recommended)

## 🚀 Installation Guide

### 1. Clone & Setup
```bash
git clone https://github.com/farhanmuhammadbashir-ship-it/Canteen-Management-System.git
cd Canteen-Management-System
composer install
npm install
```

### 2. Environment Configuration
```bash
cp .env.example .env
php artisan key:generate
```
**Critical .env Settings:**
```env
DB_DATABASE=canteen_db
# Gmail SMTP (Required for Verification)
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your_email@gmail.com
MAIL_PASSWORD=your_app_password
```

### 3. Database & Seeding
```bash
php artisan migrate:fresh --seed
php artisan storage:link
```
*Note: This creates the default Admin account.*

### 4. Build Assets & Run
```bash
npm run build
php artisan serve
```
Visit `http://localhost:8000`

## 👥 Default Credentials

### Admin Account
- **Email**: `farhanmuhammadbashir@gmail.com`
- **Password**: `password`

### Regular User Flow
1. Register -> Check Email for Link -> Click Verify.
2. Login -> See "Account Pending Approval".
3. Admin logs in -> Approves user -> User gets full access to Menu.

## 📄 License
MIT License.

## 👨‍💻 Author
**Farhan Muhammad Bashir**
- GitHub: [@farhanmuhammadbashir-ship-it](https://github.com/farhanmuhammadbashir-ship-it)
