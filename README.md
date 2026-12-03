# Library Management System API

A clean, production-ready RESTful API built with **Laravel** for managing library categories and books, designed around **SOLID principles**, the **Repository Pattern**, standardized JSON responses, and token-based authentication via **Laravel Sanctum**.

---

## Key Features & Architecture

- **Repository Design Pattern:** Decouples business logic from Eloquent ORM using contracts (`BaseRepositoryInterface`, `CategoryRepositoryInterface`, `BookRepositoryInterface`) and concrete implementations bound via `AppServiceProvider`.
- **Standardized API Responses:** Global `ApiResponseTrait` providing uniform JSON envelopes (`status`, `message`, `data`, `errors`, and pagination `meta`) across all endpoints.
- **Request Validation Layer:** Dedicated `FormRequest` classes extending a unified `BaseApiRequest` to enforce strict input & query parameter rules and return consistent `422` JSON validation errors.
- **API Resource Transformation:** `UserResource`, `CategoryResource`, and `BookResource` decouple database schemas from exposed JSON payloads.
- **Global Exception Handling:** Configured in `bootstrap/app.php` to intercept `401 Unauthenticated` and `404 Not Found` exceptions on `api/*` routes and return clean JSON responses instead of HTML redirects or stack traces.
- **Search, Filtering & Pagination:** Supports case-insensitive search across book titles and authors, category filtering, and bounded pagination (`per_page` between `1` and `50`).
- **Referential Integrity & Business Rules:** Prevents deleting categories that still have associated books (`409 Conflict`) alongside database-level foreign key constraints (`restrictOnDelete`).
- **Automated Feature Testing:** Full end-to-end test suite (`LibraryApiFlowTest`) covering authentication, CRUD workflows, validation edge cases, and token revocation.

---

## Tech Stack

- **Framework:** Laravel (PHP 8.2+)
- **Authentication:** Laravel Sanctum
- **Database:** MySQL (SQLite `:memory:` for automated tests)
- **API Testing:** PHPUnit Feature Tests & Postman Collection v2.1

---

## Project Structure

```text
app/
├── Http/
│   ├── Controllers/Api/
│   │   ├── AuthController.php
│   │   ├── BookController.php
│   │   └── CategoryController.php
│   ├── Requests/
│   │   ├── BaseApiRequest.php
│   │   ├── Auth/
│   │   ├── Book/
│   │   └── Category/
│   └── Resources/
│       ├── BookResource.php
│       ├── CategoryResource.php
│       └── UserResource.php
├── Models/
│   ├── Book.php
│   ├── Category.php
│   └── User.php
├── Repositories/
│   ├── Interfaces/
│   └── Eloquent/
└── Traits/
    └── ApiResponseTrait.php
postman/
└── library_management_system.postman_collection.json
tests/Feature/
└── LibraryApiFlowTest.php