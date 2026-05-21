<p align="center">
  <img src="https://img.shields.io/badge/EduSmart-Learning%20Platform-4F46E5?style=for-the-badge&logo=bookstack&logoColor=white" alt="EduSmart">
</p>

<h1 align="center">📚 EduSmart — Smart Education Web Platform</h1>

<p align="center">
  A modern, feature-rich Learning Management System built with <strong>Laravel 10</strong>, <strong>Bootstrap 5</strong>, and <strong>Alpine.js</strong>.<br>
  Designed for educators and students with real-time notifications, quiz management, doubt resolution, and more.
</p>

<p align="center">
  <img src="https://img.shields.io/badge/PHP-8.1.25-777BB4?logo=php&logoColor=white" alt="PHP">
  <img src="https://img.shields.io/badge/Laravel-10.x-FF2D20?logo=laravel&logoColor=white" alt="Laravel">
  <img src="https://img.shields.io/badge/Bootstrap-5.3-7952B3?logo=bootstrap&logoColor=white" alt="Bootstrap">
  <img src="https://img.shields.io/badge/Alpine.js-3.x-8BC0D0?logo=alpine.js&logoColor=white" alt="Alpine.js">
  <img src="https://img.shields.io/badge/MySQL-8.0-4479A1?logo=mysql&logoColor=white" alt="MySQL">
</p>

---

## 📋 Requirements

| Software | Version | Notes |
|----------|---------|-------|
| **PHP** | 8.1.25+ | Bundled with XAMPP |
| **XAMPP** | 8.1.25+ | Apache + MySQL + PHP |
| **Composer** | 2.x | PHP dependency manager |
| **Node.js** | 16.x+ | For Vite asset compilation (optional) |
| **MySQL** | 8.0+ | Bundled with XAMPP |

---

## 🚀 Installation Guide (Windows + XAMPP)

### Step 1 — Install Prerequisites

1. **Download and install [XAMPP](https://www.apachefriends.org/)** (PHP 8.1.25 version recommended).
2. **Download and install [Composer](https://getcomposer.org/download/)**.
3. Make sure `php` and `composer` are available in your system PATH.

### Step 2 — Clone the Project

```bash
cd C:\xampp\htdocs
git clone https://github.com/your-username/EduSmart.git
cd EduSmart
```

Or download and extract the ZIP file into `C:\xampp\htdocs\EduSmart`.

### Step 3 — Install PHP Dependencies

```bash
composer install
```

### Step 4 — Environment Configuration

Copy the example environment file and generate the application key:

```bash
copy .env.example .env
php artisan key:generate
```

### Step 5 — Configure `.env` for Local MySQL

Open the `.env` file and update the database settings:

```env
APP_NAME=EduSmart
APP_URL=http://localhost/EduSmart/public

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=edusmart
DB_USERNAME=root
DB_PASSWORD=
```

### Step 6 — Create the Database

1. Open **XAMPP Control Panel** and start **Apache** and **MySQL**.
2. Open [phpMyAdmin](http://localhost/phpmyadmin) in your browser.
3. Create a new database named `edusmart` (utf8mb4_unicode_ci collation).

### Step 7 — Run Migrations & Seed Data

```bash
php artisan migrate --seed
```

This will:
- Create all required database tables.
- Seed demo subjects (Math, Science, Physics, English, History).
- Create demo educator and student accounts.
- Populate sample quizzes, online classes, and notices.

### Step 8 — Start the Application

**Option A — Using Artisan Serve (Recommended):**
```bash
php artisan serve
```
Then visit: [http://127.0.0.1:8000](http://127.0.0.1:8000)

**Option B — Using XAMPP Apache:**
Visit: [http://localhost/EduSmart/public](http://localhost/EduSmart/public)

### Step 9 — Compile Frontend Assets (Optional)

```bash
npm install
npm run dev
```

---

## 🔑 Demo Login Credentials

| Role | Email | Password |
|------|-------|----------|
| **Educator** | `educator@demo.com` | `password` |
| **Student** | `student@demo.com` | `password` |

---

## ✨ Features

### 🎓 Educator Panel
- **Dashboard** — Overview of quizzes, classes, students, and recent activity
- **Quiz Management** — Create, edit, and delete quizzes with multiple-choice questions
- **Question Builder** — Add questions with 4 options, correct answer, and custom marks
- **Display Modes** — Show all questions at once or one-at-a-time
- **Online Classes** — Schedule and manage virtual classes with meeting links
- **Doubt Management** — View and reply to student doubts/queries
- **Notice Board** — Create and publish notices for students
- **Student Notifications** — Automatic notifications when quizzes are assigned

### 📖 Student Panel
- **Dashboard** — Personalized overview with upcoming quizzes and classes
- **Quiz Attempts** — Take quizzes with timer support and deadline enforcement
- **Results & Review** — View scores, correct answers, and attempt history
- **Online Classes** — View scheduled classes and join via meeting links
- **Doubt Forum** — Ask doubts and receive educator responses
- **Notice Board** — View published notices with scrolling ticker
- **Progress Tracking** — Track quiz performance and learning progress

### 🔐 Authentication & Security
- **Registration** — Role-based registration (Student/Educator)
- **Login** — Secure login with remember-me functionality
- **Password Reset** — Complete forgot password → email link → reset flow
- **Role Middleware** — Route protection based on user roles
- **CSRF Protection** — All forms protected against cross-site request forgery

### 🔔 Notifications System
- **Real-time Bell** — Notification bell icon with unread badge count
- **Dropdown Preview** — Quick view of latest 5 notifications
- **Mark as Read** — Mark individual or all notifications as read
- **Full Page** — Dedicated notifications page with full history

### 🎨 UI/UX
- **Modern Design** — Clean, premium interface with gradient accents
- **Responsive Layout** — Fully responsive sidebar + topbar layout
- **Alpine.js Interactivity** — Dynamic dropdowns, toggles, and form interactions
- **Bootstrap 5** — Consistent styling with utility-first approach
- **Bootstrap Icons** — Rich iconography throughout the application
- **Notice Ticker** — Animated scrolling notice bar on dashboards

---

## 🗂️ Project Structure

```
EduSmart/
├── app/
│   ├── Http/Controllers/
│   │   ├── Auth/           # Login, Register, Password Reset
│   │   ├── Educator/       # Quiz, Class, Doubt, Notice management
│   │   ├── Student/        # Quiz attempts, Classes, Doubts, Progress
│   │   └── NotificationController.php
│   ├── Models/             # User, Quiz, Question, QuizAttempt, etc.
│   └── Notifications/      # QuizAssigned notification
├── database/
│   ├── migrations/         # All table schemas
│   └── seeders/            # Demo data seeders
├── resources/views/
│   ├── auth/               # Login, Register, Forgot/Reset Password
│   ├── components/         # Reusable Blade components
│   ├── educator/           # Educator panel views
│   ├── layouts/            # App, Educator, Student layouts
│   ├── notifications/      # Notification pages
│   └── student/            # Student panel views
└── routes/web.php          # All application routes
```

---

## 🛠️ Useful Artisan Commands

```bash
# Clear all caches
php artisan optimize:clear

# Re-run migrations (WARNING: drops all tables)
php artisan migrate:fresh --seed

# List all routes
php artisan route:list

# Create a new controller
php artisan make:controller NameController

# Create a new model with migration
php artisan make:model ModelName -m
```

---

## 📄 License

This project is open-sourced software built for educational purposes.

---

<p align="center">
  Built with ❤️ using <strong>Laravel 10</strong> | <strong>EduSmart — Smart Education Web Platform</strong>
</p>
