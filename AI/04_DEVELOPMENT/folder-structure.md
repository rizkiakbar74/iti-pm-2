# Folder Structure - ITI Project Manager

## Struktur Direktori

```
itipm/
├── index.php                 # Main dispatcher (?page=X)
├── login.php                 # Login page
├── logout.php                # Session destroy
│
├── config/
│   └── database.php          # PDO connection
│
├── includes/
│   ├── auth.php              # Session bootstrap, CSRF, timeout
│   ├── functions.php         # Helper functions
│   ├── header.php            # HTML head + CSS + mobile styles
│   ├── sidebar.php           # Navigation (mobile + desktop)
│   └── footer.php            # JavaScript
│
├── pages/                    # Page views (included by index.php)
│   ├── dashboard.php
│   ├── projects.php
│   ├── tasks.php
│   ├── deadlines.php
│   ├── calendar.php
│   ├── reports.php
│   ├── notifications.php
│   ├── activity.php
│   ├── users.php
│   ├── roles.php
│   ├── profile.php
│   ├── settings.php
│   ├── templates.php
│   ├── alerts.php
│   └── design-system.php
│
├── actions/                  # Controllers (standalone pages)
│   ├── task-detail.php
│   ├── project-detail.php
│   ├── task-submit.php
│   ├── task-review.php
│   ├── task-comment.php
│   ├── notification-open.php
│   ├── deadline-reminder.php
│   ├── calendar-export.php
│   ├── admin-report.php
│   ├── admin-backup.php
│   ├── activity-export.php
│   └── views/                # View templates for actions
│       ├── task-detail-view.php
│       ├── project-detail-view.php
│       ├── tasks-list-view.php
│       └── admin-dashboard-view.php
│
├── assets/
│   ├── images/               # Logo, photos
│   ├── ui-set-3.css          # UI Set 3 styles + mobile rules
│   ├── ui-set-additional.css # Additional page styles
│   ├── theme-unified.css     # Global theme + variables
│   ├── deadline.css          # Deadline page styles
│   ├── notification.css      # Notification page styles
│   ├── activity.css          # Activity log styles
│   ├── tasks.css             # Tasks page styles
│   └── projects.css          # Projects page styles
│
├── database/
│   └── schema.sql            # DB schema + seed data
│
├── referensi/                # Design reference screenshots
│
└── AI/                       # Documentation folder
    └── 04_DEVELOPMENT/       # Development standards
```

---

## Penjelasan Setiap Folder

### Root Directory (`itipm/`)

| File | Fungsi |
|------|--------|
| `index.php` | Main dispatcher, menerima parameter `?page=X` dan include `pages/X.php` |
| `login.php` | Halaman login, handle form submission |
| `logout.php` | Destroy session dan redirect ke login |

### `config/`

| File | Fungsi |
|------|--------|
| `database.php` | PDO connection ke MariaDB, konfigurasi host, username, password, database |

### `includes/`

| File | Fungsi |
|------|--------|
| `auth.php` | Session bootstrap, CSRF token generation, session timeout check |
| `functions.php` | Helper functions: `e()`, `csrf_field()`, `current_user()`, `log_activity()`, dll |
| `header.php` | HTML head section, CSS links, inline mobile styles |
| `sidebar.php` | Navigation menu untuk mobile (bottom nav) dan desktop (sidebar) |
| `footer.php` | JavaScript includes, closing HTML tags |

### `pages/`

Halaman-halaman yang di-include oleh `index.php`:

| File | Fungsi |
|------|--------|
| `dashboard.php` | Dashboard utama dengan KPI cards dan charts |
| `projects.php` | Daftar proyek dengan filter dan search |
| `tasks.php` | Daftar tugas dengan filter dan search |
| `deadlines.php` | Halaman deadline dengan grouping |
| `calendar.php` | Kalender dengan multiple views |
| `reports.php` | Halaman laporan dengan charts |
| `notifications.php` | Daftar notifikasi |
| `activity.php` | Log aktivitas pengguna |
| `users.php` | Manajemen pengguna (admin) |
| `roles.php` | Manajemen role dan permissions |
| `profile.php` | Profil pengguna |
| `settings.php` | Pengaturan sistem |
| `templates.php` | Template dokumen |
| `alerts.php` | Sistem alerts |
| `design-system.php` | Design system reference |

### `actions/`

Controllers standalone yang handle POST/GET requests:

| File | Fungsi |
|------|--------|
| `task-detail.php` | Detail task dengan komentar |
| `project-detail.php` | Detail proyek dengan member management |
| `task-submit.php` | Submit task untuk review |
| `task-review.php` | Approve/reject task |
| `task-comment.php` | Tambah komentar task |
| `notification-open.php` | Tandai notifikasi dibaca |
| `deadline-reminder.php` | Kirim reminder deadline |
| `calendar-export.php` | Export calendar ke .ics |
| `admin-report.php` | Generate laporan admin |
| `admin-backup.php` | Backup database |
| `activity-export.php` | Export activity log |

### `actions/views/`

View templates untuk actions:

| File | Fungsi |
|------|--------|
| `task-detail-view.php` | HTML template untuk task detail |
| `project-detail-view.php` | HTML template untuk project detail |
| `tasks-list-view.php` | HTML template untuk tasks list |
| `admin-dashboard-view.php` | HTML template untuk admin dashboard |

### `assets/`

File CSS dan gambar:

| File | Fungsi |
|------|--------|
| `images/` | Logo, foto profil, gambar lainnya |
| `ui-set-3.css` | UI Set 3 styles + mobile responsive rules |
| `ui-set-additional.css` | Additional page-specific styles |
| `theme-unified.css` | Global theme variables dan base styles |
| `deadline.css` | Styles untuk halaman deadline |
| `notification.css` | Styles untuk halaman notifikasi |
| `activity.css` | Styles untuk halaman activity log |
| `tasks.css` | Styles untuk halaman tasks |
| `projects.css` | Styles untuk halaman projects |

### `database/`

| File | Fungsi |
|------|--------|
| `schema.sql` | Database schema lengkap + seed data |

### `referensi/`

Screenshots design referensi dari Figma/Canva

### `AI/`

Dokumentasi proyek untuk AI:

| Folder | Fungsi |
|--------|--------|
| `04_DEVELOPMENT/` | Development standards (coding, security, database, dll) |

---

## Flow Aplikasi

### 1. User Request
```
User akses: http://localhost/itipm/index.php?page=projects
```

### 2. Authentication Check
```
index.php → include includes/auth.php
  → Check session
  → Check CSRF token
  → Check timeout
  → If not logged in → redirect to login.php
```

### 3. Include Header
```
index.php → include includes/header.php
  → HTML head
  → CSS links
  → Mobile inline styles
```

### 4. Include Sidebar
```
index.php → include includes/sidebar.php
  → Mobile bottom nav
  → Desktop sidebar
```

### 5. Include Page
```
index.php → include pages/projects.php
  → Query data from database
  → Display with TailwindCSS
```

### 6. Include Footer
```
index.php → include includes/footer.php
  → JavaScript
  → Closing HTML tags
```

---

## Routing Pattern

### Main Pages
```
index.php?page=dashboard    → pages/dashboard.php
index.php?page=projects     → pages/projects.php
index.php?page=tasks        → pages/tasks.php
index.php?page=deadlines    → pages/deadlines.php
index.php?page=calendar     → pages/calendar.php
index.php?page=reports      → pages/reports.php
index.php?page=notifications → pages/notifications.php
index.php?page=activity     → pages/activity.php
index.php?page=users        → pages/users.php
index.php?page=roles        → pages/roles.php
index.php?page=profile      → pages/profile.php
index.php?page=settings     → pages/settings.php
```

### Standalone Actions
```
actions/task-detail.php           → GET/POST
actions/project-detail.php        → GET/POST
actions/task-submit.php           → POST
actions/task-review.php           → POST
actions/task-comment.php          → POST
actions/notification-open.php     → GET
actions/calendar-export.php       → GET
actions/admin-report.php          → GET/POST
actions/admin-backup.php          → POST
actions/activity-export.php       → GET
```
