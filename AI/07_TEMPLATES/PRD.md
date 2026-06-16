# Product Requirement Document
## ITI Project Manager

### 1. Product Overview
- Nama: ITI Project Manager
- Versi: 1.0.0
- Tujuan: Sistem informasi manajemen tugas dan proyek untuk ITI
- Target User: Staff, dosen, dan admin Institut Teknologi Indonesia

### 2. Problem Statement
[Tulis masalah yang diselesaikan]

### 3. Solution Overview
[Tulis solusi yang ditawarkan]

### 4. User Roles
| Role | Description |
|------|-------------|
| SUPERADMIN | Full access |
| ADMIN | Manage users, review tasks |
| MODERATOR | Create projects, assign tasks |
| USER | View tasks, submit work |

### 5. Features
| Feature | Priority | Status |
|---------|----------|--------|
| Dashboard | P0 | Done |
| Projects | P0 | Done |
| Tasks | P0 | Done |
| Deadlines | P1 | Done |
| Calendar | P1 | Done |
| Reports | P2 | Done |
| Notifications | P1 | Done |
| Activity Log | P2 | Done |

### 6. Data Model
[Refer to database/schema.sql]

### 7. Technical Architecture
- Backend: PHP 8.x native
- Database: MariaDB
- Frontend: TailwindCSS CDN + Vanilla JS
- Deployment: XAMPP (dev), Shared hosting (prod)

### 8. Success Metrics
- User adoption rate
- Task completion rate
- Deadline adherence

### 9. Timeline
- Phase 1: Core features (Dashboard, Projects, Tasks)
- Phase 2: Secondary features (Deadlines, Calendar, Reports)
- Phase 3: Polish and deployment

### 10. Risks
| Risk | Impact | Mitigation |
|------|--------|------------|
| Low user adoption | High | Training, simple UX |
| Security breach | High | CSRF, XSS prevention |
| Performance issues | Medium | Query optimization |
