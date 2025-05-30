# Laravel 11 Breeze Login & Post CRUD Project

## Overview

This Laravel 11 project implements user authentication using Laravel Breeze and a post CRUD system where only authenticated users can create, edit, and delete posts. The project adheres strictly to modern Laravel practices and design patterns including Repository Pattern, Service Layer, Policies, and more.

---

## Features

- User Authentication via Laravel Breeze
- Post CRUD (Create, Read, Update, Delete) operations
- Only logged-in users can create and manage posts
- Uses Laravel 11 latest features like route attributes, typed bootstrapping
- Repository Pattern & Service Layer for clean separation of concerns
- Form Requests for validation
- Traits for reusable logic
- Policies & Gates for authorization
- Eloquent ORM for database interactions
- Ajax Datatables (Yajra) with server-side pagination, sorting, filtering, and search
- Laravel Components and view partials for reusability
- SOLID principles throughout the codebase

---

## Requirements

- PHP 8.2+
- Composer
- MySQL or any supported database

---

## Installation

1. **Clone the repository**

    ```bash
    git clone https://github.com/yourusername/laravel11-breeze-postcrud.git
    cd laravel11-breeze-postcrud
    ```

2. **Install PHP dependencies**

    ```bash
    composer install
    ```

3. **Copy .env file**

    ```bash
    cp .env.example .env
    ```

4. **Configure your `.env`**

    Update the database credentials and other settings in the `.env` file:

    ```env
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=your_database
    DB_USERNAME=your_db_user
    DB_PASSWORD=your_db_password
    ```

5. **Generate application key**

    ```bash
    php artisan key:generate
    ```

6. **Run migrations**

    ```bash
    php artisan migrate
    ```

---

## Usage

- Start the local development server:

    ```bash
    php artisan serve
    ```

- Visit `http://localhost:8000` in your browser
- Register or login to access post management features

---

## Design Patterns & Architecture

### Repository Pattern
- Abstracts database queries from the controllers and services.
- All database operations related to Posts and Users are handled via repositories.

### Service Layer
- Business logic is encapsulated in service classes.
- Controllers delegate work to service classes for clarity and maintainability.

### Form Requests
- Validation logic is handled via Laravel Form Requests for clean and reusable validation.

### Traits
- Reusable code blocks (e.g., for common model methods) are implemented as traits.

### Policies & Gates
- Authorization logic uses Policies for Posts and Gates for any additional permissions.

### Eloquent ORM
- Leveraged fully for all database interactions with relationships, scopes, and eager loading.

### Ajax Datatables (Yajra)
- Posts and Users are displayed with server-side pagination, search, sorting, and filtering via AJAX.

### Code Quality
- Uses Laravel Components and view partials for UI reusability.
- Adheres to SOLID principles for maintainable, testable, and extensible code.

---

## Folder Structure Highlights

- `app/Repositories` — Repository classes
- `app/Services` — Service layer classes
- `app/Policies` — Authorization policies
- `app/Http/Requests` — Form request validation
- `app/Traits` — Reusable traits
- `resources/views/components` — Laravel Blade components
- `resources/views/posts` — Post CRUD views with partials
- `routes/web.php` — Routes using Laravel 11 route attributes

---

## Additional Commands

- Run tests (if any):

    ```bash
    php artisan test
    ```

- Clear caches:

    ```bash
    php artisan cache:clear
    php artisan config:clear
    php artisan route:clear
    php artisan view:clear
    ```

---

## Notes

- Make sure your database is created and credentials are set correctly.
- Adjust `.env` settings for mail or other services if needed.

---

If you face any issues or have questions, feel free to open an issue or contact the maintainer.

---

Thanks for using this Laravel 11 project! Don’t forget to stay hydrated! 💧
