# API Design - ITI Project Manager

## Arsitektur Aplikasi

ITI Project Manager adalah **traditional PHP page-based routing**, bukan REST API project.

### Tidak Ada REST API
- Semua request diproses sebagai HTML pages
- Data dikirim via form POST
- Response berupa HTML halaman
- Tidak ada JSON API endpoint

---

## Routing System

### Main Dispatcher
```
index.php?page={page_name}
```

**Contoh:**
```
index.php?page=dashboard
index.php?page=projects
index.php?page=tasks
```

### Flow
```
index.php
  ├── Get $_GET['page']
  ├── Validate page name
  ├── Include pages/{page}.php
  └── Return HTML response
```

### Standalone Controllers
```
actions/{action}.php
```

**Contoh:**
```
actions/task-detail.php?id=123
actions/project-detail.php?id=456
actions/calendar-export.php?project_id=789
```

---

## Request/Response Pattern

### GET Request
```
GET /index.php?page=projects HTTP/1.1
Host: localhost
Cookie: PHPSESSID=abc123
```

**Response:**
```html
<!DOCTYPE html>
<html>
<head>
  <title>Projects</title>
  <link rel="stylesheet" href="assets/ui-set-3.css">
</head>
<body>
  <!-- Projects page content -->
</body>
</html>
```

### POST Request
```
POST /actions/task-submit.php HTTP/1.1
Host: localhost
Content-Type: application/x-www-form-urlencoded
Cookie: PHPSESSID=abc123

csrf_token=xyz789&task_id=123&description=...
```

**Response:**
```html
HTTP/1.1 302 Found
Location: /index.php?page=tasks&success=1
```

---

## Authentication

### Session-Based Auth
```php
// Start session
session_start();

// Check authentication
if (!isset($_SESSION['user_id'])) {
  header('Location: login.php');
  exit;
}

// Get current user
$user = current_user();
```

### Session Data Structure
```php
$_SESSION = [
  'user_id' => 1,
  'user_name' => 'Super Admin',
  'user_email' => 'superadmin@itipm.com',
  'user_role' => 'SUPERADMIN',
  'csrf_token' => 'random_token_here',
  'last_activity' => 1234567890
];
```

---

## CSRF Protection

### Token Generation
```php
// Di includes/auth.php
if (empty($_SESSION['csrf_token'])) {
  $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
```

### Token Verification
```php
// Di setiap POST handler
function verify_csrf() {
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'], $token)) {
      die('CSRF token invalid');
    }
  }
}
```

### Form Field
```php
// Di view
echo csrf_field();

// Output:
// <input type="hidden" name="csrf_token" value="random_token_here">
```

---

## Data Flow

### Create Data
```
1. User fills form on page
2. Form submits to actions/{action}.php
3. Verify CSRF token
4. Validate input data
5. Insert to database
6. Log activity
7. Create notification
8. Redirect to page with success message
```

### Read Data
```
1. User visits index.php?page={page}
2. Include pages/{page}.php
3. Query database
4. Render HTML with data
5. Display to user
```

### Update Data
```
1. User clicks edit on page
2. Edit form loads on same page
3. Form submits to actions/{action}.php
4. Verify CSRF token
5. Validate input data
6. Update database
7. Log activity
8. Redirect to page with success message
```

### Delete Data (Soft Delete)
```
1. User clicks delete on page
2. JavaScript confirm dialog
3. Form submits to actions/{action}.php
4. Verify CSRF token
5. Update deleted_at column
6. Log activity
7. Redirect to page with success message
```

---

## Database Connection

### PDO Configuration
```php
// config/database.php
$host = '127.0.0.1';
$dbname = 'itipm_db';
$username = 'root';
$password = '';

try {
  $pdo = new PDO(
    "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
    $username,
    $password,
    [
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
      PDO::ATTR_EMULATE_PREPARES => false
    ]
  );
} catch (PDOException $e) {
  die('Database connection failed: ' . $e->getMessage());
}
```

### Query Pattern
```php
// Prepared statement
$stmt = $pdo->prepare("SELECT * FROM projects WHERE deleted_at IS NULL ORDER BY created_at DESC");
$stmt->execute();
$projects = $stmt->fetch();

// With parameters
$stmt = $pdo->prepare("SELECT * FROM tasks WHERE project_id = ? AND deleted_at IS NULL");
$stmt->execute([$project_id]);
$tasks = $stmt->fetchAll();
```

---

## Jika REST API Ditambahkan

Jika di masa depan REST API diperlukan, berikut desain yang disarankan:

### Base URL
```
/api/v1/
```

### Authentication
```
Header: Authorization: Bearer {token}
atau
Session-based (sama dengan web)
```

### Format Response
```json
{
  "success": true,
  "data": {},
  "message": "Operation successful"
}
```

```json
{
  "success": false,
  "data": null,
  "message": "Error message here"
}
```

### Endpoints

#### Projects
```
GET    /api/v1/projects           # List all projects
POST   /api/v1/projects           # Create new project
GET    /api/v1/projects/{id}      # Get project detail
PUT    /api/v1/projects/{id}      # Update project
DELETE /api/v1/projects/{id}      # Soft delete project
```

#### Tasks
```
GET    /api/v1/projects/{id}/tasks    # List tasks in project
POST   /api/v1/projects/{id}/tasks    # Create task in project
GET    /api/v1/tasks/{id}             # Get task detail
PUT    /api/v1/tasks/{id}             # Update task
DELETE /api/v1/tasks/{id}             # Soft delete task
POST   /api/v1/tasks/{id}/submit      # Submit task for review
POST   /api/v1/tasks/{id}/approve     # Approve task
POST   /api/v1/tasks/{id}/reject      # Reject task
```

#### Users
```
GET    /api/v1/users              # List all users (admin)
POST   /api/v1/users              # Create user (admin)
GET    /api/v1/users/{id}         # Get user detail
PUT    /api/v1/users/{id}         # Update user
DELETE /api/v1/users/{id}         # Soft delete user
```

#### Notifications
```
GET    /api/v1/notifications      # List user notifications
POST   /api/v1/notifications/{id}/read  # Mark as read
POST   /api/v1/notifications/read-all   # Mark all as read
```

### HTTP Methods
```
GET    = Read (list atau detail)
POST   = Create atau action
PUT    = Update
DELETE = Soft delete
```

### Status Codes
```
200 = OK (success)
201 = Created (POST success)
400 = Bad Request (validation error)
401 = Unauthorized (not logged in)
403 = Forbidden (no permission)
404 = Not Found
500 = Internal Server Error
```

### Example Endpoints

#### Get All Projects
```
GET /api/v1/projects
Authorization: Bearer {token}

Response:
{
  "success": true,
  "data": [
    {
      "id": 1,
      "title": "Project Alpha",
      "status": "active",
      "owner_id": 1,
      "deadline_at": "2026-12-31"
    }
  ],
  "message": "Projects retrieved successfully"
}
```

#### Create Task
```
POST /api/v1/projects/1/tasks
Authorization: Bearer {token}
Content-Type: application/json

{
  "title": "New Task",
  "description": "Task description",
  "assignee_id": 2,
  "priority": "high",
  "deadline_at": "2026-06-30"
}

Response:
{
  "success": true,
  "data": {
    "id": 1,
    "title": "New Task",
    "status": "open"
  },
  "message": "Task created successfully"
}
```

---

## Summary

| Aspek | Status |
|-------|--------|
| Arsitektur | Traditional PHP page-based |
| Routing | index.php?page=X |
| Response | HTML |
| Auth | Session-based |
| CSRF | Token per session |
| Database | PDO prepared statements |
| REST API | Tidak ada (belum diimplementasi) |
| JSON API | Tidak ada (belum diimplementasi) |
