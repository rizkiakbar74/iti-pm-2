# Backup Strategy - ITI Project Manager

## Overview

Panduan lengkap untuk backup dan restore data ITI Project Manager. Backup adalah kunci untuk memastikan data tidak hilang karena kerusakan, human error, atau serangan.

## Database Backup

### Manual Backup

#### Via admin-backup.php (JSON Format)

Project ini menyediakan halaman admin backup yang bisa diakses dari browser:

1. Login ke aplikasi dengan akun admin
2. Akses halaman backup: `https://domain-anda.com/pages/admin-backup.php`
3. Klik tombol **Export Database (JSON)**
4. File JSON akan otomatis terdownload ke komputer Anda
5. Simpan file backup di tempat yang aman

**Format backup JSON:**
```json
{
  "export_date": "2026-06-16 10:30:00",
  "app_name": "ITI Project Manager",
  "tables": {
    "users": [...],
    "projects": [...],
    "tasks": [...]
  }
}
```

**Kelebihan JSON format:**
- Bisa dibaca manusia
- Mudah di-import kembali ke aplikasi
- Bisa diproses oleh script PHP

#### Via phpMyAdmin (SQL Format)

1. Login ke phpMyAdmin dari hosting panel
2. Pilih database `itipm_db` (atau nama database Anda)
3. Klik tab **Export**
4. Pilih metode export:
   - **Quick**: Export semua tabel dengan setting default
   - **Custom**: Pilih tabel tertentu, format SQL
5. Pastikan format: **SQL**
6. Klik **Go** untuk download file `.sql`
7. Rename file dengan format: `itipm_backup_YYYY-MM-DD.sql`

**Contoh:**
```
itipm_backup_2026-06-16.sql
```

### Automated Backup (VPS/Dedicated Server)

Jika menggunakan VPS, setup cron job untuk backup otomatis:

#### Setup Cron Job

```bash
# Edit crontab
crontab -e

# Tambahkan baris berikut untuk backup harian jam 2 pagi
0 2 * * * /home/username/backup.sh >> /home/username/logs/backup.log 2>&1
```

#### Script Backup Otomatis

```bash
#!/bin/bash
# /home/username/backup.sh

# Konfigurasi
DB_NAME="itipm_db"
DB_USER="itipm_user"
DB_PASS="password_anda"
BACKUP_DIR="/home/username/backups"
DATE=$(date +%Y-%m-%d_%H-%M)
RETENTION_DAYS=7

# Buat folder backup jika belum ada
mkdir -p $BACKUP_DIR

# Backup database
mysqldump -u$DB_USER -p$DB_PASS $DB_NAME > $BACKUP_DIR/db_$DATE.sql

# Backup files (hanya yang penting)
tar -czf $BACKUP_DIR/files_$DATE.tar.gz \
    /home/username/public_html/config/ \
    /home/username/public_html/database/ \
    /home/username/public_html/assets/images/ \
    /home/username/public_html/includes/

# Hapus backup yang lebih dari 7 hari
find $BACKUP_DIR -name "*.sql" -mtime +$RETENTION_DAYS -delete
find $BACKUP_DIR -name "*.tar.gz" -mtime +$RETENTION_DAYS -delete

echo "Backup completed: $DATE"
```

## File Backup

### File yang Perlu Dibackup

**Prioritas Tinggi (KRITIS):**
| File | Lokasi | Alasan |
|------|--------|--------|
| `config/database.php` | `config/` | Konfigurasi koneksi database |
| `database/schema.sql` | `database/` | Struktur database |
| `assets/images/` | `assets/` | Gambar task dan upload user |

**Prioritas Sedang:**
| File | Lokasi | Alasan |
|------|--------|--------|
| Seluruh folder `includes/` | `includes/` | Fungsi-fungsi PHP |
| Seluruh folder `pages/` | `pages/` | Halaman aplikasi |
| `*.php` files | root | File PHP utama |

**Prioritas Rendah:**
| File | Lokasi | Alasan |
|------|--------|--------|
| `assets/css/` | `assets/` | File CSS |
| `assets/js/` | `assets/` | File JavaScript |
| `AI/` | `AI/` | Dokumentasi (tidak perlu di production) |

### Cara Backup Files

**Via File Manager:**
1. Login ke hosting panel
2. Buka File Manager
3. Pilih folder `public_html/`
4. Pilih semua file (Ctrl+A)
5. Klik **Compress** atau **ZIP**
6. Download file ZIP yang sudah dibuat

**Via FTP:**
1. Connect ke server dengan FTP client
2. Download seluruh folder `public_html/`
3. Simpan di komputer lokal

**Via SSH (VPS):**
```bash
# Backup seluruh public_html
tar -czf /home/username/backups/full_$(date +%Y-%m-%d).tar.gz \
    /home/username/public_html/

# Backup hanya file penting
tar -czf /home/username/backups/important_$(date +%Y-%m-%d).tar.gz \
    /home/username/public_html/config/ \
    /home/username/public_html/database/ \
    /home/username/public_html/assets/images/ \
    /home/username/public_html/includes/ \
    /home/username/public_html/*.php
```

## Backup Schedule

### Harian

| Item | Waktu | Retensi | Metode |
|------|-------|---------|--------|
| Database (SQL) | 02:00 | 7 hari | mysqldump / phpMyAdmin |

### Mingguan

| Item | Waktu | Retensi | Metode |
|------|-------|---------|--------|
| Database (SQL) | Minggu 03:00 | 4 minggu | mysqldump |
| Files (tar.gz) | Minggu 03:30 | 4 minggu | tar |

### Bulanan

| Item | Waktu | Retensi | Metode |
|------|-------|---------|--------|
| Full backup (DB + Files) | Tanggal 1, 04:00 | 12 bulan | tar + mysqldump |

### Schedule Summary

```
Harian:    [DB] ─────────────────────────────► 7 hari terakhir
Mingguan:  [DB + Files] ────────────────────► 4 minggu terakhir
Bulanan:   [Full Backup] ──────────────────► 12 bulan terakhir
```

## Restore Process

### Restore Database

#### Dari File SQL (phpMyAdmin)

1. Login ke phpMyAdmin
2. Pilih database target
3. Klik tab **Import**
4. Klik **Choose File** dan pilih file backup `.sql`
5. Pastikan format: **SQL**
6. Centang **"Add DROP TABLE"** (untuk menghapus tabel lama)
7. Klik **Go** untuk menjalankan restore
8. Verifikasi data dengan browse tabel

#### Dari File JSON (Admin Backup)

1. Login ke aplikasi ITI Project Manager
2. Akses halaman admin backup
3. Klik **Import Database (JSON)**
4. Pilih file backup `.json`
5. Klik **Import** dan konfirmasi
6. Data akan ter-import ke database

#### Dari Command Line (VPS)

```bash
# Restore database dari file SQL
mysql -u itipm_user -p itipm_db < /path/to/backup.sql

# Atau dengan pipe
cat backup.sql | mysql -u itipm_user -p itipm_db
```

### Restore Files

1. **Download** backup file dari storage (cloud/local)
2. **Upload** ke server via File Manager atau FTP
3. **Extract** jika file dalam format ZIP/tar.gz
4. **Overwrite** file yang ada (pastikan backup lebih baru)
5. **Set permissions** yang benar:
   ```bash
   chmod 755 assets/images/
   chmod 755 includes/sessions/
   chmod 644 config/database.php
   ```

### Verifikasi Setelah Restore

| No | Item | Cara Verifikasi |
|----|------|-----------------|
| 1 | Login | Bisa login dengan akun admin |
| 2 | Dashboard | Data muncul dengan benar |
| 3 | Projects | Project list sesuai backup |
| 4 | Tasks | Task list sesuai backup |
| 5 | Users | User list sesuai backup |
| 6 | Images | Gambar task bisa ditampilkan |
| 7 | Upload | File upload baru berfungsi |

## Storage Strategy

### Prinsip Backup Storage

**3-2-1 Rule:**
- **3** backup copies
- **2** different storage media
- **1** offsite backup

### Lokasi Backup

| Lokasi | Kelebihan | Kekurangan |
|--------|-----------|------------|
| **Local (External Drive)** | Cepat, gratis | Risiko kerusakan fisik |
| **Cloud (Google Drive)** | Aman, accessible | Bergantung internet |
| **Cloud (Dropbox)** | Mudah share | Limit storage gratis |
| **NAS (Network Storage)** | Centralized | Perlu setup |
| **Remote Server** | Offsite | Perlu server lain |

### Rekomendasi Setup

**Untuk Shared Hosting:**
```
Server Hosting → Download Backup → Google Drive/Dropbox
```

**Untuk VPS:**
```
VPS → Cron Job Backup → Local + Cloud Storage
```

### Folder Struktur Backup

```
Backups/
├── Database/
│   ├── Daily/
│   │   ├── itipm_2026-06-16.sql
│   │   ├── itipm_2026-06-15.sql
│   │   └── ...
│   ├── Weekly/
│   │   ├── itipm_week_2026-W24.sql
│   │   └── ...
│   └── Monthly/
│       ├── itipm_month_2026-06.sql
│       └── ...
├── Files/
│   ├── Weekly/
│   │   ├── files_2026-W24.tar.gz
│   │   └── ...
│   └── Monthly/
│       ├── files_2026-06.tar.gz
│       └── ...
└── Full/
    └── Monthly/
        ├── itipm_full_2026-06.tar.gz
        └── ...
```

## Monitoring Backup

### Cek Status Backup

**Via Cron Log (VPS):**
```bash
# Cek log backup
cat /home/username/logs/backup.log

# Cek apakah cron job berjalan
grep CRON /var/log/syslog | grep backup
```

**Via Script Cek:**
```bash
#!/bin/bash
# /home/username/check_backup.sh

BACKUP_DIR="/home/username/backups"
TODAY=$(date +%Y-%m-%d)

if [ -f "$BACKUP_DIR/db_$TODAY.sql" ]; then
    echo "✓ Backup database hari ini sudah ada"
else
    echo "✗ Backup database hari ini BELUM ADA!"
    # Kirim notifikasi email
    mail -s "Backup Missing" admin@domain.com <<< "Backup database tidak terjadi hari ini"
fi
```

### Notifikasi Email

Setup email notifikasi untuk backup yang gagal:

```bash
# Di script backup
if [ $? -eq 0 ]; then
    echo "Backup berhasil: $DATE" | mail -s "Backup Success" admin@domain.com
else
    echo "Backup GAGAL: $DATE" | mail -s "Backup FAILED" admin@domain.com
fi
```

## Best Practices

### Do's

- ✓ Backup SEBELUM update aplikasi atau database
- ✓ Test restore secara berkala (minimal 1x sebulan)
- ✓ Gunakan nama file yang konsisten dan informatif
- ✓ Simpan backup di minimal 2 lokasi berbeda
- ✓ Enkripsi backup yang berisi data sensitif
- ✓ Dokumentasikan prosedur restore

### Don't's

- ✗ Jangan simpan backup hanya di server yang sama
- ✗ Jangan backup tanpa verifikasi integritas
- ✗ Jangan abaikan log backup
- ✗ Jangan hapus backup lama tanpa cek retensi
- ✗ Jangan simpan credential di script backup (gunakan environment variables)

### Checklist Backup Berkala

**Mingguan:**
- [ ] Cek log backup mingguan
- [ ] Verifikasi file backup bisa di-download
- [ ] Test restore di environment staging

**Bulanan:**
- [ ] Review retensi backup (hapus yang sudah expired)
- [ ] Test full restore
- [ ] Update dokumentasi jika ada perubahan
- [ ] Cek storage usage

## Troubleshooting Backup

| Masalah | Kemungkinan Penyebab | Solusi |
|---------|---------------------|--------|
| Backup file kosong | Database connection gagal | Cek credential, test koneksi DB |
| Backup timeout | Database terlalu besar | Gunakan `--single-transaction` untuk mysqldump |
| File corrupt | Transfer tidak lengkap | Verifikasi checksum, download ulang |
| Tidak bisa restore | Version MySQL berbeda | Pastikan versi MySQL compatible |
| Storage penuh | Tidak ada cleanup | Hapus backup lama, cek retensi |
| Cron job tidak jalan | Permission atau syntax | Cek cron log, test script manual |

## Script Lengkap Backup (VPS)

```bash
#!/bin/bash
# /home/username/scripts/full_backup.sh
# ITI Project Manager - Full Backup Script

set -e

# Konfigurasi
DB_NAME="itipm_db"
DB_USER="itipm_user"
DB_PASS="your_password_here"
PROJECT_DIR="/home/username/public_html"
BACKUP_BASE="/home/username/backups"
DATE=$(date +%Y-%m-%d_%H-%M)
DAY=$(date +%A)

# Buat direktori
mkdir -p "$BACKUP_BASE/database/daily"
mkdir -p "$BACKUP_BASE/files/weekly"
mkdir -p "$BACKUP_BASE/full/monthly"

echo "=== Backup Started: $DATE ==="

# 1. Backup Database (Harian)
echo "Backing up database..."
mysqldump -u"$DB_USER" -p"$DB_PASS" \
    --single-transaction \
    --routines \
    --triggers \
    "$DB_NAME" > "$BACKUP_BASE/database/daily/db_$DATE.sql"

# Kompres
gzip "$BACKUP_BASE/database/daily/db_$DATE.sql"

# 2. Backup Files (Mingguan - hanya hari Minggu)
if [ "$DAY" = "Sunday" ]; then
    echo "Backing up files (weekly)..."
    tar -czf "$BACKUP_BASE/files/weekly/files_$DATE.tar.gz" \
        -C "$PROJECT_DIR" \
        config/ \
        database/ \
        assets/images/ \
        includes/ \
        *.php
fi

# 3. Full Backup (Bulanan - tanggal 1)
if [ $(date +%d) -eq 1 ]; then
    echo "Creating full backup (monthly)..."
    tar -czf "$BACKUP_BASE/full/monthly/full_$DATE.tar.gz" \
        -C "$(dirname $PROJECT_DIR)" \
        "$(basename $PROJECT_DIR)/"
fi

# 4. Cleanup (Hapus backup > 7 hari untuk daily)
find "$BACKUP_BASE/database/daily" -name "*.gz" -mtime +7 -delete

echo "=== Backup Completed: $DATE ==="
```
