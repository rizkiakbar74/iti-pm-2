# Security Checklist - ITI Project Manager

## Status Implementasi

### [x] Session Configuration
- [x] `httponly = true` - Cookie tidak bisa diakses via JavaScript
- [x] `samesite = Lax` - Perlindungan CSRF dasar
- [x] `secure = false` (development HTTP)
- [x] Session timeout 2 jam untuk idle session
- [x] Session destroy saat logout

### [x] CSRF Protection
- [x] Token per session, di-generate saat login
- [x] Diverifikasi di setiap POST request
- [x] Token disimpan di session
- [x] Form menggunakan `csrf_field()` helper

### [x] Password Security
- [x] Hashing dengan `password_hash()` menggunakan bcrypt
- [x] Tidak pernah menyimpan plain text password
- [x] Verifikasi dengan `password_verify()`
- [x] Salt di-generate otomatis oleh bcrypt

### [x] SQL Injection Prevention
- [x] PDO prepared statements untuk semua query
- [x] Tidak ada raw query concatenation
- [x] Parameter binding dengan array
- [x] Error handling untuk database errors

### [x] XSS Prevention
- [x] Fungsi `e()` untuk semua HTML output
- [x] `htmlspecialchars()` dengan `ENT_QUOTES`
- [x] Encoding konten dari database
- [x] Tidak ada output tanpa escaping

### [x] Authentication
- [x] `require_login()` dijalankan di setiap halaman
- [x] Session-based authentication
- [x] Login dengan email + password
- [x] Logout menghancurkan session

### [x] Authorization
- [x] Role-based access control (RBAC)
- [x] 4 level: SUPERADMIN, ADMIN, MODERATOR, USER
- [x] Pengecekan role di setiap halaman yang memerlukan
- [x] Fungsi `can_manage_users()` untuk admin pages

### [x] File Upload Security
- [x] Whitelist ekstensi file yang diizinkan
- [x] Validasi MIME type
- [x] Ukuran maksimum 10MB
- [x] Rename file untuk mencegah path traversal

### [x] Security Headers
- [x] `X-Frame-Options: DENY` - Mencegah clickjacking
- [x] `X-Content-Type-Options: nosniff` - Mencegah MIME sniffing
- [x] `Referrer-Policy: strict-origin-when-cross-origin`

---

## Belum Diimplementasi

### [ ] Rate Limiting
- [ ] Login brute force protection
- [ ] API rate limiting
- [ ] **Status:** Login lockout hanya cookie-based

### [ ] Password Reset
- [ ] Lupa password functionality
- [ ] Email reset link
- [ ] **Status:** Belum diimplementasi

### [ ] Two-Factor Authentication
- [ ] TOTP (Google Authenticator)
- [ ] SMS verification
- [ ] **Status:** Belum diimplementasi

### [ ] HTTPS Enforcement
- [ ] SSL/TLS certificate
- [ ] HTTP to HTTPS redirect
- [ ] **Status:** Development menggunakan HTTP

---

## Security Functions Reference

### `e($string)`
```php
function e($string) {
  return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}
```

### `verify_csrf()`
```php
function verify_csrf() {
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'], $token)) {
      die('CSRF token invalid');
    }
  }
}
```

### `csrf_field()`
```php
function csrf_field() {
  return '<input type="hidden" name="csrf_token" value="' . $_SESSION['csrf_token'] . '">';
}
```

### `require_login()`
```php
function require_login() {
  if (session_status() === PHP_SESSION_NONE) {
    session_start();
  }
  
  if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
  }
  
  // Check idle timeout (2 hours)
  if (isset($_SESSION['last_activity'])) {
    $elapsed = time() - $_SESSION['last_activity'];
    if ($elapsed > 7200) {
      session_destroy();
      header('Location: login.php?timeout=1');
      exit;
    }
  }
  $_SESSION['last_activity'] = time();
}
```

### `can_manage_users()`
```php
function can_manage_users() {
  $user = current_user();
  return in_array($user['role'], ['SUPERADMIN', 'ADMIN']);
}
```

---

## Security Testing Checklist

- [ ] Test SQL injection pada semua input field
- [ ] Test XSS pada semua output field
- [ ] Test CSRF bypass (ubah token)
- [ ] Test session hijacking
- [ ] Test privilege escalation
- [ ] Test file upload malicious files
- [ ] Test session timeout
- [ ] Test brute force login
- [ ] Test unauthorized access
- [ ] Test data leakage di error messages
