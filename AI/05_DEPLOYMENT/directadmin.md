# Panduan Deploy ke DirectAdmin

## Overview

DirectAdmin adalah control panel hosting yang mendukung PHP + MySQL, mirip dengan cPanel. Cocok untuk deploy ITI Project Manager.

## Prasyarat

- Akun hosting dengan DirectAdmin panel
- Akses ke DirectAdmin panel (biasanya `https://domain-anda.com:2222`)
- File project ITI Project Manager yang sudah lengkap

## Langkah Deploy

### 1. Login ke DirectAdmin Panel

1. Buka browser dan akses `https://domain-anda.com:2222`
2. Login dengan credential yang diberikan hosting provider
3. Anda akan melihat dashboard DirectAdmin

### 2. Buat MySQL Database + User

1. Menuju **Account Manager** > **MySQL Management**
2. Klik **Create New Database**
3. Isi informasi:
   - **Database Name**: `itipm` (akan menjadi `username_itipm`)
   - **Database User**: `itipm_user`
   - **Password**: Buat password yang kuat
4. Klik **Create Database**
5. **Catat** informasi berikut:
   - Database name (lengkap, termasuk prefix): `username_itipm`
   - Database user (lengkap): `username_itipm_user`
   - Password
   - Host: `localhost`

### 3. Import Schema ke Database

1. Klik **phpMyAdmin** di dashboard DirectAdmin
2. Login dengan credential database yang baru dibuat
3. Pilih database di panel kiri
4. Klik tab **Import** di bagian atas
5. Klik **Choose File** dan pilih `database/schema.sql`
6. Pastikan format file adalah **SQL**
7. Klik **Go** atau **Import** untuk menjalankan
8. Verifikasi dengan klik database di panel kiri - tabel harus sudah terbuat

### 4. Upload Files ke Server

**Via File Manager:**
1. Klik **File Manager** di dashboard DirectAdmin
2. Navigasi ke folder `public_html/`
3. Klik **Upload** di toolbar
4. Upload file ZIP project (jika bisa) atau upload folder per folder
5. Jika upload ZIP, extract di server:
   - Klik kanan pada file ZIP
   - Pilih **Extract**
   - Pilih destination: `/public_html/`

**Via FTP:**
1. Buka FTP client (FileZilla, WinSCP)
2. Gunakan credential FTP dari DirectAdmin:
   - Host: `domain-anda.com` atau IP server
   - Username: FTP username dari DirectAdmin
   - Password: FTP password
3. Upload ke folder `public_html/`

**Struktur folder yang benar:**
```
public_html/
├── config/
│   └── database.php
├── database/
│   └── schema.sql
├── assets/
│   ├── css/
│   ├── js/
│   └── images/
├── includes/
│   └── sessions/
├── pages/
├── index.php
├── login.php
├── dashboard.php
└── .htaccess
```

### 5. Edit Konfigurasi Database

Edit file `config/database.php` dengan credential database:

```php
<?php
// config/database.php

define('DB_HOST', 'localhost');
define('DB_NAME', 'username_itipm');     // Gunakan nama lengkap dengan prefix
define('DB_USER', 'username_itipm_user'); // Gunakan user lengkap dengan prefix
define('DB_PASS', 'password_anda_di_sini');
```

### 6. Set PHP Version

1. Kembali ke dashboard DirectAdmin
2. Menuju **Account Manager** > **Domain Setup**
3. Pilih domain Anda
4. Cari bagian **PHP Version** atau **Select PHP version**
5. Pilih **PHP 8.x** (PHP 8.0, 8.1, atau 8.2)
6. Klik **Save** atau **Apply**

Alternatif:
- Klik **Extra Features** > **Select PHP version**
- Pilih PHP 8.x dari dropdown
- Klik **Set as current**

### 7. Test Login

1. Buka browser dan akses `https://domain-anda.com/`
2. Halaman login ITI Project Manager harus muncul
3. Login dengan akun demo:
   - **Username**: admin
   - **Password**: admin123
4. Verifikasi:
   - Dashboard menampilkan data dengan benar
   - Menu navigasi berfungsi
   - Task bisa dibuat dan diedit
   - File upload berfungsi
   - Logout berfungsi

## Konfigurasi Tambahan

### PHP Settings

Pastikan PHP settings memadai. Buka **Extra Features** > **PHP Settings** atau edit `.htaccess`:

```apache
# PHP Settings
php_value upload_max_filesize 10M
php_value post_max_size 12M
php_value max_execution_time 30
php_value memory_limit 128M
php_value max_input_time 60
```

### File Permissions

Set permissions yang benar untuk folder yang perlu ditulis:

```bash
# Folder images (untuk upload gambar)
chmod 755 assets/images/
chmod 755 assets/images/tasks/

# Folder sessions
chmod 755 includes/sessions/

# File config (bisa dibaca tapi tidak ditulis oleh web)
chmod 644 config/database.php
```

### URL Rewriting

Pastikan `.htaccess` ada di root `public_html/`:

```apache
RewriteEngine On
RewriteBase /

# Force HTTPS
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]

# Prevent directory listing
Options -Indexes

# Block access to sensitive files
<FilesMatch "\.(sql|log|env|bak)$">
    Order Allow,Deny
    Deny from all
</FilesMatch>
```

### Error Logging

Untuk production, matikan display error dan aktifkan logging:

```apache
# Di .htaccess
php_flag display_errors off
php_flag log_errors on
php_value error_log /home/username/logs/php-error.log
```

Atau di PHP:
```php
<?php
// Di index.php atau config file
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', '/home/username/logs/php-error.log');
```

## Troubleshooting

### Masalah Umum di DirectAdmin

| Masalah | Penyebab | Solusi |
|---------|----------|--------|
| **Error 500** | PHP error atau .htaccess salah | Cek error log, matikan display errors |
| **Database connection failed** | Credential salah atau prefix salah | Gunakan nama lengkap dengan prefix username |
| **Blank page** | PHP fatal error | Aktifkan display_errors sementara |
| **403 Forbidden** | Permission salah | Set chmod 755 untuk folder, 644 untuk file |
| **Session tidak tersimpan** | Folder session tidak writable | chmod 755 includes/sessions/ |
| **File upload gagal** | upload_max_filesize terlalu kecil | Set ke 10M di PHP settings |

### Cek Error Log

1. Buka **System Info & Files** > **Log Viewer**
2. Atau akses file log langsung via File Manager:
   - `/home/username/logs/php-error.log`
   - `/home/username/logs/error.log`

### Reset Database

Jika perlu reset database:
1. Buka phpMyAdmin
2. Pilih database
3. Klik **Operations** > **Drop the database**
4. Buat ulang database dari langkah 2
5. Import schema ulang

## Catatan Penting

- **Jangan** upload folder `AI/` ke production (hanya untuk dokumentasi internal)
- **Jangan** expose `config/database.php` ke publik
- **Gunakan** HTTPS untuk keamanan
- **Backup** database secara berkala melalui phpMyAdmin
- **Catat** semua credential database di tempat yang aman
- **Test** semua fitur setelah deploy: login, CRUD, upload, logout
