# Coding Standard - ITI Project Manager

## Bahasa Pemrograman

- **Backend:** PHP 8.x native (tanpa framework)
- **Frontend:** TailwindCSS CDN + Vanilla JavaScript
- **Tidak menggunakan:** jQuery, React, Vue, atau library frontend lainnya

## Naming Convention

### PHP Functions & Variables
- Format: `snake_case`
- Contoh: `current_user()`, `can_manage_users()`, `log_activity()`, `$user_id`

### CSS Classes
- Format: `kebab-case`
- Contoh: `card-header`, `btn-primary`, `status-active`

### File Names
- Format: lowercase dengan hyphen
- Contoh: `task-detail.php`, `mobile-dashboard.css`, `admin-report.php`

### CSS Files
- Format: lowercase dengan hyphen
- Contoh: `deadline.css`, `notification.css`, `tasks.css`, `projects.css`

## Indentation

- **PHP:** 4 spasi
- **CSS:** 2 spasi
- **JavaScript:** 2 spasi
- **HTML:** 2 spasi

## File Organization

### CSS External Files
Setiap halaman memiliki file CSS terpisah:
```
assets/deadline.css    # Halaman deadline
assets/notification.css # Halaman notifikasi
assets/tasks.css       # Halaman tasks
assets/projects.css    # Halaman projects
assets/activity.css    # Halaman activity log
```

### Inline CSS
Hanya diperbolehkan di `header.php` untuk komponen mobile yang perlu style cepat:
```css
/* Contoh di header.php */
<style>
  .mobile-nav { /* ... */ }
  .mobile-drawer { /* ... */ }
</style>
```

## HTML Template

### Escaped Output
Selalu gunakan fungsi `e()` untuk output HTML:
```php
<!-- Benar -->
<h1><?php echo e($project['title']); ?></h1>
<a href="<?php echo e($url); ?>">Link</a>

<!-- Salah -->
<h1><?php echo $project['title']; ?></h1>
<a href="<?php echo $url; ?>">Link</a>
```

### Template Pattern
```php
<?php require_once 'includes/header.php'; ?>

<div class="container mx-auto px-4 py-8">
  <h1 class="text-2xl font-bold mb-6"><?php echo e($page_title); ?></h1>
  
  <!-- Konten halaman -->
</div>

<?php require_once 'includes/footer.php'; ?>
```

## Comments

- Minimal komentar, hanya untuk logika kompleks
- Tidak ada komentar untuk kode yang sudah jelas
- Contoh komentar yang diperbolehkan:
```php
// Handle kasus khusus: deadline weekend dipindah ke Jumat
if (is_weekend($deadline)) {
  $deadline = adjust_to_weekday($deadline);
}
```

## Security Standards

### Output Escaping
```php
// Selalu gunakan e() untuk HTML output
echo e($variable);
echo e($_GET['param']);
```

### CSRF Protection
```php
// Selalu verifikasi CSRF token di setiap POST
verify_csrf();

// Di form HTML
echo csrf_field();
```

### Password Hashing
```php
// Selalu gunakan password_hash() dengan bcrypt
$password = password_hash($raw_password, PASSWORD_BCRYPT);

// Verifikasi dengan password_verify()
if (password_verify($input, $hashed)) {
  // Login berhasil
}
```

### SQL Injection Prevention
```php
// Selalu gunakan prepared statements
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();
```

## Code Style Summary

| Aspek | Standar |
|-------|---------|
| Bahasa Backend | PHP 8.x native |
| Bahasa Frontend | TailwindCSS + Vanilla JS |
| Naming Functions | `snake_case` |
| Naming Variables | `snake_case` |
| Naming CSS | `kebab-case` |
| Naming Files | lowercase-hyphen.php |
| Indentation PHP | 4 spasi |
| Indentation CSS/JS | 2 spasi |
| Output | Selalu escape dengan `e()` |
| CSRF | Verifikasi di setiap POST |
| Password | `password_hash()` bcrypt |
| SQL | PDO prepared statements |
| Comments | Minimal, hanya untuk logika kompleks |
