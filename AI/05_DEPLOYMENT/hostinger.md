# Panduan Deploy ke Hostinger

## Overview

Hostinger menyediakan shared hosting yang mendukung PHP + MySQL, cocok untuk project ITI Project Manager yang dibangun dengan PHP native.

## Prasyarat

- Akun Hostinger (minimal plan Premium)
- File project ITI Project Manager yang sudah lengkap
- MySQL database yang akan dibuat di hPanel

## Langkah Deploy

### 1. Buat Database MySQL di hPanel

1. Login ke hPanel (hpanel.hostinger.com)
2. Menuju **Databases** > **MySQL Databases**
3. Klik **Create Database**
4. Isi informasi database:
   - **Database Name**: `itipm_db` (atau sesuai keinginan)
   - **Database User**: `itipm_user`
   - **Password**: Buat password yang kuat
5. Catat informasi berikut untuk konfigurasi:
   - Database name
   - Database user
   - Password
   - Host (biasanya `localhost`)

### 2. Import Schema ke Database

1. Buka **phpMyAdmin** dari hPanel
2. Pilih database yang baru dibuat
3. Klik tab **Import**
4. Klik **Choose File** dan pilih `database/schema.sql`
5. Klik **Go** untuk menjalankan import
6. Verifikasi tabel sudah terbuat dengan melihat di tab **Structure**

### 3. Edit Konfigurasi Database

Edit file `config/database.php` dengan informasi database dari langkah 1:

```php
<?php
// config/database.php

define('DB_HOST', 'localhost');
define('DB_NAME', 'itipm_db');
define('DB_USER', 'itipm_user');
define('DB_PASS', 'password_anda_di_sini');
```

### 4. Upload Semua File ke Server

**Via File Manager:**
1. Buka **File Manager** dari hPanel
2. Navigasi ke folder `public_html/`
3. Upload seluruh folder project (kecuali folder `AI/`)
4. Pastikan struktur folder tetap seperti aslinya:
   ```
   public_html/
   ├── config/
   ├── database/
   ├── assets/
   │   ├── css/
   │   ├── js/
   │   └── images/
   ├── includes/
   ├── pages/
   ├── index.php
   └── .htaccess
   ```

**Via FTP:**
1. Gunakan FTP client (FileZilla, WinSCP, dll)
2. Connect ke server dengan credential FTP dari hPanel
3. Upload ke folder `public_html/`

### 5. Set PHP Version

1. Buka hPanel > **PHP Configuration**
2. Pilih **PHP 8.x** (minimal PHP 8.0)
3. Klik **Update** untuk menyimpan perubahan

### 6. Test Login

1. Buka browser dan akses `https://domain-anda.com/`
2. Halaman login harus muncul
3. Login dengan akun demo:
   - **Username**: admin
   - **Password**: admin123
4. Verifikasi dashboard dan fitur berjalan normal

## Konfigurasi Tambahan

### URL Rewriting (.htaccess)

Pastikan file `.htaccess` ada di root `public_html/` untuk URL rewriting:

```apache
RewriteEngine On
RewriteBase /

# Redirect non-www ke www (opsional)
RewriteCond %{HTTP_HOST} !^www\. [NC]
RewriteRule ^(.*)$ https://www.%{HTTP_HOST}/$1 [R=301,L]

# Redirect HTTP ke HTTPS
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]

# Prevent directory listing
Options -Indexes

# Protect sensitive files
<FilesMatch "\.(sql|log|env)$">
    Order Allow,Deny
    Deny from all
</FilesMatch>
```

### Session Storage

Pastikan folder `sessions/` atau path session writable:

```bash
chmod 755 includes/sessions/
```

Jika menggunakan database untuk session, pastikan session sudah ter-import dengan benar.

### File Upload Folder

Folder untuk menyimpan gambar task harus writable:

```bash
chmod 755 assets/images/
chmod 755 assets/images/tasks/
```

### Error Logging

Untuk production, pastikan error logging dikonfigurasi dengan benar:

1. Buka **PHP Configuration** di hPanel
2. Atur:
   - `display_errors = Off`
   - `log_errors = On`
   - `error_log = /home/username/logs/php-error.log`

3. Atau tambahkan di `.htaccess`:
   ```apache
   php_flag display_errors off
   php_flag log_errors on
   ```

## Troubleshooting

### Masalah Umum

| Masalah | Solusi |
|---------|--------|
| Error 500 | Cek error log di hPanel, pastikan PHP version benar |
| Database connection failed | Verifikasi credential di `config/database.php` |
| Blank page | Aktifkan `display_errors` sementara untuk debugging |
| Session tidak tersimpan | Pastikan folder session writable |
| File upload gagal | Cek `upload_max_filesize` di PHP config (minimal 10MB) |

### Cek PHP Configuration

Pastikan setting PHP minimal:
- `upload_max_filesize = 10M`
- `post_max_size = 12M`
- `max_execution_time = 30`
- `memory_limit = 128M`

## Catatan Penting

- Jangan upload folder `AI/` ke production (hanya untuk dokumentasi internal)
- Pastikan `config/database.php` tidak di-expose ke publik
- Gunakan HTTPS untuk keamanan
- Backup database secara berkala melalui phpMyAdmin
