# Database Design - ITI Project Manager

## Konfigurasi Database

- **DBMS:** MariaDB (MySQL compatible)
- **Database:** `itipm_db`
- **Connection:** PDO
- **Host:** 127.0.0.1
- **Username:** root
- **Password:** (kosong)

---

## Struktur Tabel

### 1. users
Tabel untuk menyimpan data pengguna sistem.

```sql
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('SUPERADMIN', 'ADMIN', 'MODERATOR', 'USER') DEFAULT 'USER',
  unit VARCHAR(100) DEFAULT NULL,
  status ENUM('active', 'inactive') DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  deleted_at TIMESTAMP NULL DEFAULT NULL
);
```

**Kolom Penting:**
- `role`: Level akses pengguna (SUPERADMIN > ADMIN > MODERATOR > USER)
- `status`: active/inactive untuk soft disable
- `deleted_at`: Soft delete, NULL berarti aktif

---

### 2. projects
Tabel untuk menyimpan data proyek.

```sql
CREATE TABLE projects (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(200) NOT NULL,
  description TEXT,
  status ENUM('active', 'completed', 'review', 'draft', 'archived') DEFAULT 'draft',
  owner_id INT NOT NULL,
  deadline_at DATETIME DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  deleted_at TIMESTAMP NULL DEFAULT NULL
);
```

**Status Proyek:**
- `draft`: Masih dalam perencanaan
- `active`: Sedang dikerjakan
- `review`: Menunggu review
- `completed`: Selesai
- `archived`: Diarsipkan

---

### 3. tasks
Tabel untuk menyimpan data tugas.

```sql
CREATE TABLE tasks (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(200) NOT NULL,
  description TEXT,
  project_id INT NOT NULL,
  assignee_id INT NOT NULL,
  status ENUM('open', 'submitted', 'approved', 'rejected') DEFAULT 'open',
  priority ENUM('high', 'medium', 'low') DEFAULT 'medium',
  deadline_at DATETIME DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  deleted_at TIMESTAMP NULL DEFAULT NULL
);
```

**Status Task:**
- `open`: Belum dikerjakan / dalam pengerjaan
- `submitted`: Telah dikirim untuk review
- `approved`: Disetujui
- `rejected`: Ditolak

---

### 4. project_members
Tabel untuk menyimpan anggota proyek.

```sql
CREATE TABLE project_members (
  id INT AUTO_INCREMENT PRIMARY KEY,
  project_id INT NOT NULL,
  user_id INT NOT NULL,
  role ENUM('manager', 'member') DEFAULT 'member',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

**Peran dalam Proyek:**
- `manager`: Pengelola proyek (bisa edit, assign task)
- `member`: Anggota proyek (bisa kerjakan task)

---

### 5. activity_logs
Tabel untuk menyimpan log aktivitas pengguna.

```sql
CREATE TABLE activity_logs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  project_id INT DEFAULT NULL,
  action VARCHAR(100) NOT NULL,
  detail TEXT,
  target_url VARCHAR(500) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

**Kolom Penting:**
- `project_id`: Bisa NULL untuk aktivitas umum (login, logout)
- `action`: Jenis aktivitas (create_project, update_task, dll)
- `detail`: Deskripsi detail aktivitas
- `target_url`: URL yang bisa diakses dari notifikasi

---

### 6. notifications
Tabel untuk menyimpan notifikasi pengguna.

```sql
CREATE TABLE notifications (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  type ENUM('deadline', 'task', 'project', 'system') NOT NULL,
  title VARCHAR(200) NOT NULL,
  message TEXT,
  is_read TINYINT(1) DEFAULT 0,
  target_url VARCHAR(500) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

**Tipe Notifikasi:**
- `deadline`: Pengingat deadline
- `task`: Notifikasi terkait task
- `project`: Notifikasi terkait proyek
- `system`: Notifikasi sistem

---

## Relasi Antar Tabel

```
users (1) ──── (N) projects        [owner_id]
users (1) ──── (N) tasks           [assignee_id]
users (1) ──── (N) project_members [user_id]
users (1) ──── (N) activity_logs   [user_id]
users (1) ──── (N) notifications   [user_id]

projects (1) ──── (N) tasks           [project_id]
projects (1) ──── (N) project_members [project_id]
projects (1) ──── (N) activity_logs   [project_id]
```

---

## Soft Delete Strategy

Tabel yang menggunakan soft delete:
- `users`
- `projects`
- `tasks`

**Cara Kerja:**
1. Hapus data dengan mengisi kolom `deleted_at`
2. Query SELECT menggunakan filter `WHERE deleted_at IS NULL`
3. Data masih bisa dipulihkan dengan mengisi `deleted_at` ke NULL

**Contoh Query:**
```sql
-- Query normal (hanya data aktif)
SELECT * FROM projects WHERE deleted_at IS NULL;

-- Query termasuk data terhapus
SELECT * FROM projects;

-- Restore data
UPDATE projects SET deleted_at = NULL WHERE id = ?;
```

---

## Referential Integrity (PHP Managed)

Tidak ada foreign key constraint di database. PHP handles referential integrity:

```php
// Contoh: Hapus project, cek task yang terkait
function delete_project($project_id) {
  // Cek apakah ada task aktif
  $stmt = $pdo->prepare("SELECT COUNT(*) FROM tasks WHERE project_id = ? AND deleted_at IS NULL");
  $stmt->execute([$project_id]);
  $count = $stmt->fetchColumn();
  
  if ($count > 0) {
    return false; // Masih ada task aktif
  }
  
  // Soft delete project
  $stmt = $pdo->prepare("UPDATE projects SET deleted_at = NOW() WHERE id = ?");
  $stmt->execute([$project_id]);
  return true;
}
```

---

## Seed Data

### Demo Accounts

| Role | Email | Password | Unit |
|------|-------|----------|------|
| SUPERADMIN | superadmin@itipm.com | password | IT |
| ADMIN | admin@itipm.com | password | HR |
| MODERATOR | moderator@itipm.com | password | Marketing |
| USER | user@itipm.com | password | Design |

**Catatan:** Semua password di-hash dengan `password_hash()` menggunakan bcrypt

### Contoh Seed Query
```sql
INSERT INTO users (name, email, password, role, unit, status) VALUES
('Super Admin', 'superadmin@itipm.com', '$2y$10$...hashed...', 'SUPERADMIN', 'IT', 'active'),
('Admin', 'admin@itipm.com', '$2y$10$...hashed...', 'ADMIN', 'HR', 'active'),
('Moderator', 'moderator@itipm.com', '$2y$10$...hashed...', 'MODERATOR', 'Marketing', 'active'),
('User', 'user@itipm.com', '$2y$10$...hashed...', 'USER', 'Design', 'active');
```

---

## Performance Indexes

```sql
-- Index untuk query yang sering digunakan
CREATE INDEX idx_users_email ON users(email);
CREATE INDEX idx_users_role ON users(role);
CREATE INDEX idx_projects_owner ON projects(owner_id);
CREATE INDEX idx_projects_status ON projects(status);
CREATE INDEX idx_tasks_project ON tasks(project_id);
CREATE INDEX idx_tasks_assignee ON tasks(assignee_id);
CREATE INDEX idx_tasks_status ON tasks(status);
CREATE INDEX idx_project_members_project ON project_members(project_id);
CREATE INDEX idx_project_members_user ON project_members(user_id);
CREATE INDEX idx_activity_logs_user ON activity_logs(user_id);
CREATE INDEX idx_activity_logs_project ON activity_logs(project_id);
CREATE INDEX idx_notifications_user ON notifications(user_id);
CREATE INDEX idx_notifications_is_read ON notifications(is_read);
```
