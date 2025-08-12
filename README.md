# 🗂 Simple Task Management System with User Roles

A web-based internal task management application built with **Laravel 10**, **Bootstrap 5**, and **Blade templates**.  
The system allows role-based access for **Admins**, **Managers**, and **Employees** to create, assign, and manage projects and tasks.  
Includes **authentication**, **authorization**, **testing**, and a **GitHub Actions CI/CD pipeline**.

---

## 📌 Project Overview

This project is designed for a small company to manage projects and tasks internally.  
Key features:

- **User Authentication** (Laravel Breeze)
- **Role-based Access Control** using Spatie Permission
- **Projects**: Create, list, update, archive
- **Tasks**: Create, assign to employees, update status
- **Dashboard**: Overview of tasks by status
- **Responsive UI** with Bootstrap 5
- **Unit & Feature Tests**
- **GitHub Actions CI/CD** to run tests on push and simulate deploy

---

## ⚙️ Requirements

- **PHP**: >= 8.1
- **Composer**: >= 2.x
- **MySQL**: >= 8.0 (or PostgreSQL)
- **Node.js**: >= 18.x
- **npm**: >= 9.x
- **Git**: >= 2.3
- (Optional) Docker for local dev

---

## 🚀 Setup Instructions

1. **Clone repository**
    ```bash
    git clone https://github.com/your-username/task-manager.git
    cd task-manager
    ```

2. **Install dependencies**
    ```bash
    composer install
    npm install
    ```

3. **Environment configuration**
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

4. **Database setup**
    - Update `.env` with your database credentials.
    - Run migrations and seed initial data (roles, admin account, demo data):
    ```bash
    php artisan migrate --seed
    ```

5. **Build frontend assets**
    ```bash
    npm run build
    ```

6. **Start local development server**
    ```bash
    php artisan serve
    ```

7. **Default Admin Login**
    ```
    Email: admin@example.com
    Password: password
    ```

---

## 🧪 Running Tests

Run the test suite (unit & feature tests):
```bash
php artisan test
