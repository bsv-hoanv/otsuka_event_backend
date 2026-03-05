# Project Setup Guide - Otsuka Event Backend

## 🚀 Khởi Động Nhanh (Quick Start)

### 1. Cài Đặt Dependencies
```bash
cd /Users/hoanv/Workspace/OtsukaEvent/otsuka_event_backend
composer install
```

### 2. Tạo Environment File
```bash
cp .env.example .env
```

### 3. Sinh Application Key
```bash
php artisan key:generate
```

### 4. Cấu Hình Database

Chỉnh sửa file `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=otsuka_event
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 5. Chạy Migrations
```bash
php artisan migrate
```

### 6. Khởi Động Server
```bash
php artisan serve
```

Server sẽ chạy tại: `http://localhost:8000`

API base URL: `http://localhost:8000/api`

---

## 📁 Cấu Trúc Thư Mục

```
otsuka_event_backend/
├── app/
│   ├── Contracts/
│   │   └── RepositoryInterface.php         # Base interface cho repositories
│   ├── Exceptions/                         # Custom exceptions
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Controller.php
│   │   │   └── EventController.php        # API controller cho events
│   │   ├── Requests/
│   │   │   ├── StoreEventRequest.php      # Validation cho tạo event
│   │   │   └── UpdateEventRequest.php     # Validation cho cập nhật event
│   │   └── Resources/
│   │       ├── EventResource.php          # Transform event model to JSON
│   │       └── EventCollection.php        # Collection resource
│   ├── Models/
│   │   ├── Event.php                      # Event model
│   │   └── User.php                       # User model
│   ├── Repositories/
│   │   ├── BaseRepository.php             # Repository pattern base class
│   │   └── EventRepository.php            # Event repository implementation
│   ├── Services/
│   │   ├── BaseService.php                # Service layer base class
│   │   └── EventService.php               # Event business logic
│   └── Traits/
│       └── ApiResponseTrait.php           # API response helper trait
│
├── database/
│   ├── migrations/
│   │   ├── 2014_10_12_000000_create_users_table.php
│   │   ├── 2014_10_12_100000_create_password_reset_tokens_table.php
│   │   └── 2026_03_05_092310_create_events_table.php  # Events schema
│   ├── seeders/
│   └── factories/
│
├── routes/
│   ├── api.php                            # API routes với event endpoints
│   └── web.php                            # Web routes
│
├── config/                                # Configuration files
│
├── public/                                # Public files
│
├── storage/                               # Storage for logs, cache, etc.
│
├── tests/                                 # Tests
│
├── README.md                              # Project overview
├── ARCHITECTURE.md                        # Architecture documentation
├── API_DOCUMENTATION.md                   # API documentation
├── PROJECT_STRUCTURE.md                   # This file
│
├── .env.example                           # Environment template
├── .gitignore                             # Git ignore rules
├── composer.json                          # Composer dependencies
├── composer.lock                          # Composer lock file
├── artisan                                # Laravel CLI
└── package.json                           # Node dependencies (optional)
```

---

## 🏗️ Architecture Overview

### Layer Structure

```
┌──────────────────────────────────────────┐
│          HTTP Requests                   │
└──────────────────────────────────────────┘
              ↓
┌──────────────────────────────────────────┐
│     EventController                      │ ← Controller Layer
│     (HTTP Routing & Handling)            │
└──────────────────────────────────────────┘
              ↓
┌──────────────────────────────────────────┐
│     StoreEventRequest                    │ ← Validation Layer
│     UpdateEventRequest                   │
│     (Input Validation)                   │
└──────────────────────────────────────────┘
              ↓
┌──────────────────────────────────────────┐
│     EventService                         │ ← Service Layer
│     (Business Logic)                     │
└──────────────────────────────────────────┘
              ↓
┌──────────────────────────────────────────┐
│     EventRepository                      │ ← Repository Layer
│     (Data Access)                        │
└──────────────────────────────────────────┘
              ↓
┌──────────────────────────────────────────┐
│     Event Model                          │ ← Model Layer
│     (Eloquent ORM)                       │
└──────────────────────────────────────────┘
              ↓
┌──────────────────────────────────────────┐
│     Database                             │ ← Persistence Layer
│     (MySQL/PostgreSQL)                   │
└──────────────────────────────────────────┘
              ↓
┌──────────────────────────────────────────┐
│     EventResource                        │ ← Transformation Layer
│     EventCollection                      │
│     (JSON Response)                      │
└──────────────────────────────────────────┘
              ↓
┌──────────────────────────────────────────┐
│     HTTP Responses                       │
└──────────────────────────────────────────┘
```

---

## 📋 Key Components

### 1. Service Layer (`app/Services/`)
- **Purpose**: Contain business logic and application rules
- **Files**: `BaseService.php`, `EventService.php`
- **Usage**:
  ```php
  $eventService = new EventService();
  $events = $eventService->getActiveEvents(15);
  $event = $eventService->createEvent($data);
  ```

### 2. Repository Pattern (`app/Repositories/`)
- **Purpose**: Abstract data access logic
- **Files**: `BaseRepository.php`, `EventRepository.php`
- **Methods**:
  - `getAll()` - Get all records
  - `findById($id)` - Get single record
  - `create(array $data)` - Create new record
  - `update($id, array $data)` - Update record
  - `delete($id)` - Delete record
  - `paginate($perPage)` - Get paginated records
  - `findByCriteria(array $criteria)` - Filter by criteria

### 3. FormRequest Validation (`app/Http/Requests/`)
- **Purpose**: Centralized input validation
- **Files**: `StoreEventRequest.php`, `UpdateEventRequest.php`
- **Features**:
  - Automatic validation
  - Custom error messages
  - Authorization checks
  - Data sanitization

### 4. API Resources (`app/Http/Resources/`)
- **Purpose**: Transform models to JSON response
- **Files**: `EventResource.php`, `EventCollection.php`
- **Features**:
  - Consistent response formatting
  - Calculated fields (e.g., `available_spots`)
  - Date formatting
  - Conditional fields

---

## 🔗 API Routes

All routes are prefixed with `/api` and are defined in `routes/api.php`:

```php
// Get all events
GET /api/events

// Create new event
POST /api/events

// Get single event
GET /api/events/{id}

// Update event
PUT /api/events/{id}

// Delete event
DELETE /api/events/{id}

// Get active events
GET /api/events/active

// Get upcoming events
GET /api/events/upcoming

// Search events
GET /api/events/search?q=keyword
```

---

## 💾 Database Schema

### Events Table

| Column | Type | Notes |
|--------|------|-------|
| id | BIGINT | Primary key, auto-increment |
| title | VARCHAR(255) | Unique, required |
| description | TEXT | Required, min 10 chars |
| start_date | DATETIME | Required, after today |
| end_date | DATETIME | Required, after start_date |
| location | VARCHAR(255) | Required |
| image | VARCHAR(255) | Optional |
| status | ENUM | active, inactive, draft |
| capacity | INTEGER | Min 1 |
| registration_count | INTEGER | Default 0 |
| deleted_at | DATETIME | Soft delete (nullable) |
| created_at | DATETIME | Timestamp |
| updated_at | DATETIME | Timestamp |

---

## 🧪 Testing API

### Using cURL

```bash
# Get all events
curl -X GET "http://localhost:8000/api/events"

# Create event
curl -X POST "http://localhost:8000/api/events" \
  -H "Content-Type: application/json" \
  -d '{
    "title": "Test Event",
    "description": "This is a test event description",
    "start_date": "2026-05-15 09:00:00",
    "end_date": "2026-05-17 18:00:00",
    "location": "Ho Chi Minh City",
    "status": "active",
    "capacity": 100
  }'

# Get single event
curl -X GET "http://localhost:8000/api/events/1"

# Update event
curl -X PUT "http://localhost:8000/api/events/1" \
  -H "Content-Type: application/json" \
  -d '{"title": "Updated Title"}'

# Delete event
curl -X DELETE "http://localhost:8000/api/events/1"

# Get active events
curl -X GET "http://localhost:8000/api/events/active"

# Get upcoming events
curl -X GET "http://localhost:8000/api/events/upcoming"

# Search events
curl -X GET "http://localhost:8000/api/events/search?q=Laravel"
```

### Using Postman

1. Import API collection from `API_DOCUMENTATION.md`
2. Set environment variable: `base_url = http://localhost:8000/api`
3. Create requests following the endpoint documentation

---

## 📦 Adding New Entities

Follow this pattern to add a new entity (e.g., User):

### Step 1: Create Model
```bash
php artisan make:model User
```

### Step 2: Create Migration
```bash
php artisan make:migration create_users_table
```

### Step 3: Create Repository
```php
// app/Repositories/UserRepository.php
class UserRepository extends BaseRepository
{
    public function getModel()
    {
        return new User();
    }
}
```

### Step 4: Create Service
```php
// app/Services/UserService.php
class UserService extends BaseService
{
    public function getRepository(): RepositoryInterface
    {
        return new UserRepository();
    }
}
```

### Step 5: Create FormRequests
```bash
php artisan make:request StoreUserRequest
php artisan make:request UpdateUserRequest
```

### Step 6: Create Resources
```php
// app/Http/Resources/UserResource.php
// app/Http/Resources/UserCollection.php
```

### Step 7: Create Controller
```bash
php artisan make:controller UserController
```

### Step 8: Register Routes
```php
// routes/api.php
Route::apiResource('users', UserController::class);
```

---

## 🛠️ Common Commands

```bash
# Run server
php artisan serve

# Create model with migration
php artisan make:model Post -m

# Create migration
php artisan make:migration create_posts_table

# Run migrations
php artisan migrate

# Rollback migrations
php artisan migrate:rollback

# Create seeder
php artisan make:seeder PostSeeder

# Run seeders
php artisan db:seed

# Create controller
php artisan make:controller PostController

# Create form request
php artisan make:request StorePostRequest

# Create resource
php artisan make:resource PostResource

# Cache routes
php artisan route:cache

# Clear all cache
php artisan cache:clear

# Generate documentation
php artisan tinker  # Interactive shell
```

---

## ✅ Checklist Trước Khi Deploy

- [ ] Tất cả migrations đã chạy
- [ ] Database được cấu hình đúng
- [ ] `.env` file được tạo với các giá trị chính xác
- [ ] Application key được sinh
- [ ] Tất cả dependencies được cài đặt
- [ ] API routes được đăng ký
- [ ] Models, Services, Repositories được tạo
- [ ] FormRequests được tạo
- [ ] Resources được tạo
- [ ] Controllers được tạo
- [ ] Tất cả validation rules được kiểm tra
- [ ] Error handling được thực hiện
- [ ] Tests được chạy
- [ ] Documentation được cập nhật

---

## 📚 Resources

- [Laravel Documentation](https://laravel.com/docs)
- [Eloquent ORM](https://laravel.com/docs/eloquent)
- [API Resources](https://laravel.com/docs/eloquent-resources)
- [Form Requests](https://laravel.com/docs/validation#form-request-validation)
- [Routing](https://laravel.com/docs/routing)

---

## 📧 Support & Documentation

- **README.md**: Project overview
- **ARCHITECTURE.md**: Detailed architecture explanation
- **API_DOCUMENTATION.md**: Complete API reference
- **PROJECT_STRUCTURE.md**: This file

---

**Created**: 2026-03-05  
**Laravel Version**: 12  
**PHP Version**: 8.3+
