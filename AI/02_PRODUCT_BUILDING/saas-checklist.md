# SaaS Checklist — Adapted for Internal Tool (ITI PM)

## 1. Keterangan

ITI PM **bukan SaaS** — ini adalah internal tool untuk Institut Teknologi Indonesia. Namun banyak concern SaaS yang tetap relevan untuk memastikan kualitas dan keamanan produk.

**Deployment:** Single server (XAMPP) di dalam jaringan kampus
**Akses:** Browser-based, semua user di jaringan yang sama
**Biaya:** Tidak ada (internal development)

## 2. Multi-Tenancy

Meskipun single-deployment, ITI PM tetap butuh data isolation berdasarkan unit.

| Checklist | Status | Catatan |
|-----------|--------|---------|
| Data isolation per unit | ☑ | SUPERADMIN lihat semua, lainnya lihat unit sendiri |
| Row-level security | ☑ | Query filter berdasarkan user_id dan project_members |
| Cross-unit access control | ☑ | Hanya SUPERADMIN bisa akses data unit lain |
| Unit-based reporting | ☑ | Report difilter berdasarkan scope user |
| Data export per unit | ☐ | Phase 3 — Export laporan per unit |

### Implementation

```php
// Contoh filtering di dashboard.php
if ($user['role'] === 'SUPERADMIN') {
    $projectWhere = "1=1";
    $params = [];
} else {
    $projectWhere = "p.id IN (SELECT project_id FROM project_members WHERE user_id = ?)";
    $params = [$user['id']];
}
```

## 3. Authentication & Authorization

| Checklist | Status | Catatan |
|-----------|--------|---------|
| Secure password hashing | ☑ | `password_hash()` dengan bcrypt |
| Session management | ☑ | Session-based, strict mode enabled |
| CSRF protection | ☑ | CSRF token di semua form |
| Idle timeout | ☑ | 2 jam idle → auto logout |
| Login brute-force protection | ☐ | Phase 2 — Rate limiting |
| Password complexity requirements | ☐ | Phase 2 — Min 8 chars, mixed case |
| Account lockout | ☐ | Phase 2 — 5 attempts → lock 15 min |
| Session fixation prevention | ☑ | `session_regenerate_id()` |
| Secure cookie settings | ☑ | HttpOnly, SameSite=Lax, Secure (HTTPS) |

### Security Headers

```php
// Sudah diimplementasi di auth.php
header('X-Frame-Options: SAMEORIGIN');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
```

## 4. Billing & Subscription

| Checklist | Status | Catatan |
|-----------|--------|---------|
| Payment gateway | N/A | Internal tool, tidak ada billing |
| Subscription management | N/A | Tidak ada subscription |
| Invoice generation | N/A | Tidak ada invoice |
| Trial period | N/A | Semua user langsung aktif |
| Usage-based pricing | N/A | Tidak ada pricing |

## 5. Scaling & Performance

| Checklist | Status | Catatan |
|-----------|--------|---------|
| Database indexing | ☑ | Primary keys, foreign keys, email unique |
| Query optimization | ☑ | Prepared statements, JOIN optimization |
| Caching strategy | ☐ | Phase 2 — Session-based caching |
| CDN for assets | ☐ | Phase 3 — TailwindCSS CDN sudah ada |
| Image optimization | ☐ | Phase 2 — Compress avatar uploads |
| Database connection pooling | N/A | Single server, PDO persistent connection |
| Load balancing | N/A | Single server deployment |
| Auto-scaling | N/A | Single server deployment |
| Monitoring | ☑ | Activity logs sebagai audit trail |
| Logging | ☑ | Activity logs + error handling |

### Performance Targets

| Metrik | Target | Status |
|--------|--------|--------|
| Page load time | < 2 detik | ☐ |
| Database query time | < 500ms | ☐ |
| Concurrent users | 50+ | ☐ |
| Uptime | > 99% | ☐ |

## 6. Support & Maintenance

| Checklist | Status | Catatan |
|-----------|--------|---------|
| Admin panel | ☑ | User management, role management |
| User self-service | ☑ | Profile edit, password change |
| Error reporting | ☐ | Phase 2 — Error logging |
| Help documentation | ☐ | Phase 3 — User guide |
| Contact support | ☐ | Admin email/WhatsApp |
| Bug reporting mechanism | ☐ | Phase 2 — In-app bug report |
| Feature request system | ☐ | Phase 3 — Feedback form |

## 7. Backup & Recovery

| Checklist | Status | Catatan |
|-----------|--------|---------|
| Automated database backup | ☑ | admin-backup.php (manual trigger) |
| Backup scheduling | ☐ | Phase 2 — Cron job harian |
| Backup storage | ☑ | Download ke local machine |
| Disaster recovery plan | ☐ | Phase 3 — Documented procedure |
| Data retention policy | ☐ | Phase 3 — 1 tahun data aktif |
| Soft delete implementation | ☑ | Semua tabel pakai deleted_at |

### Backup Implementation

```php
// admin-backup.php — Sudah diimplementasi
// Generate SQL dump untuk download
// File: actions/admin-backup.php
```

## 8. Compliance & Privacy

| Checklist | Status | Catatan |
|-----------|--------|---------|
| Data privacy compliance | ☑ | Data hanya di server internal |
| GDPR-like policies | N/A | Internal tool, bukan public |
| Audit trail | ☑ | Activity logs semua aktivitas |
| Data access logging | ☑ | Login tracking, activity logs |
| User consent | N/A | Internal tool, tidak perlu consent |
| Data portability | ☐ | Phase 3 — Export user data |
| Right to deletion | ☑ | Soft delete implemented |

## 9. User Management

| Checklist | Status | Catatan |
|-----------|--------|---------|
| User invitation | ☑ | Admin bisa buat user baru |
| Role-based access | ☑ | 4 role: SUPERADMIN, ADMIN, MODERATOR, USER |
| User deactivation | ☑ | Status inactive + soft delete |
| Profile management | ☑ | User bisa edit profil sendiri |
| Avatar upload | ☐ | Phase 2 — Upload foto profil |
| Unit/department management | ☑ | Unit field di user |
| User search | ☑ | Search di dashboard |

## 10. Monitoring & Observability

| Checklist | Status | Catatan |
|-----------|--------|---------|
| Activity logging | ☑ | Semua aksi tercatat |
| Error logging | ☐ | Phase 2 — PHP error log |
| User behavior tracking | ☑ | Login frequency, feature usage |
| Performance monitoring | ☐ | Phase 3 — Query timing |
| Alert system | ☐ | Phase 2 — Deadline reminders |
| Dashboard health check | ☐ | Phase 3 — System status page |

## 11. Deployment & DevOps

| Checklist | Status | Catatan |
|-----------|--------|---------|
| Version control | ☐ | Git repository setup |
| Deployment process | ☑ | Copy files ke XAMPP htdocs |
| Rollback mechanism | ☐ | Phase 2 — Backup before deploy |
| Environment configuration | ☑ | config/database.php |
| Database migrations | ☐ | Phase 2 — Migration scripts |
| CI/CD pipeline | N/A | Manual deployment |
| Staging environment | ☐ | Phase 3 — Separate dev/prod |

## 12. Documentation

| Checklist | Status | Catatan |
|-----------|--------|---------|
| API documentation | N/A | Tidak ada API |
| User guide | ☐ | Phase 3 — User manual |
| Admin guide | ☐ | Phase 3 — Admin manual |
| Developer documentation | ☐ | Phase 3 — Code documentation |
| Setup instructions | ☐ | Phase 2 — README.md |
| Changelog | ☐ | Phase 2 — Version tracking |

## 13. Roadmap Prioritas

### Phase 1 (MVP) — Sudah diimplementasi
- ✅ Authentication & session
- ✅ User management
- ✅ Project management
- ✅ Task management
- ✅ Basic notifications
- ✅ Activity logging
- ✅ Mobile responsive
- ✅ Database backup

### Phase 2 (Enhancement)
- ☐ Rate limiting (brute-force protection)
- ☐ Password complexity requirements
- ☐ Automated backup scheduling
- ☐ Error logging
- ☐ Avatar upload
- ☐ Setup documentation (README.md)
- ☐ Changelog tracking

### Phase 3 (Advanced)
- ☐ User guide documentation
- ☐ Admin guide documentation
- ☐ Code documentation
- ☐ Data retention policy
- ☐ Export per unit
- ☐ Data portability
- ☐ System status page

### Phase 4 (Future)
- ☐ CI/CD pipeline
- ☐ Staging environment
- ☐ Performance monitoring
- ☐ Alert system
