# Laravel Student CRUD

A simple Student Management web application built with **Laravel 12** that demonstrates full Create, Read, Update, and Delete (CRUD) operations.

---

## Table of Contents

1. [Features](#features)
2. [Requirements](#requirements)
3. [Project Structure](#project-structure)
4. [Setup & Installation](#setup--installation)
5. [Database](#database)
6. [How It Works](#how-it-works)
7. [Routes](#routes)
8. [Running the App](#running-the-app)
9. [Running Tests](#running-tests)

---

## Features

- List all students in a table
- Add a new student with validation
- Edit and update an existing student
- Delete a student
- Flash success messages after every action
- Form validation (required fields, unique email, valid status)

---

## Requirements

| Requirement | Version |
|-------------|---------|
| PHP | 8.2 or higher |
| Composer | 2.x |
| Node.js & npm | 18+ |
| Laravel | 12.x |
| Database | SQLite (default) or MySQL / MariaDB |

---

## Project Structure

```
laravel-crudd/
│
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       └── StudentController.php   ← All CRUD logic
│   └── Models/
│       └── Student.php                 ← Student Eloquent model
│
├── database/
│   ├── migrations/
│   │   └── 2026_01_20_..._create_students_table.php  ← Table schema
│   ├── database.sqlite                 ← SQLite database (default)
│   └── laravel_crud.sql                ← MySQL dump (optional import)
│
├── resources/
│   └── views/
│       └── students/
│           ├── index.blade.php         ← List all students
│           ├── create.blade.php        ← Add new student form
│           └── edit.blade.php          ← Edit student form
│
├── routes/
│   └── web.php                         ← App routes
│
├── .env.example                        ← Environment config template
├── composer.json                       ← PHP dependencies
└── package.json                        ← JS dependencies (Vite)
```

---

## Setup & Installation

### Step 1 — Clone or copy the project

```bash
git clone <your-repo-url> laravel-crudd
cd laravel-crudd
```

### Step 2 — Install PHP dependencies

```bash
composer install
```

### Step 3 — Create the environment file

```bash
cp .env.example .env
php artisan key:generate
```

### Step 4 — Configure the database

**Option A — SQLite (default, zero config)**

The `.env.example` is already set to SQLite. Just create the file:

```bash
touch database/database.sqlite
```

**Option B — MySQL**

Open `.env` and update these lines:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_crud
DB_USERNAME=root
DB_PASSWORD=your_password
```

Then create the database in MySQL:

```sql
CREATE DATABASE laravel_crud CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

You can also import the included SQL dump instead of running migrations:

```bash
mysql -u root -p laravel_crud < database/laravel_crud.sql
```

### Step 5 — Run migrations

```bash
php artisan migrate
```

### Step 6 — Install frontend assets

```bash
npm install
npm run build
```

---

## Database

The `students` table is created by the migration and has these columns:

| Column | Type | Notes |
|--------|------|-------|
| `id` | bigint | Auto-increment primary key |
| `name` | string | Required |
| `email` | string | Required, unique |
| `class` | string | Required |
| `subjects` | string | Required (comma-separated) |
| `status` | string | `active` or `inactive` |
| `created_at` | timestamp | Auto-managed by Laravel |
| `updated_at` | timestamp | Auto-managed by Laravel |

---

## How It Works

### Model — `app/Models/Student.php`

The `Student` model extends Eloquent and uses `$fillable` to allow mass assignment for all five student fields.

### Controller — `app/Http/Controllers/StudentController.php`

| Method | Action |
|--------|--------|
| `index()` | Fetches all students and passes them to the list view |
| `create()` | Returns the create form view |
| `store()` | Validates input, creates a new student, redirects with success message |
| `edit($id)` | Finds student by ID, returns the edit form pre-filled |
| `update($id)` | Validates input, updates the student, redirects with success message |
| `destroy($id)` | Deletes the student, redirects with success message |

### Validation Rules

| Field | Rules |
|-------|-------|
| `name` | required |
| `email` | required, valid email, unique in `students` table |
| `class` | required |
| `subjects` | required |
| `status` | required, must be `active` or `inactive` |

---

## Routes

Defined in `routes/web.php` using Laravel's resourceful routing:

```
GET    /                    → redirects to /students
GET    /students            → students.index   (list all)
GET    /students/create     → students.create  (add form)
POST   /students            → students.store   (save new)
GET    /students/{id}/edit  → students.edit    (edit form)
PUT    /students/{id}       → students.update  (save edit)
DELETE /students/{id}       → students.destroy (delete)
```

You can view all routes with:

```bash
php artisan route:list
```

---

## Running the App

### Development (with Vite hot-reload)

```bash
composer run dev
```

This starts the Laravel server, queue worker, log watcher, and Vite dev server all together.

### Or start manually

```bash
php artisan serve
```

Then open your browser at: **http://localhost:8000**

The root `/` redirects automatically to the student list at `/students`.

---

## Running Tests

```bash
composer run test
# or
php artisan test
```
