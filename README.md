# Canteen Management System

A comprehensive Laravel-based Canteen Management System with role-based authentication, admin panel, and modern UI/UX.

## 🚀 Features

### Core Functionality
- **Role-Based Authentication**: Admin and User roles with different access levels
- **Email Verification**: Secure user registration with email verification
- **Password Reset**: Built-in password recovery system
- **User Profile Management**: Users can update their profiles and change passwords

### Admin Panel
- **Dashboard**: Statistics overview (total categories, items, available items)
- **Category Management**: Full CRUD operations for food categories
- **Item Management**: Complete menu item management with image uploads
- **User Management**: Admin controls over system users

### User Features
- **Interactive Dashboard**: Browse menu items with real-time search and filtering
- **AJAX-Powered Search**: Search by name/description, filter by category and availability
- **Responsive Design**: Mobile-friendly interface with modern animations

### Technical Features
- **Image Upload**: File validation and storage with automatic cleanup
- **SweetAlert2 Integration**: Beautiful confirmation dialogs and notifications
- **AJAX APIs**: Seamless user experience without page reloads
- **Bootstrap 5**: Responsive and modern UI components
- **Vite Build System**: Fast frontend asset compilation

## 🛠️ Technology Stack

- **Backend**: Laravel 10.x
- **Frontend**: Bootstrap 5, Alpine.js, SweetAlert2
- **Database**: MySQL
- **Build Tool**: Vite
- **Authentication**: Laravel Sanctum (API), Laravel Breeze (Web)
- **File Storage**: Laravel Storage (Local/Public)

## 📋 Requirements

- PHP 8.1 or higher
- Composer
- Node.js & NPM
- MySQL 5.7+
- XAMPP/WAMP or similar web server

## 🚀 Installation

### 1. Clone the Repository
```bash
git clone https://github.com/farhanmuhammadbashir-ship-it/Canteen-Management-System.git
cd canteen-management-system
```

### 2. Install PHP Dependencies
```bash
composer install
```

### 3. Install Node Dependencies
```bash
npm install
```

### 4. Environment Configuration
```bash
cp .env.example .env
```

Edit `.env` file with your database credentials:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=canteen_db
DB_USERNAME=your_username
DB_PASSWORD=your_password

MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_mailtrap_username
MAIL_PASSWORD=your_mailtrap_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your_email@gmail.com
MAIL_FROM_NAME="${APP_NAME}"
```

### 5. Generate Application Key
```bash
php artisan key:generate
```

### 6. Database Setup
```bash
php artisan migrate:fresh --seed
```

### 7. Build Assets
```bash
npm run build
```

### 8. Create Storage Link
```bash
php artisan storage:link
```

### 9. Start the Application
```bash
php artisan serve
```

Visit `http://localhost:8000` in your browser.

## 👥 Default Accounts

### Admin Account
- **Email**: admin@example.com
- **Password**: password

### Regular User Account
- **Email**: user@canteen.com
- **Password**: password

## 📖 Usage Guide

### For Administrators
1. Login with admin credentials
2. Access admin panel via the navigation
3. Create categories first (e.g., Beverages, Snacks, Meals)
4. Add menu items with images, prices, and descriptions
5. Manage categories and items as needed

### For Regular Users
1. Register a new account or login
2. Verify your email address
3. Browse available menu items
4. Use search and filters to find specific items
5. Update your profile information

## 🔧 API Endpoints

### Public APIs
- `GET /api/items` - Get menu items with optional filters
  - Query parameters: `search`, `category`, `available`

### Admin Routes (Protected)
- `GET /admin/dashboard` - Admin dashboard
- `GET /admin/categories` - Category management
- `GET /admin/items` - Item management

## 📁 Project Structure

```
canteen/
├── app/
│   ├── Http/Controllers/
│   │   ├── Admin/          # Admin controllers
│   │   └── Auth/           # Authentication controllers
│   ├── Models/             # Eloquent models
│   └── Providers/          # Service providers
├── database/
│   ├── migrations/         # Database migrations
│   └── seeders/            # Database seeders
├── public/                 # Public assets
├── resources/
│   ├── js/                 # JavaScript files
│   ├── sass/               # SCSS stylesheets
│   └── views/              # Blade templates
├── routes/                 # Route definitions
├── storage/                # File storage
├── tests/                  # Test files
├── .env.example            # Environment template
├── composer.json           # PHP dependencies
├── package.json            # Node dependencies
└── vite.config.js          # Vite configuration
```

## 🎨 UI/UX Features

- **Modern Design**: Gradient backgrounds and card-based layouts
- **Animations**: Smooth transitions using Animate.css
- **Responsive**: Mobile-first design approach
- **Interactive Elements**: Hover effects and loading states
- **Notifications**: Toast messages and confirmation dialogs

## 🔒 Security Features

- **CSRF Protection**: All forms protected against cross-site request forgery
- **Input Validation**: Comprehensive server-side validation
- **SQL Injection Prevention**: Parameterized queries
- **XSS Protection**: Automatic escaping of user input
- **Secure File Uploads**: File type and size validation

## 🧪 Testing

Run the test suite:
```bash
php artisan test
```

## 📝 Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 👨‍💻 Author

**Farhan Muhammad Bashir**
- GitHub: [@farhanmuhammadbashir-ship-it](https://github.com/farhanmuhammadbashir-ship-it)
- Email: farhanmuhammadbashir@gmail.com

## 🙏 Acknowledgments

- Laravel Framework
- Bootstrap 5
- SweetAlert2
- Animate.css
- Font Awesome Icons

---

**Note**: This is a complete, production-ready canteen management system suitable for educational institutions, offices, or small businesses. Make sure to configure your mail settings for email verification to work properly.
