# 🧭 Ticket System Backend (Laravel 12 API)

This is the **backend API** for the Ticket System Application — built with **Laravel 12** and **Sanctum** for authentication.  
It provides endpoints for the frontend or any client to manage tickets, users, and notifications.

---

## 🚀 Features

-   ⚙️ Laravel 12 API backend
-   🔐 Sanctum authentication
-   ⚡ Clean and modular structure for REST API
-   🔧 Easy local setup and migration

---

## 🏗️ Project Setup

### 1️⃣ Prerequisites

Make sure you have installed:

-   **PHP** >= 8.2
-   **Composer** >= 2.6
-   **MySQL** / **SQLite** database
-   **Git**

---

### 2️⃣ Clone Repository & Setup Project

```bash
# Clone the backend repository
git clone https://github.com/thbappy/ticketing-system.git

# Go to backend folder
cd ticket-system-backend

# Install PHP dependencies
composer install

# Copy example environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Run database migrations
php artisan migrate

# Seed initial data (optional)
php artisan db:seed

# Start the Laravel development server
php artisan serve
```
