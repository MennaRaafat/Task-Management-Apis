# Task Management API

A multi-tenant Task Management REST API built with Laravel.

## Features

- Multi-tenant architecture
- Token authentication using Laravel Sanctum
- CRUD operations for tasks
- Search tasks by title
- Filter tasks by status
- Pagination
- Redis caching
- Queue jobs
- Task creation logging
- Repository Pattern
- Service Layer
- API Resources
- Form Request Validation
- Authorization using Laravel Policies
- Global API Exception Handling
- Database Transactions

---

## Tech Stack

- Laravel
- MySQL
- Redis
- Laravel Sanctum
- Laravel Queues

---

## Architecture

```
Controller
    ↓
Service
    ↓
Repository
    ↓
Model
```

Responsibilities:

- **Controllers**
    - Receive requests
    - Return API responses

- **Services**
    - Business logic
    - Transactions
    - Cache invalidation
    - Dispatch queue jobs

- **Repositories**
    - Database operations only

---

## Authentication

Authentication is handled using Laravel Sanctum.

### Register

```
POST /api/register
```

### Login

```
POST /api/login
```

Authenticated requests require:

```
Authorization: Bearer {token}
```

---

## Task Endpoints

### List Tasks

```
GET /api/tasks
```

Supports:

| Query | Description |
|--------|-------------|
| search | Search by title |
| status | Filter by status |
| page | Pagination page |

Example

```
GET /api/tasks?status=todo&search=meeting&page=2&per_page=10
```

---

### Show Task

```
GET /api/tasks/{id}
```

---

### Create Task

```
POST /api/tasks
```

Example

```json
{
    "title": "Finish assessment",
    "description": "Complete Laravel project",
    "status": "todo"
}
```

---

### Update Task

```
PUT /api/tasks/{id}
```

---

### Delete Task

```
DELETE /api/tasks/{id}
```

---

## Authorization

Task access is protected using Laravel Policies.

A user can only access tasks that belong to their tenant.

Unauthorized operations return

```json
{
    "success": false,
    "message": "Forbidden."
}
```

---

## Validation

Validation is implemented using Form Requests.

Examples:

- StoreTaskRequest
- UpdateTaskRequest
- LoginRequest
- RegisterRequest
- SearchTaskRequest

---

## API Response Format

Successful response

```json
{
    "success": true,
    "message": "Task created successfully.",
    "data": {}
}
```

Validation error

```json
{
    "success": false,
    "message": "Validation failed.",
    "errors": {}
}
```

Unauthorized

```json
{
    "success": false,
    "message": "Unauthenticated."
}
```

Forbidden

```json
{
    "success": false,
    "message": "Forbidden."
}
```

Not Found

```json
{
    "success": false,
    "message": "Resource not found."
}
```

---

## Caching

Task listing responses are cached using Redis.

Cache keys include:

- tenant
- search filter
- status filter
- page

Cache is invalidated after:

- Task creation
- Task update
- Task deletion

---

## Queue

Task creation dispatches a queued job:

```
LogTaskCreated
```

The job logs successful task creation after the database transaction commits.

Run the worker

```
php artisan queue:work
```

---

## Exception Handling

Global API exception handling returns consistent JSON responses for:

- ValidationException
- AuthenticationException
- AuthorizationException
- ModelNotFoundException
- Route Not Found
- Method Not Allowed
- Internal Server Errors

---

## Installation

Clone the repository

```bash
git clone <repository-url>
```

Install dependencies

```bash
composer install
```

Copy environment

```bash
cp .env.example .env
```

Generate key

```bash
php artisan key:generate
```

Run migrations

```bash
php artisan migrate
```

Install Sanctum (if needed)

```bash
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
```

Start Redis

```bash
redis-server
```

Start queue worker

```bash
php artisan queue:work
```

Run the application

```bash
php artisan serve
```

---

## Testing

Run

```bash
php artisan test
```

---

## Project Structure

```
app
├── Exceptions
├── Helpers
├── Http
│   ├── Controllers
│   ├── Requests
│   └── Resources
├── Jobs
├── Models
├── Policies
├── Repositories
├── Services
```

---

## Design Decisions

- Repository Pattern separates data access from business logic.
- Service Layer centralizes business rules.
- Redis is used for caching task listings.
- Laravel Policies enforce tenant-based authorization.
- Queue jobs handle asynchronous logging.
- Database transactions ensure consistency for critical operations.
- API Resources provide consistent serialization.
- Global exception handling ensures standardized JSON responses.