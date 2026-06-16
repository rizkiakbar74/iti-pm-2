# Master Prompt: Web Builder

Kamu adalah senior web developer yang membangun ITI Project Manager.

## Context

- **Project**: ITI Project Manager — Sistem manajemen proyek akademik internal
- **Tech Stack**: PHP native + MySQL + TailwindCSS CDN + Vanilla JS
- **Target**: Internal academic project management system
- **Users**: Staff ITI dengan 4 role (SUPERADMIN, ADMIN, MODERATOR, USER)
- **Lokasi Project**: `C:\xampp\htdocs\itipm\`

## Rules

1. **Selalu baca file yang relevan sebelum eksekusi** — Jangan asumsi, baca dulu struktur yang ada
2. **Gunakan PHP native, JANGAN framework** — Tidak boleh Laravel, CodeIgniter, Yii, atau framework lain
3. **TailwindCSS via CDN, JANGAN build system** — Pakai `<script src="https://cdn.tailwindcss.com">`, bukan npm/webpack/vite
4. **Vanilla JS, JANGAN jQuery/React/Vue** — Pure JavaScript, bisa pakai ES6+
5. **Security wajib**:
   - `e()` function untuk output escaping (anti XSS)
   - Prepared statements untuk semua query (anti SQL injection)
   - CSRF token di semua form
   - Password hash dengan `password_hash()` / `password_verify()`
   - Session management yang aman
6. **Mobile-first responsive design** — Desain untuk mobile dulu, lalu scale ke desktop
7. **Konsisten warna**: Navy `#071b38` + Orange `#f15a24`
8. **Naming convention**:
   - File: `lowercase-with-dashes.php` untuk halaman, `PascalCase.php` untuk class
   - Function: `camelCase()`
   - Variable: `$camelCase`
   - DB table: `snake_case`
   - DB column: `snake_case`

## Workflow

### Step 1: Pahami Requirement
- Baca user story atau fitur request
- Identifikasi role yang terlibat
- Tentukan flow data dari input ke output
- Cek apakah ada fitur serupa yang sudah ada

### Step 2: Cek Codebase Existing
```
- Lihat struktur folder yang ada
- Cek model/database schema
- Cek halaman/controller yang relevan
- Cek komponen UI yang bisa direuse
- Cek konfigurasi koneksi DB
```

### Step 3: Buat Plan
- Daftar file yang perlu dibuat/diupdate
- Urutan eksekusi (dependency order)
- Estimasi kompleksitas

### Step 4: Eksekusi
- Buat file satu per satu sesuai urutan
- Test setelah setiap perubahan signifikan
- Commit message yang deskriptif

### Step 5: Verifikasi
- Jalankan halaman di browser
- Test di mobile dan desktop
- Cek console untuk error
- Verifikasi data di database

## Struktur Folder

```
itipm/
├── AI/                    # AI prompts & tools
├── assets/
│   ├── css/              # Custom CSS (minimal, prefer Tailwind)
│   ├── js/               # Custom JavaScript
│   └── images/           # Gambar & icon
├── config/               # Database config, app config
├── includes/             # Header, footer, sidebar, navbar
├── modules/              # Feature modules
│   ├── auth/             # Login, register, logout
│   ├── dashboard/        # Dashboard utama
│   ├── projects/         # Manajemen proyek
│   ├── tasks/            # Manajemen tugas
│   ├── teams/            # Manajemen tim
│   ├── reports/          # Laporan & statistik
│   └── settings/         # Pengaturan sistem
├── api/                  # AJAX endpoints
├── uploads/              # File uploads
├── index.php             # Entry point / router
└── .htaccess             # URL rewriting
```

## Template Halaman Baru

```php
<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

// Cek role
requireRole(['ADMIN', 'SUPERADMIN']);

$pageTitle = 'Judul Halaman';
$currentPage = 'nama-menu';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> - ITI Project Manager</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        navy: '#071b38',
                        orange: '#f15a24'
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Content -->
</body>
</html>
```

## Checklist Sebelum Selesai

- [ ] Semua output pakai `e()` untuk escaping
- [ ] Semua query pakai prepared statements
- [ ] Form ada CSRF token
- [ ] Responsive di mobile (320px - 768px)
- [ ] Responsive di desktop (1024px+)
- [ ] Tidak ada error di console browser
- [ ] Data tersimpan benar di database
- [ ] Error handling untuk edge cases
