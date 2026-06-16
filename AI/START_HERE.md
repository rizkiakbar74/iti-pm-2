# AI COWORKER OS V1 — ITI Project Manager

## Project Info
- **Nama**: ITI Project Manager
- **Tujuan**: Sistem Informasi Manajemen Tugas & Proyek untuk Institut Teknologi Indonesia
- **Tech Stack**: PHP 8.x native + MariaDB + TailwindCSS CDN + Vanilla JS
- **Theme**: Navy #071b38 + Orange #f15a24
- **Target**: Internal academic staff (4 roles: SUPERADMIN, ADMIN, MODERATOR, USER)

## Folder Guide
| Folder | Isi | Gunakan Untuk |
|--------|-----|---------------|
| `01_PROFILE/` | Profil working style | Preferensi dan aturan kerja |
| `02_PRODUCT_BUILDING/` | PRD, MVP, feature prioritization | Perencanaan produk |
| `03_UI_UX/` | Mobile rules, responsive, dashboard | Desain UI/UX |
| `04_DEVELOPMENT/` | Coding standard, security, DB, API | Standar pengembangan |
| `05_DEPLOYMENT/` | Hostinger, Vercel, DirectAdmin, Backup | Panduan deployment |
| `06_PROMPTS/` | Master prompts untuk AI | Prompt templates |
| `07_TEMPLATES/` | PRD, SRS, SDD, Project Plan, Test Plan | Template dokumen |
| `08_CHECKLISTS/` | Kickoff, Pre-launch, Post-launch | Checklist verifikasi |

## Workflow
```
1. Baca folder ini          ← Kamu sedang di sini
2. Buat/Update PRD          → 07_TEMPLATES/PRD.md
3. Buat/Update SRS          → 07_TEMPLATES/SRS.md
4. Database design          → 04_DEVELOPMENT/database-design.md
5. UI/UX design             → 03_UI_UX/
6. Implementasi kode        → 04_DEVELOPMENT/coding-standard.md
7. Testing                  → 08_CHECKLISTS/ + 04_DEVELOPMENT/testing-checklist.md
8. Deployment               → 05_DEPLOYMENT/
```

## Codebase Entry Points
- `index.php` — Main dispatcher (?page=X)
- `login.php` — Login page
- `includes/auth.php` — Session bootstrap
- `includes/header.php` — HTML head + CSS (termasuk mobile styles)
- `includes/sidebar.php` — Navigation (mobile drawer + bottom nav + desktop sidebar)
- `includes/footer.php` — JavaScript
- `config/database.php` — PDO connection
- `database/schema.sql` — DB schema + seed data
