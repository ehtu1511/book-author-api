# 📚 Book & Author Management System

A clean Laravel 12 REST API for managing Authors and their Books — with token-based authentication (Sanctum), full CRUD, relationship loading, request validation, and feature tests.

---

## Tech Stack

- **PHP** 8.2+
- **Laravel** 12
- **Laravel Sanctum** — API token authentication
- **MySQL** (or SQLite for local dev)
- **PHPUnit** for feature tests

---

## ① Project Creation (from scratch)

Run these commands once to scaffold the project yourself:

```bash
# 1. Create a new Laravel project
composer create-project laravel/laravel book-author-api
cd book-author-api

# 2. Install Laravel Sanctum
composer require laravel/sanctum

# 3. Publish Sanctum config and migration
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"

# 4. Add HasApiTokens trait to app/Models/User.php
#    use Laravel\Sanctum\HasApiTokens;
#    class User extends Authenticatable { use HasApiTokens, ... }

# 5. Generate controllers
php artisan make:controller AuthController
php artisan make:controller AuthorController
php artisan make:controller BookController

# 6. Generate models with migration + factory
php artisan make:model Author -mf
php artisan make:model Book -mf

# 7. Generate Form Requests
php artisan make:request RegisterRequest
php artisan make:request LoginRequest
php artisan make:request StoreAuthorRequest
php artisan make:request UpdateAuthorRequest
php artisan make:request StoreBookRequest
php artisan make:request UpdateBookRequest

# 8. Generate seeder
php artisan make:seeder DatabaseSeeder

# 9. Generate feature tests
php artisan make:test AuthTest
php artisan make:test AuthorTest
php artisan make:test BookTest
```

> After running the above, replace each generated file's content with the code in this repository.

---

## ② Setup Instructions (cloning the repo)

### 1. Clone the repository

```bash
git clone https://github.com/your-username/book-author-api.git
cd book-author-api
```

### 2. Install dependencies

```bash
composer install
```

### 3. Configure environment

```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` with your database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=book_author_db
DB_USERNAME=root
DB_PASSWORD=your_password
```

> **SQLite (no server needed):**
> ```env
> DB_CONNECTION=sqlite
> DB_DATABASE=/absolute/path/to/book-author-api/database/database.sqlite
> ```
> Then run: `touch database/database.sqlite`

### 4. Run migrations

```bash
php artisan migrate
```

### 5. (Optional) Seed sample data

```bash
php artisan db:seed
```

Creates 10 authors each with 1–4 books, plus a demo user.

### 6. Start the development server

```bash
php artisan serve
```

API available at `http://localhost:8000/api`

---

## ③ Running Tests

```bash
php artisan test
```

Verbose output:

```bash
php artisan test --testdox
```

---

## ④ Authentication (Laravel Sanctum)

All `/api/authors` and `/api/books` routes are **protected**. Register or log in to receive a token, then pass it as a `Bearer` token on every request.

### Flow

```
POST /api/auth/register  →  receive token
POST /api/auth/login     →  receive token
GET  /api/authors        →  Authorization: Bearer <token>
POST /api/auth/logout    →  revokes token
```

### Auth Endpoints

| Method | Endpoint             | Auth Required | Description               |
|--------|----------------------|:-------------:|---------------------------|
| POST   | /api/auth/register   | ✗             | Register & receive token  |
| POST   | /api/auth/login      | ✗             | Login & receive token     |
| GET    | /api/auth/me         | ✓             | Get current user profile  |
| POST   | /api/auth/logout     | ✓             | Revoke current token      |

---

### Register

```http
POST /api/auth/register
Content-Type: application/json

{
    "name": "Jane Doe",
    "email": "jane@example.com",
    "password": "secret123",
    "password_confirmation": "secret123"
}
```

**Response 201:**
```json
{
    "message": "Registration successful.",
    "user": { "id": 1, "name": "Jane Doe", "email": "jane@example.com" },
    "token": "1|abc123xyz..."
}
```

---

### Login

```http
POST /api/auth/login
Content-Type: application/json

{
    "email": "jane@example.com",
    "password": "secret123"
}
```

**Response 200:**
```json
{
    "message": "Login successful.",
    "user": { "id": 1, "name": "Jane Doe", "email": "jane@example.com" },
    "token": "2|def456uvw..."
}
```

---

### Using the Token

Include the token as a `Bearer` header on all protected routes:

```http
GET /api/authors
Authorization: Bearer 2|def456uvw...
Accept: application/json
```

---

### Logout

```http
POST /api/auth/logout
Authorization: Bearer 2|def456uvw...
```

**Response 200:**
```json
{ "message": "Logged out successfully." }
```

---

### Auth Validation Rules

| Field                   | Rules                                         |
|-------------------------|-----------------------------------------------|
| name                    | required, string, max 255                     |
| email                   | required, valid email, unique in users table  |
| password                | required, min 8 chars, must be confirmed      |
| password_confirmation   | required, must match password                 |

---

## ⑤ API Reference

> All routes below require `Authorization: Bearer <token>`

### Authors

| Method | Endpoint                  | Description                    |
|--------|---------------------------|--------------------------------|
| GET    | /api/authors              | List all authors (paginated)   |
| POST   | /api/authors              | Create a new author            |
| GET    | /api/authors/{id}         | Show author with their books   |
| PUT    | /api/authors/{id}         | Update an author               |
| DELETE | /api/authors/{id}         | Delete author (cascades books) |
| GET    | /api/authors/{id}/books   | List all books by this author  |

### Books

| Method | Endpoint          | Description                    |
|--------|-------------------|--------------------------------|
| GET    | /api/books        | List all books (paginated)     |
| POST   | /api/books        | Create a new book              |
| GET    | /api/books/{id}   | Show book with author details  |
| PUT    | /api/books/{id}   | Update a book                  |
| DELETE | /api/books/{id}   | Delete a book                  |

**Query filters for GET /api/books:**
- `?genre=Fiction` — filter by genre
- `?author_id=1` — filter by author

---

## ⑥ Example Requests (with auth)

### Create an Author
```http
POST /api/authors
Authorization: Bearer <your-token>
Content-Type: application/json

{
    "name": "George Orwell",
    "email": "orwell@example.com",
    "bio": "English novelist and essayist.",
    "birth_date": "1903-06-25"
}
```

### Create a Book
```http
POST /api/books
Authorization: Bearer <your-token>
Content-Type: application/json

{
    "author_id": 1,
    "title": "Nineteen Eighty-Four",
    "isbn": "978-0-452-28423-4",
    "genre": "Fiction",
    "description": "A dystopian novel set in a totalitarian society.",
    "published_at": "1949-06-08"
}
```

### Partial Update
```http
PUT /api/books/1
Authorization: Bearer <your-token>
Content-Type: application/json

{
    "genre": "Science Fiction"
}
```

---

## ⑦ Validation Rules

### Author

| Field       | Rules                                     |
|-------------|-------------------------------------------|
| name        | required, string, max 255                 |
| email       | required, valid email, unique             |
| bio         | optional, string, max 2000                |
| birth_date  | optional, valid date, must be in the past |

### Book

| Field        | Rules                                  |
|--------------|----------------------------------------|
| author_id    | required, must exist in authors table  |
| title        | required, string, max 255              |
| isbn         | required, string, max 20, unique       |
| description  | optional, string, max 5000             |
| published_at | optional, valid date                   |
| genre        | optional, string, max 100              |

---

## ⑧ Project Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── AuthController.php       # register / login / logout / me
│   │   ├── AuthorController.php     # CRUD for Authors
│   │   └── BookController.php       # CRUD for Books
│   └── Requests/
│       ├── RegisterRequest.php
│       ├── LoginRequest.php
│       ├── StoreAuthorRequest.php
│       ├── UpdateAuthorRequest.php
│       ├── StoreBookRequest.php
│       └── UpdateBookRequest.php
├── Models/
│   ├── User.php                     # HasApiTokens (Sanctum)
│   ├── Author.php                   # hasMany Books
│   └── Book.php                     # belongsTo Author
database/
├── migrations/
│   ├── ..._create_users_table.php
│   ├── ..._create_personal_access_tokens_table.php  (Sanctum)
│   ├── ..._create_authors_table.php
│   └── ..._create_books_table.php   # FK + cascade delete
├── factories/
│   ├── AuthorFactory.php
│   └── BookFactory.php
└── seeders/
    └── DatabaseSeeder.php
routes/
└── api.php                          # public auth + auth:sanctum protected groups
tests/Feature/
├── AuthorTest.php                   # 8 tests
└── BookTest.php                     # 9 tests
```

---

## ⑨ Design Decisions

- **Sanctum token auth** — stateless API token approach; each login revokes all previous tokens (single-session policy).
- **Public vs protected** — only register and login are public; all data endpoints require a valid token.
- **Cascade deletes** — deleting an author automatically removes all their books at the database level via foreign key constraint.
- **`sometimes` validation** — `UPDATE` requests accept partial payloads without requiring all fields to be resent.
- **Eager loading** — `show()` endpoints load relationships to prevent N+1 queries.
- **Pagination** — all list endpoints return 10 results per page for scalability.
- **Form Request classes** — all validation is separated from controllers for readability and reuse.

---

## Submission

**Name:** Mohammad Ehtesham 
**Date of Submission:** March 13, 2026  
**Current Location:** Kolkata, Country