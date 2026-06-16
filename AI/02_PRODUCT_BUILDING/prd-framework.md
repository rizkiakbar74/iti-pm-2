# PRD Framework — ITI Project Manager

## 1. Produk

**Nama:** ITI Project Manager (ITI PM)
**Jenis:** Sistem Informasi Manajemen Tugas & Proyek
**Platform:** Web Application (Responsive)
**Tech Stack:**
- Backend: PHP Native (tanpa framework)
- Database: MySQL / MariaDB
- Frontend: TailwindCSS CDN, Vanilla JavaScript
- Server: XAMPP (Apache + MySQL)

## 2. Target Pengguna

| Role | Deskripsi | Akses |
|------|-----------|-------|
| SUPERADMIN | Pengelola sistem penuh | Semua data, semua unit |
| ADMIN | Pengelola unit / departemen | Data unit sendiri + manage user |
| MODERATOR | Reviewer / supervisor | Review task, approve/reject |
| USER | Staff / dosen biasa | Buat task, submit kerjaan |

**Institusi:** Institut Teknologi Indonesia
**Jumlah pengguna potensial:** Seluruh staff dan dosen (estimasi 50-200 user)

## 3. Problem Statement

> Saat ini tidak ada platform terpusat untuk mengelola project, task, deadline, dan kolaborasi antar unit di Institut Teknologi Indonesia. Informasi tersebar di WhatsApp, email, dan dokumen manual. Akibatnya:
> - Task hilang atau terlupakan
> - Deadline tidak terpantau
> - Sulit melacak progress secara real-time
> - Tidak ada audit trail aktivitas
> - Kolaborasi antar unit tidak efisien

## 4. Solution

Web application terpusat dengan fitur:
- **Dashboard** — Ringkasan visual semua aktivitas
- **Project Management** — CRUD project dengan status tracking
- **Task Tracking** — Assign, submit, review, approve/reject task
- **Deadline Management** — Pantau dan ingatkan deadline
- **Calendar** — Kalender visual semua jadwal
- **Reports** — Laporan progress per project/unit
- **Notifications** — Notifikasi in-app untuk update penting
- **Activity Log** — Audit trail semua aktivitas
- **User & Role Management** — Kelola pengguna dan hak akses

## 5. Core Features

### Phase 1 — MVP
| Fitur | Deskripsi | Priority |
|-------|-----------|----------|
| Authentication | Login, session, logout | P0 |
| Dashboard | Ringkasan statistik dan chart | P0 |
| Projects CRUD | Buat, lihat, edit, hapus project | P0 |
| Tasks CRUD | Buat, assign, submit, review task | P0 |
| Basic Notifications | Notifikasi in-app | P0 |

### Phase 2 — Enhancement
| Fitur | Deskripsi | Priority |
|-------|-----------|----------|
| Deadlines | Deadline tracking dengan reminder | P1 |
| Calendar | Kalender visual | P1 |
| Reports | Laporan progress | P1 |
| Activity Log | Audit trail | P1 |

### Phase 3 — Advanced
| Fitur | Deskripsi | Priority |
|-------|-----------|----------|
| Templates | Template project/task | P2 |
| Advanced Notifications | Email reminder, batch notif | P2 |
| Export/Import | Export laporan ke Excel/PDF | P2 |

### Phase 4 — Future
| Fitur | Deskripsi | Priority |
|-------|-----------|----------|
| Mobile App | Aplikasi Android/iOS | P3 |
| API Integrations | Integrasi dengan sistem lain | P3 |
| Analytics | Dashboard analytics lanjutan | P3 |

## 6. User Roles & Permissions

| Aksi | SUPERADMIN | ADMIN | MODERATOR | USER |
|------|-----------|-------|-----------|------|
| Lihat semua data | ✅ | ❌ (unit only) | ❌ (assigned only) | ❌ (own only) |
| CRUD Project | ✅ | ✅ | ❌ | ❌ |
| CRUD Task | ✅ | ✅ | ✅ | ✅ (own project) |
| Review Task | ✅ | ✅ | ✅ | ❌ |
| Manage Users | ✅ | ✅ | ❌ | ❌ |
| Manage Roles | ✅ | ❌ | ❌ | ❌ |
| View Reports | ✅ | ✅ | ✅ | ✅ (own) |
| Activity Log | ✅ | ✅ | ❌ | ❌ |
| System Settings | ✅ | ❌ | ❌ | ❌ |
| Backup | ✅ | ❌ | ❌ | ❌ |

## 7. Data Model (Core)

```
users
├── id, name, email, password, role, unit, status, avatar, created_at, deleted_at

projects
├── id, title, description, owner_id, status, deadline_at, created_at, deleted_at

project_members
├── id, project_id, user_id, role, created_at

tasks
├── id, project_id, title, description, assigned_to, status, priority, deadline_at, submitted_at, reviewed_at, created_at, deleted_at

task_comments
├── id, task_id, user_id, comment, created_at

notifications
├── id, user_id, title, message, is_read, type, reference_id, created_at

activity_logs
├── id, user_id, project_id, action, detail, created_at

deadlines
├── id, task_id, reminder_date, is_sent, created_at
```

## 8. Tech Architecture

```
itipm/
├── config/
│   └── database.php          # Koneksi DB
├── includes/
│   ├── auth.php              # Autentikasi & session
│   ├── functions.php         # Helper functions
│   ├── header.php            # Header template
│   ├── footer.php            # Footer template
│   └── sidebar.php           # Sidebar navigation
├── pages/
│   ├── dashboard.php         # Dashboard utama
│   ├── projects.php          # Project management
│   ├── tasks.php             # Task management
│   ├── deadlines.php         # Deadline tracking
│   ├── calendar.php          # Kalender
│   ├── reports.php           # Laporan
│   ├── notifications.php     # Notifikasi
│   ├── activity.php          # Activity log
│   ├── users.php             # User management
│   ├── roles.php             # Role management
│   ├── profile.php           # Profil user
│   ├── settings.php          # Pengaturan sistem
│   └── templates.php         # Template
├── actions/
│   ├── project-detail.php    # Detail project
│   ├── task-detail.php       # Detail task
│   ├── task-submit.php       # Submit task
│   ├── task-review.php       # Review task
│   ├── task-comment.php      # Komentar task
│   ├── notification-open.php # Tandai notifikasi
│   ├── deadline-reminder.php # Cron reminder
│   ├── calendar-export.php   # Export kalender
│   ├── admin-report.php      # Generate laporan
│   ├── admin-backup.php      # Backup database
│   └── activity-export.php   # Export activity
├── assets/
│   ├── css/                  # Custom CSS
│   ├── js/                   # Custom JS
│   └── images/               # Gambar
├── index.php                 # Router utama
├── login.php                 # Halaman login
└── logout.php                # Proses logout
```

## 9. Security Requirements

- Session-based authentication dengan CSRF protection
- Password hashing menggunakan `password_hash()` (bcrypt)
- Idle timeout 2 jam otomatis logout
- Input sanitization dengan `htmlspecialchars()` dan prepared statements
- HTTP security headers (X-Frame-Options, X-Content-Type-Options, Referrer-Policy)
- Role-based access control (RBAC)
- Soft delete untuk data integrity

## 10. Success Metrics

| Metrik | Target | Cara Ukur |
|--------|--------|-----------|
| User Adoption | 80% staff aktif dalam 3 bulan | Login tracking |
| Task Completion Rate | >70% task selesai tepat waktu | Dashboard stats |
| Deadline Adherence | <20% task overdue | Deadline tracking |
| User Satisfaction | >4/5 rating | Survey internal |
| System Uptime | >99% | Monitoring |

## 11. Constraints

- Single server deployment (XAMPP)
- Tidak ada mobile app native (responsive web only)
- Tidak ada integrasi email/SMS (in-app notification only)
- Tidak ada real-time WebSocket (polling/refresh manual)
- Budget: Internal development (tidak ada biaya lisensi)

## 12. Assumptions

- Semua pengguna memiliki akses internet di kantor
- User sudah terbiasa menggunakan web browser
- Database bisa diakses dari satu server yang sama
- Tidak ada kebutuhan untuk offline mode
