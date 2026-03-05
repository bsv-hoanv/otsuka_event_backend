# Kiến Trúc Dự Án Otsuka Event Backend

## 📐 Tổng Quan

Dự án được xây dựng theo kiến trúc **phân tầng (Layered Architecture)** với các thành phần chính:

1. **Controller Layer** - Xử lý HTTP requests
2. **Service Layer** - Chứa business logic
3. **Repository Layer** - Xử lý data persistence
4. **Model Layer** - Định nghĩa data structures

## 🎯 Các Thành Phần Chi Tiết

### 1. Controller Layer (`app/Http/Controllers/`)

**Trách nhiệm:**
- Nhận HTTP requests
- Gọi Service methods
- Transform dữ liệu qua Resources
- Trả về HTTP responses

**Ví dụ:**
```php
// app/Http/Controllers/EventController.php
public function store(StoreEventRequest $request): JsonResponse
{
    try {
        $event = $this->eventService->createEvent($request->validated());
        return response()->json([
            'success' => true,
            'message' => 'Event created successfully',
            'data' => new EventResource($event),
        ], 201);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error creating event',
            'error' => $e->getMessage(),
        ], 500);
    }
}
```

### 2. FormRequest Layer (`app/Http/Requests/`)

**Trách nhiệu:**
- Validate dữ liệu đầu vào
- Authorize requests
- Sanitize inputs
- Provide error messages

**Ví dụ:**
```php
// app/Http/Requests/StoreEventRequest.php
class StoreEventRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255|unique:events,title',
            'description' => 'required|string|min:10',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after:start_date',
            'location' => 'required|string|max:255',
            'capacity' => 'required|integer|min:1',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Tiêu đề sự kiện là bắt buộc',
            'title.unique' => 'Tiêu đề này đã tồn tại',
            // ...
        ];
    }
}
```

### 3. Service Layer (`app/Services/`)

**Trách nhiệm:**
- Chứa business logic
- Orchestrate multiple repositories
- Validate business rules
- Handle transactions
- Apply filters and transformations

**Ví dụ:**
```php
// app/Services/EventService.php
class EventService extends BaseService
{
    public function getRepository(): RepositoryInterface
    {
        return new EventRepository();
    }

    public function createEvent(array $data)
    {
        // Business logic validation
        if ($data['start_date'] >= $data['end_date']) {
            throw new \InvalidArgumentException('Start date must be before end date');
        }

        // Persist to repository
        return $this->repository->create($data);
    }

    public function searchEvents($keyword, $perPage = 15)
    {
        if (strlen($keyword) < 2) {
            throw new \InvalidArgumentException('Search keyword must be at least 2 characters');
        }

        return $this->repository->search($keyword, $perPage);
    }
}
```

**Flow trong Service Layer:**
```
Controller
    ↓
StoreEventRequest (Validation)
    ↓
EventService (Business Logic)
    ↓
EventRepository (Data Access)
    ↓
Database
    ↓
[Response Flow]
    ↓
EventResource (Transform)
    ↓
Controller
    ↓
Response JSON
```

### 4. Repository Pattern (`app/Repositories/`)

**Trách nhiệm:**
- Abstract data access logic
- Provide CRUD operations
- Handle query building
- Work with Models

**Interface Design:**
```php
// app/Contracts/RepositoryInterface.php
interface RepositoryInterface
{
    public function getAll();
    public function findById($id);
    public function create(array $data);
    public function update($id, array $data);
    public function delete($id);
    public function paginate($perPage = 15);
    public function findByCriteria(array $criteria);
}
```

**Implementation:**
```php
// app/Repositories/BaseRepository.php
abstract class BaseRepository implements RepositoryInterface
{
    protected $model;

    abstract public function getModel();

    public function findById($id)
    {
        return $this->model->findOrFail($id);
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    // ... other CRUD methods
}

// app/Repositories/EventRepository.php
class EventRepository extends BaseRepository
{
    public function getModel()
    {
        return new Event();
    }

    public function getActiveEvents($perPage = 15)
    {
        return $this->model
            ->where('status', 'active')
            ->orderBy('start_date', 'asc')
            ->paginate($perPage);
    }
}
```

### 5. Model Layer (`app/Models/`)

**Trách nhiệu:**
- Represent database tables
- Define fillable attributes
- Setup relationships
- Cast attributes

**Ví dụ:**
```php
// app/Models/Event.php
class Event extends Model
{
    use SoftDeletes;

    protected $table = 'events';

    protected $fillable = [
        'title', 'description', 'start_date', 'end_date',
        'location', 'image', 'status', 'capacity', 'registration_count',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
    ];
}
```

### 6. Resource Layer (`app/Http/Resources/`)

**Trách nhiệu:**
- Transform models to JSON
- Format output data
- Include/exclude fields
- Handle relationships

**Ví dụ:**
```php
// app/Http/Resources/EventResource.php
class EventResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'location' => $this->location,
            'start_date' => $this->start_date?->format('Y-m-d H:i:s'),
            'end_date' => $this->end_date?->format('Y-m-d H:i:s'),
            'status' => $this->status,
            'capacity' => $this->capacity,
            'registration_count' => $this->registration_count,
            'available_spots' => $this->capacity - ($this->registration_count ?? 0),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }
}
```

## 🔄 Request Flow Diagram

```
┌─────────────────────────────────────────────────────────────┐
│                         HTTP Request                         │
├─────────────────────────────────────────────────────────────┤
│                                                               │
│  POST /api/events                                            │
│  {                                                           │
│    "title": "Laravel Conference",                            │
│    "start_date": "2026-05-15",                              │
│    ...                                                       │
│  }                                                           │
│                                                               │
└─────────────────────────────────────────────────────────────┘
                            ↓
┌─────────────────────────────────────────────────────────────┐
│           EventController::store()                           │
│           - Receives HTTP request                           │
└─────────────────────────────────────────────────────────────┘
                            ↓
┌─────────────────────────────────────────────────────────────┐
│        StoreEventRequest::validate()                         │
│        - Validates incoming data                            │
│        - Throws errors if invalid                           │
└─────────────────────────────────────────────────────────────┘
                            ↓
┌─────────────────────────────────────────────────────────────┐
│       EventService::createEvent()                            │
│       - Applies business logic                              │
│       - Checks constraints                                  │
│       - Calls repository                                    │
└─────────────────────────────────────────────────────────────┘
                            ↓
┌─────────────────────────────────────────────────────────────┐
│      EventRepository::create()                               │
│      - Persists data to database                            │
│      - Returns Event model                                  │
└─────────────────────────────────────────────────────────────┘
                            ↓
┌─────────────────────────────────────────────────────────────┐
│       EventResource::toArray()                               │
│       - Transforms Event model                              │
│       - Formats JSON response                               │
└─────────────────────────────────────────────────────────────┘
                            ↓
┌─────────────────────────────────────────────────────────────┐
│        HTTP Response (201 Created)                           │
│        {                                                     │
│          "success": true,                                    │
│          "message": "Event created successfully",            │
│          "data": {                                           │
│            "id": 1,                                          │
│            "title": "Laravel Conference",                    │
│            ...                                               │
│          }                                                   │
│        }                                                     │
└─────────────────────────────────────────────────────────────┘
```

## 💾 Database Layer

### Migrations

```php
// database/migrations/2026_03_05_092310_create_events_table.php
Schema::create('events', function (Blueprint $table) {
    $table->id();
    $table->string('title')->unique();
    $table->text('description');
    $table->dateTime('start_date');
    $table->dateTime('end_date');
    $table->string('location');
    $table->string('image')->nullable();
    $table->enum('status', ['active', 'inactive', 'draft']);
    $table->integer('capacity');
    $table->integer('registration_count')->default(0);
    $table->softDeletes();
    $table->timestamps();
});
```

## 🔌 Dependency Injection

Services are injected via constructor:

```php
// EventController.php
public function __construct(EventService $eventService)
{
    $this->eventService = $eventService;
}
```

BaseService automatically instantiates repository:

```php
// BaseService.php
public function __construct()
{
    $this->repository = $this->getRepository();
}
```

## ✅ Best Practices

### 1. Single Responsibility Principle
- Controller: Handle HTTP only
- Service: Business logic only
- Repository: Data access only
- Model: Data structure only

### 2. Error Handling
```php
try {
    $event = $this->eventService->createEvent($data);
    return response()->json(['success' => true, 'data' => $event], 201);
} catch (ValidationException $e) {
    return response()->json(['success' => false, 'errors' => $e->errors()], 422);
} catch (Exception $e) {
    return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
}
```

### 3. Type Hinting
```php
public function findById($id): ?Event
public function paginate(int $perPage = 15): LengthAwarePaginator
public function create(array $data): Event
```

### 4. Validation
```php
// Use FormRequest for all inputs
class StoreEventRequest extends FormRequest
{
    public function rules(): array { /* ... */ }
}
```

### 5. Response Consistency
```php
// Always return consistent format
{
  "success": bool,
  "message": "string",
  "data": object|array|null,
  "errors": object|null
}
```

## 🚀 Extending the Architecture

### To add a new entity (e.g., User):

1. **Create Model**
   ```bash
   php artisan make:model User
   ```

2. **Create Migration**
   ```bash
   php artisan make:migration create_users_table
   ```

3. **Create Repository**
   ```php
   class UserRepository extends BaseRepository
   {
       public function getModel() { return new User(); }
   }
   ```

4. **Create Service**
   ```php
   class UserService extends BaseService
   {
       public function getRepository(): RepositoryInterface
       {
           return new UserRepository();
       }
   }
   ```

5. **Create FormRequests**
   ```php
   class StoreUserRequest extends FormRequest { }
   class UpdateUserRequest extends FormRequest { }
   ```

6. **Create Resources**
   ```php
   class UserResource extends JsonResource { }
   class UserCollection extends ResourceCollection { }
   ```

7. **Create Controller**
   ```php
   class UserController extends Controller
   {
       public function __construct(UserService $userService)
       {
           $this->userService = $userService;
       }
   }
   ```

8. **Register Routes**
   ```php
   Route::apiResource('users', UserController::class);
   ```

## 📊 Architecture Benefits

✅ **Separation of Concerns** - Each layer has single responsibility  
✅ **Testability** - Easy to unit test each layer independently  
✅ **Reusability** - Services and repositories can be reused  
✅ **Maintainability** - Clear structure makes code easier to maintain  
✅ **Scalability** - Easy to add new features following the same pattern  
✅ **Flexibility** - Easy to swap implementations  
✅ **Consistency** - All endpoints follow the same pattern  

## 📚 References

- [Laravel Documentation](https://laravel.com/docs)
- [SOLID Principles](https://en.wikipedia.org/wiki/SOLID)
- [Design Patterns](https://refactoring.guru/design-patterns)
- [Clean Architecture](https://blog.cleancoder.com/uncle-bob/2012/08/13/the-clean-architecture.html)

---

**Last Updated**: 2026-03-05
