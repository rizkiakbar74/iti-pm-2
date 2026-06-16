# Testing Checklist - ITI Project Manager

## Metode Testing

- **Manual testing only** - Tidak ada automated test framework
- **Tidak menggunakan:** PHPUnit, Jest, Cypress, atau tool testing lainnya
- **Browser:** Chrome, Firefox, Safari (mobile + desktop)

---

## 1. Authentication Testing

### Login
- [ ] Login dengan akun SUPERADMIN (superadmin@itipm.com)
- [ ] Login dengan akun ADMIN (admin@itipm.com)
- [ ] Login dengan akun MODERATOR (moderator@itipm.com)
- [ ] Login dengan akun USER (user@itipm.com)
- [ ] Test email yang tidak terdaftar
- [ ] Test password yang salah
- [ ] Test field kosong
- [ ] Test XSS di field email
- [ ] Test SQL injection di field email

### Session
- [ ] Session timeout setelah 2 jam idle
- [ ] Session destroy saat logout
- [ ] Session tidak bisa diakses setelah logout
- [ ] Session tetap aktif setelah refresh halaman

### Logout
- [ ] Logout berhasil dan redirect ke login
- [ ] Tombol back tidak bisa mengakses halaman sebelumnya
- [ ] Session benar-benar dihancurkan

---

## 2. Dashboard Testing

### KPI Cards
- [ ] Total Projects sesuai dengan database
- [ ] Total Tasks sesuai dengan database
- [ ] Pending Reviews sesuai dengan database
- [ ] Overdue Tasks sesuai dengan database

### Charts
- [ ] Task Status pie chart render dengan benar
- [ ] Project Progress bar chart render dengan benar
- [ ] Activity Timeline menampilkan data terbaru
- [ ] Charts responsive di mobile

---

## 3. Projects Testing

### List View
- [ ] Daftar proyek tampil dengan benar
- [ ] Filter by status (active, completed, review, draft, archived)
- [ ] Search by project name
- [ ] Pagination berfungsi
- [ ] Sort by deadline, created_at, title

### CRUD Operations
- [ ] Create project baru
- [ ] Edit project (title, description, status, deadline)
- [ ] Archive project
- [ ] Delete project (soft delete)
- [ ] Restore project dari archive

### Members
- [ ] Add member ke project
- [ ] Remove member dari project
- [ ] Change member role (manager/member)
- [ ] Cek role permissions (manager vs member)

---

## 4. Tasks Testing

### List View
- [ ] Daftar task tampil dengan benar
- [ ] Filter by status (open, submitted, approved, rejected)
- [ ] Filter by priority (high, medium, low)
- [ ] Filter by assignee
- [ ] Search by task name
- [ ] Pagination berfungsi

### CRUD Operations
- [ ] Create task baru
- [ ] Edit task (title, description, priority, deadline)
- [ ] Delete task (soft delete)
- [ ] Assign task ke user

### Task Workflow
- [ ] Submit task untuk review
- [ ] Approve task
- [ ] Reject task
- [ ] Reopen task dari approved
- [ ] Reopen task dari rejected

### Comments
- [ ] Add comment ke task
- [ ] Lihat semua comments
- [ ] Comment timestamp benar
- [ ] Comment author benar

---

## 5. Deadlines Testing

### View
- [ ] Deadline grouped sections tampil dengan benar
- [ ] Overdue tasks ditampilkan di section tersendiri
- [ ] Upcoming deadlines dalam 7 hari
- [ ] Future deadlines

### Reminder
- [ ] Reminder functionality berfungsi
- [ ] Notification terkirim saat deadline mendekat
- [ ] Reminder bisa dikirim manual

---

## 6. Calendar Testing

### Views
- [ ] Month view tampil dengan benar
- [ ] Week view tampil dengan benar
- [ ] List view tampil dengan benar
- [ ] Switch between views berfungsi

### Features
- [ ] Event dots tampil di tanggal yang ada task
- [ ] Click date untuk melihat task
- [ ] Navigate antar bulan/minggu
- [ ] Today button berfungsi

### Export
- [ ] Export calendar ke .ics file
- [ ] File .ics bisa di-import ke Google Calendar
- [ ] File .ics bisa di-import ke Apple Calendar
- [ ] File .ics bisa di-import ke Outlook

---

## 7. Reports Testing

### Charts
- [ ] Task completion rate chart
- [ ] Project status distribution
- [ ] User productivity chart
- [ ] Overdue tasks chart

### Export
- [ ] Export ke CSV
- [ ] Data CSV lengkap dan benar
- [ ] Format tanggal benar

---

## 8. Notifications Testing

### Features
- [ ] Notification list tampil dengan benar
- [ ] Unread notification badge
- [ ] Mark as read per notification
- [ ] Mark all as read
- [ ] Filter by type (deadline, task, project, system)
- [ ] Click notification untuk navigate ke halaman terkait

---

## 9. Activity Log Testing

### Features
- [ ] Activity log tampil dengan benar
- [ ] Filter by user
- [ ] Filter by action type
- [ ] Filter by date range
- [ ] Export activity log

---

## 10. User Management Testing (Admin)

### Features
- [ ] List users tampil dengan benar
- [ ] Create user baru
- [ ] Edit user (name, email, role, unit, status)
- [ ] Delete user (soft delete)
- [ ] Search users
- [ ] Filter by role
- [ ] Filter by status

---

## 11. Mobile Testing

### Navigation
- [ ] Bottom nav tampil di semua halaman
- [ ] Bottom nav berfungsi navigate ke halaman
- [ ] Drawer menu buka/tutup
- [ ] Active state di bottom nav

### Responsive Layouts
- [ ] Dashboard responsive
- [ ] Projects page responsive
- [ ] Tasks page responsive
- [ ] Deadlines page responsive
- [ ] Calendar page responsive
- [ ] Reports page responsive
- [ ] Notifications page responsive
- [ ] Settings page responsive

### Mobile-Specific
- [ ] Touch gestures berfungsi
- [ ] No horizontal scroll
- [ ] Font size cukup besar
- [ ] Tap targets cukup besar (min 44px)

---

## 12. Security Testing

### CSRF Protection
- [ ] Form submission tanpa CSRF token gagal
- [ ] Form submission dengan CSRF token berhasil
- [ ] CSRF token berubah per session

### XSS Prevention
- [ ] Input script tag tidak di-render
- [ ] Input HTML tags tidak di-render
- [ ] Output selalu di-escape dengan e()

### SQL Injection
- [ ] Input ' OR '1'='1 tidak mengembalikan semua data
- [ ] Input semicolon tidak bisa execute multiple queries
- [ ] Prepared statements digunakan di semua query

### Authentication
- [ ] Halaman tidak bisa diakses tanpa login
- [ ] Session timeout berfungsi
- [ ] Role-based access control berfungsi

---

## 13. Browser Testing

### Desktop
- [ ] Chrome (latest) - Semua fitur berfungsi
- [ ] Firefox (latest) - Semua fitur berfungsi
- [ ] Safari (latest) - Semua fitur berfungsi
- [ ] Edge (latest) - Semua fitur berfungsi

### Mobile
- [ ] Chrome Mobile (Android) - Responsive, semua fitur berfungsi
- [ ] Safari Mobile (iOS) - Responsive, semua fitur berfungsi
- [ ] Samsung Internet - Responsive, semua fitur berfungsi

### Resolution Testing
- [ ] 1920x1080 (Full HD)
- [ ] 1366x768 (Laptop)
- [ ] 768x1024 (Tablet portrait)
- [ ] 1024x768 (Tablet landscape)
- [ ] 375x667 (iPhone SE)
- [ ] 414x896 (iPhone XR)
- [ ] 360x800 (Android)

---

## 14. Performance Testing

### Load Time
- [ ] Halaman load dalam 3 detik
- [ ] Images di-compress
- [ ] CSS di-minify (optional)
- [ ] JavaScript di-minify (optional)

### Database
- [ ] Query time < 100ms
- [ ] Index digunakan di semua query
- [ ] N+1 query tidak ada

---

## Bug Reporting Format

Ketika menemukan bug, gunakan format:

```
**Judul:** [Judul bug]

**Deskripsi:** [Deskripsi singkat bug]

**Langkah Reproduksi:**
1. [Langkah 1]
2. [Langkah 2]
3. [Langkah 3]

**Expected Behavior:** [Apa yang seharusnya terjadi]

**Actual Behavior:** [Apa yang sebenarnya terjadi]

**Screenshot:** [Screenshot jika ada]

**Environment:**
- Browser: [Chrome/Firefox/Safari]
- OS: [Windows/macOS/Linux]
- Resolution: [1920x1080]
```

---

## Testing Prioritas

### P0 - Critical (Harus fix sebelum release)
- Login/logout berfungsi
- Data tidak hilang/corrupt
- Security vulnerabilities

### P1 - High (Harus fix sebelum release)
- CRUD operations berfungsi
- Mobile responsive
- Browser compatibility

### P2 - Medium (Fix setelah release)
- UI/UX minor issues
- Performance optimization
- Edge cases

### P3 - Low (Fix when possible)
- Nice to have features
- Cosmetic issues
