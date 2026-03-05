# API Documentation - Otsuka Event Backend

## 📌 Base URL
```
http://localhost:8000/api
```

## 📍 Endpoints Overview

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/events` | List all events (paginated) |
| POST | `/events` | Create a new event |
| GET | `/events/{id}` | Get event details |
| PUT | `/events/{id}` | Update an event |
| DELETE | `/events/{id}` | Delete an event |
| GET | `/events/active` | Get active events |
| GET | `/events/upcoming` | Get upcoming events |
| GET | `/events/search?q=keyword` | Search events |

---

## 📋 Event Endpoints

### 1. List All Events

**Endpoint:** `GET /events`

**Query Parameters:**
- `page` (integer): Page number (default: 1)
- `per_page` (integer): Items per page (default: 15)

**Request:**
```bash
curl -X GET "http://localhost:8000/api/events?page=1"
```

**Response (200 OK):**
```json
{
  "success": true,
  "message": "Events retrieved successfully",
  "data": {
    "data": [
      {
        "id": 1,
        "title": "Laravel Conference 2026",
        "description": "Annual Laravel conference with workshops and talks",
        "location": "Ho Chi Minh City Convention Center",
        "image": "path/to/image.jpg",
        "start_date": "2026-05-15 09:00:00",
        "end_date": "2026-05-17 18:00:00",
        "status": "active",
        "capacity": 500,
        "registration_count": 350,
        "available_spots": 150,
        "created_at": "2026-03-05 09:00:00",
        "updated_at": "2026-03-05 09:00:00"
      }
    ],
    "pagination": {
      "total": 10,
      "per_page": 15,
      "current_page": 1,
      "last_page": 1,
      "from": 1,
      "to": 10
    }
  }
}
```

---

### 2. Create Event

**Endpoint:** `POST /events`

**Content-Type:** `application/json`

**Request Body:**
```json
{
  "title": "Laravel Conference 2026",
  "description": "Annual Laravel conference with workshops and talks",
  "start_date": "2026-05-15 09:00:00",
  "end_date": "2026-05-17 18:00:00",
  "location": "Ho Chi Minh City Convention Center",
  "status": "active",
  "capacity": 500,
  "image": null
}
```

**Request:**
```bash
curl -X POST "http://localhost:8000/api/events" \
  -H "Content-Type: application/json" \
  -d '{
    "title": "Laravel Conference 2026",
    "description": "Annual Laravel conference with workshops and talks",
    "start_date": "2026-05-15 09:00:00",
    "end_date": "2026-05-17 18:00:00",
    "location": "Ho Chi Minh City Convention Center",
    "status": "active",
    "capacity": 500
  }'
```

**Response (201 Created):**
```json
{
  "success": true,
  "message": "Event created successfully",
  "data": {
    "id": 1,
    "title": "Laravel Conference 2026",
    "description": "Annual Laravel conference with workshops and talks",
    "location": "Ho Chi Minh City Convention Center",
    "image": null,
    "start_date": "2026-05-15 09:00:00",
    "end_date": "2026-05-17 18:00:00",
    "status": "active",
    "capacity": 500,
    "registration_count": 0,
    "available_spots": 500,
    "created_at": "2026-03-05 09:00:00",
    "updated_at": "2026-03-05 09:00:00"
  }
}
```

**Error Response (422 Unprocessable Entity):**
```json
{
  "success": false,
  "message": "Validation failed",
  "errors": {
    "title": [
      "Tiêu đề sự kiện là bắt buộc"
    ],
    "start_date": [
      "Ngày kết thúc phải sau ngày bắt đầu"
    ]
  }
}
```

---

### 3. Get Event Details

**Endpoint:** `GET /events/{id}`

**Request:**
```bash
curl -X GET "http://localhost:8000/api/events/1"
```

**Response (200 OK):**
```json
{
  "success": true,
  "message": "Event retrieved successfully",
  "data": {
    "id": 1,
    "title": "Laravel Conference 2026",
    "description": "Annual Laravel conference with workshops and talks",
    "location": "Ho Chi Minh City Convention Center",
    "image": null,
    "start_date": "2026-05-15 09:00:00",
    "end_date": "2026-05-17 18:00:00",
    "status": "active",
    "capacity": 500,
    "registration_count": 350,
    "available_spots": 150,
    "created_at": "2026-03-05 09:00:00",
    "updated_at": "2026-03-05 09:00:00"
  }
}
```

**Error Response (404 Not Found):**
```json
{
  "success": false,
  "message": "Event not found"
}
```

---

### 4. Update Event

**Endpoint:** `PUT /events/{id}`

**Content-Type:** `application/json`

**Request Body (all fields optional):**
```json
{
  "title": "Laravel Conference 2026 - Updated",
  "description": "Updated description",
  "start_date": "2026-05-16 09:00:00",
  "status": "active"
}
```

**Request:**
```bash
curl -X PUT "http://localhost:8000/api/events/1" \
  -H "Content-Type: application/json" \
  -d '{
    "title": "Laravel Conference 2026 - Updated",
    "description": "Updated description",
    "status": "active"
  }'
```

**Response (200 OK):**
```json
{
  "success": true,
  "message": "Event updated successfully",
  "data": {
    "id": 1,
    "title": "Laravel Conference 2026 - Updated",
    "description": "Updated description",
    "location": "Ho Chi Minh City Convention Center",
    "image": null,
    "start_date": "2026-05-15 09:00:00",
    "end_date": "2026-05-17 18:00:00",
    "status": "active",
    "capacity": 500,
    "registration_count": 350,
    "available_spots": 150,
    "created_at": "2026-03-05 09:00:00",
    "updated_at": "2026-03-05 10:00:00"
  }
}
```

---

### 5. Delete Event

**Endpoint:** `DELETE /events/{id}`

**Request:**
```bash
curl -X DELETE "http://localhost:8000/api/events/1"
```

**Response (200 OK):**
```json
{
  "success": true,
  "message": "Event deleted successfully"
}
```

---

### 6. Get Active Events

**Endpoint:** `GET /events/active`

**Query Parameters:**
- `page` (integer): Page number (default: 1)

**Request:**
```bash
curl -X GET "http://localhost:8000/api/events/active"
```

**Response (200 OK):**
```json
{
  "success": true,
  "message": "Active events retrieved successfully",
  "data": {
    "data": [
      {
        "id": 1,
        "title": "Laravel Conference 2026",
        ...
      }
    ],
    "pagination": { ... }
  }
}
```

---

### 7. Get Upcoming Events

**Endpoint:** `GET /events/upcoming`

**Query Parameters:**
- `limit` (integer): Number of events to return (default: 10)

**Request:**
```bash
curl -X GET "http://localhost:8000/api/events/upcoming"
```

**Response (200 OK):**
```json
{
  "success": true,
  "message": "Upcoming events retrieved successfully",
  "data": [
    {
      "id": 1,
      "title": "Laravel Conference 2026",
      ...
    }
  ]
}
```

---

### 8. Search Events

**Endpoint:** `GET /events/search`

**Query Parameters:**
- `q` (string, required): Search keyword
- `page` (integer): Page number (default: 1)

**Request:**
```bash
curl -X GET "http://localhost:8000/api/events/search?q=Laravel"
```

**Response (200 OK):**
```json
{
  "success": true,
  "message": "Events searched successfully",
  "data": {
    "data": [
      {
        "id": 1,
        "title": "Laravel Conference 2026",
        ...
      }
    ],
    "pagination": { ... }
  }
}
```

**Error Response (400 Bad Request):**
```json
{
  "success": false,
  "message": "Search keyword is required"
}
```

---

## ✅ Validation Rules

### Event Creation (POST)

| Field | Rules | Messages |
|-------|-------|----------|
| title | required, string, max:255, unique | Tiêu đề sự kiện là bắt buộc, Tiêu đề này đã tồn tại |
| description | required, string, min:10 | Mô tả là bắt buộc, Mô tả phải có ít nhất 10 ký tự |
| start_date | required, date, after_or_equal:today | Ngày bắt đầu là bắt buộc, Ngày bắt đầu phải từ hôm nay trở đi |
| end_date | required, date, after:start_date | Ngày kết thúc là bắt buộc, Ngày kết thúc phải sau ngày bắt đầu |
| location | required, string, max:255 | Địa điểm sự kiện là bắt buộc |
| status | required, in:active,inactive,draft | Trạng thái không hợp lệ |
| capacity | required, integer, min:1 | Sức chứa phải ít nhất 1 |
| image | nullable, image, mimes:jpeg,png,jpg,gif, max:2048 | - |

### Event Update (PUT)

All fields are optional (uses `sometimes|required` rules)

---

## 📊 Response Structure

### Success Response
```json
{
  "success": true,
  "message": "Operation description",
  "data": {}
}
```

### Error Response
```json
{
  "success": false,
  "message": "Error description",
  "error": "Exception message" // Optional
}
```

### Validation Error Response
```json
{
  "success": false,
  "message": "Validation failed",
  "errors": {
    "field_name": ["Error message 1", "Error message 2"]
  }
}
```

### Paginated Response
```json
{
  "success": true,
  "message": "Success message",
  "data": {
    "data": [],
    "pagination": {
      "total": 10,
      "per_page": 15,
      "current_page": 1,
      "last_page": 1,
      "from": 1,
      "to": 10
    }
  }
}
```

---

## 🔍 HTTP Status Codes

| Code | Meaning |
|------|---------|
| 200 | OK - Request successful |
| 201 | Created - Resource created successfully |
| 400 | Bad Request - Invalid parameters |
| 404 | Not Found - Resource not found |
| 422 | Unprocessable Entity - Validation failed |
| 500 | Internal Server Error - Server error |

---

## 📅 Date Format

All dates use ISO 8601 format:
```
YYYY-MM-DD HH:MM:SS
```

Example:
```
2026-05-15 09:00:00
```

---

## 🧪 Testing Examples

### Using Postman

1. Create environment with variable:
   - `base_url` = `http://localhost:8000/api`

2. Create requests:
   - GET {{base_url}}/events
   - POST {{base_url}}/events
   - GET {{base_url}}/events/1
   - etc.

### Using cURL

```bash
# Get all events
curl -X GET "http://localhost:8000/api/events"

# Create event
curl -X POST "http://localhost:8000/api/events" \
  -H "Content-Type: application/json" \
  -d '{"title":"Test","description":"Test event","start_date":"2026-05-15","end_date":"2026-05-16","location":"HCM","status":"active","capacity":100}'

# Get single event
curl -X GET "http://localhost:8000/api/events/1"

# Update event
curl -X PUT "http://localhost:8000/api/events/1" \
  -H "Content-Type: application/json" \
  -d '{"title":"Updated Title"}'

# Delete event
curl -X DELETE "http://localhost:8000/api/events/1"

# Search events
curl -X GET "http://localhost:8000/api/events/search?q=Laravel"

# Get active events
curl -X GET "http://localhost:8000/api/events/active"

# Get upcoming events
curl -X GET "http://localhost:8000/api/events/upcoming"
```

---

## 📝 Notes

- All dates are in UTC timezone
- Pagination is 1-based (starts from page 1)
- Soft delete is enabled (deleted events are not permanently removed)
- Search is case-insensitive
- Capacity must be greater than 0

---

**Last Updated**: 2026-03-05  
**API Version**: 1.0
