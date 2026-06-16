# MVP Framework — ITI Project Manager

## 1. Definisi MVP

MVP (Minimum Viable Product) adalah versi produk paling minimal yang bisa digunakan untuk memvalidasi ide inti: **Apakah staf dan dosen ITI membutuhkan platform terpusat untuk mengelola project dan task?**

## 2. Prinsip MVP

- **Build less, learn fast** — Bangun fitur paling sedikit yang bisa menjawab pertanyaan utama
- **Validasi sebelum ekspansi** — Jangan tambah fitur sebelum yakin user benar-benar butuh
- **Ship in weeks, not months** — Target MVP siap dalam 2-4 minggu

## 3. Phase 1 — MVP (Minggu 1-4)

### Fitur Wajib

| Fitur | Scope | Estimasi |
|-------|-------|----------|
| **Authentication** | Login, session management, logout | 2 hari |
| **Dashboard** | Ringkasan statistik dasar (total project, task, deadline) | 3 hari |
| **Projects CRUD** | Buat, lihat, edit, hapus project + assign member | 4 hari |
| **Tasks CRUD** | Buat task, assign, ubah status (open/submitted/approved/rejected) | 5 hari |
| **Basic Notifications** | Notifikasi in-app saat task di-assign atau status berubah | 3 hari |
| **User Management** | CRUD user, role assignment (SUPERADMIN/ADMIN/USER) | 3 hari |
| **Mobile Responsive** | Semua halaman bisa diakses dari HP | 3 hari |

**Total estimasi:** ~23 hari kerja (dengan buffer: 4 minggu)

### Database Schema (MVP)

```sql
-- Users
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('SUPERADMIN','ADMIN','MODERATOR','USER') DEFAULT 'USER',
    unit VARCHAR(100),
    status ENUM('active','inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL
);

-- Projects
CREATE TABLE projects (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    owner_id INT NOT NULL,
    status ENUM('active','completed','review','draft','archived') DEFAULT 'active',
    deadline_at DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    FOREIGN KEY (owner_id) REFERENCES users(id)
);

-- Project Members
CREATE TABLE project_members (
    id INT PRIMARY KEY AUTO_INCREMENT,
    project_id INT NOT NULL,
    user_id INT NOT NULL,
    role VARCHAR(50) DEFAULT 'member',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (project_id) REFERENCES projects(id),
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Tasks
CREATE TABLE tasks (
    id INT PRIMARY KEY AUTO_INCREMENT,
    project_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    assigned_to INT,
    status ENUM('open','submitted','approved','rejected') DEFAULT 'open',
    priority ENUM('low','medium','high') DEFAULT 'medium',
    deadline_at DATETIME,
    submitted_at DATETIME,
    reviewed_at DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    FOREIGN KEY (project_id) REFERENCES projects(id),
    FOREIGN KEY (assigned_to) REFERENCES users(id)
);

-- Notifications
CREATE TABLE notifications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    message TEXT,
    is_read TINYINT(1) DEFAULT 0,
    type VARCHAR(50),
    reference_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Activity Logs
CREATE TABLE activity_logs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    project_id INT,
    action VARCHAR(100) NOT NULL,
    detail TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);
```

### User Flow MVP

```
1. User membuka aplikasi → Login page
2. User login → Dashboard
3. Dashboard menampilkan:
   - Total project, task, deadline
   - Task yang perlu dikerjakan
   - Notifikasi terbaru
4. User bisa buat project baru → Form project → Simpan
5. User bisa buat task di project → Form task → Assign ke user lain
6. User yang di-assign menerima notifikasi → Buka task
7. User submit hasil kerja → Task status berubah ke "submitted"
8. Reviewer approve/reject → Task selesai atau perlu revisi
```

## 4. Phase 2 — Enhancement (Minggu 5-8)

| Fitur | Scope | Estimasi |
|-------|-------|----------|
| **Deadlines** | Deadline tracking, reminder otomatis | 3 hari |
| **Calendar** | Kalender visual menampilkan semua jadwal | 3 hari |
| **Reports** | Laporan progress per project | 3 hari |
| **Activity Log** | Audit trail semua aktivitas | 2 hari |

**Trigger untuk Phase 2:** MVP sudah digunakan oleh minimal 10 user aktif selama 2 minggu.

## 5. Phase 3 — Advanced (Minggu 9-12)

| Fitur | Scope | Estimasi |
|-------|-------|----------|
| **Templates** | Template project dan task | 3 hari |
| **Advanced Notifications** | Email reminder, batch notifications | 3 hari |
| **Export/Import** | Export laporan ke Excel/PDF | 3 hari |
| **Task Comments** | Komentar di task | 2 hari |

**Trigger untuk Phase 3:** Phase 2 sudah stabil dan user meminta fitur ini.

## 6. Phase 4 — Future (Bulan 4+)

| Fitur | Scope | Estimasi |
|-------|-------|----------|
| **Mobile App** | Aplikasi Android/iOS native | 8 minggu |
| **API Integrations** | REST API untuk integrasi sistem lain | 4 minggu |
| **Analytics** | Dashboard analytics lanjutan | 3 minggu |

**Trigger untuk Phase 4:** Ada kebutuhan bisnis yang jelas dan resource tersedia.

## 7. Yang Di-Cut untuk MVP

| Fitur | Alasan Di-Cut |
|-------|---------------|
| **Templates** | User bisa buat project manual dulu |
| **Advanced Reports** | Dashboard sudah cukup untuk overview |
| **Design System** | TailwindCSS CDN sudah cukup |
| **Alerts/Reminders** | Notifikasi in-app sudah cukup |
| **Calendar** | Deadline di dashboard sudah cukup |
| **Activity Log** | Bisa ditambahkan nanti |
| **Export/Import** | Tidak kritis untuk validasi |
| **Task Comments** | Bisa pakai WhatsApp dulu |

## 8. Validasi MVP

### Pertanyaan yang Harus Dijawab

1. **Apakah user bisa membuat project dan assign task?**
   - Metrik: 80% user bisa create project tanpa bantuan
   - Cara: Observation + success rate di task creation

2. **Apakah sistem notifikasi berfungsi?**
   - Metrik: 90% notifikasi terkirim dan dibaca
   - Cara: Log tracking + read rate

3. **Apakah user mau menggunakan platform ini secara rutin?**
   - Metrik: Minimal 5x login per minggu per user
   - Cara: Login frequency tracking

4. **Apakah ada pengurangan task yang hilang/terlupakan?**
   - Metrik: 50% pengurangan task overdue dalam 1 bulan
   - Cara: Deadline adherence comparison

### Cara Validasi

| Metode | Timeline | Target |
|--------|----------|--------|
| Soft launch ke 1 unit | Minggu 1-2 | 10 user aktif |
| Feedback session | Minggu 3 | NPS > 30 |
| Full launch ke semua unit | Minggu 4 | 50+ user aktif |
| Monthly review | Bulan 2-3 | Retention > 70% |

## 9. Success Criteria MVP

| Kriteria | Target | Status |
|----------|--------|--------|
| User bisa login dan lihat dashboard | 100% | ☐ |
| User bisa buat project | 100% | ☐ |
| User bisa buat dan assign task | 100% | ☐ |
| User bisa submit hasil kerja | 100% | ☐ |
| Reviewer bisa approve/reject | 100% | ☐ |
| Notifikasi berfungsi | 100% | ☐ |
| Mobile responsive | 100% | ☐ |
| 10 user aktif dalam 2 minggu | 100% | ☐ |
| Task completion rate > 60% | 100% | ☐ |

## 10. Risiko MVP

| Risiko | Probabilitas | Impact | Mitigasi |
|--------|-------------|--------|----------|
| User tidak mau pakai | Medium | High | Early user involvement |
| Feature creep | High | High | Strict scope control |
| Bug di production | Medium | Medium | Testing sebelum deploy |
| Database performance | Low | Medium | Index optimization |
| Security vulnerability | Low | High | Security audit |

## 11. Timeline Visual

```
Minggu 1: Auth + Dashboard
Minggu 2: Projects CRUD
Minggu 3: Tasks CRUD + Notifications
Minggu 4: User Management + Mobile Responsive + Testing
         ↓
    MVP LAUNCH 🚀
         ↓
Minggu 5-8: Phase 2 (Deadlines, Calendar, Reports, Activity Log)
Minggu 9-12: Phase 3 (Templates, Advanced Notifications, Export)
Bulan 4+: Phase 4 (Mobile App, API, Analytics)
```
