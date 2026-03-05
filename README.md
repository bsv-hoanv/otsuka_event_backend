# Otsuka Event Backend - Laravel 12

Một dự án backend được xây dựng bằng Laravel 12 với kiến trúc phân tầng, bao gồm Service Layer, Repository Pattern, FormRequest validation, và API Resources.

## 🏗️ Kiến Trúc Dự Án

```
app/
├── Contracts/              # Interfaces/Contracts cho Repository
├── Exceptions/             # Custom exceptions
├── Http/
│   ├── Controllers/        # API Controllers
│   ├── Requests/           # FormRequest validation
│   └── Resources/          # API Resources
├── Models/                 # Eloquent Models
├── Repositories/           # Repository Pattern
├── Services/               # Business Logic Layer
└── Traits/                 # Reusable traits
```

## 📋 Các Thành Phần Chính

### 1. **Service Layer** (`app/Services/`)
- **BaseService**: Lớp cơ sở cho tất cả các Service
- **EventService**: Business logic cho Event

### 2. **Repository Pattern** (`app/Repositories/`)
- **RepositoryInterface**: Interface định nghĩa các phương thức
- **BaseRepository**: Lớp cơ sở implement các CRUD operations
- **EventRepository**: Repository cho Event model

### 3. **FormRequest Validation** (`app/Http/Requests/`)
- **StoreEventRequest**: Validate dữ liệu khi tạo event
- **UpdateEventRequest**: Validate dữ liệu khi cập nhật event

### 4. **API Resources** (`app/Http/Resources/`)
- **EventResource**: Transform Event model thành JSON response
- **EventCollection**: Transform collections của events với pagination info

## 🔗 API Endpoints

```
GET    /api/events                    # Lấy danh sách events (phân trang)
GET    /api/events/{id}              # Lấy chi tiết event
POST   /api/events                   # Tạo event mới
PUT    /api/events/{id}              # Cập nhật event
DELETE /api/events/{id}              # Xóa event

GET    /api/events/active            # Lấy events đang hoạt động
GET    /api/events/upcoming          # Lấy events sắp tới
GET    /api/events/search?q=keyword  # Tìm kiếm events
```

## 📦 Cài Đặt & Chạy

### 1. Tạo file `.env`
```bash
cp .env.example .env
```

### 2. Cấu hình database trong `.env`
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=otsuka_event
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Cài đặt dependencies
```bash
composer install
```

### 4. Sinh application key
```bash
php artisan key:generate
```

### 5. Chạy migrations
```bash
php artisan migrate
```

### 6. Chạy server
```bash
php artisan serve
```

## ✨ Tính Năng Chính

✅ Service Layer - Tập trung business logic  
✅ Repository Pattern - Abstraction data layer  
✅ FormRequest Validation - Centralized validation rules  
✅ API Resources - Consistent API responses  
✅ Soft Deletes - Soft delete support  
✅ Pagination - Built-in pagination  
✅ Error Handling - Comprehensive error handling  

## 📝 Extending Architecture

Tất cả các entity khác đều thực hiện theo cùng một pattern với Event.

## 📖 Tài liệu tham khảo

- [Laravel Documentation](https://laravel.com/docs)
- [Repository Pattern](https://www.digitalocean.com/community/tutorials/how-to-use-the-repository-design-pattern-in-php)

---

**Created**: 2026-03-05  
**Version**: 1.0.0  
**Laravel**: 12
