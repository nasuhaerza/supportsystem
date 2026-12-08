# Authentication Module
## SPK SDM — Increment 1

---

## Overview

Modul authentication dibangun di atas **Laravel Fortify** (starter kit). Tidak dibangun dari nol karena starter kit sudah menyediakan: register, login, logout, forgot/reset password, email verification, 2FA, dan passkeys.

## Perilaku Kustom

### Registrasi
- Field: nama, email, password, konfirmasi password
- Validasi: email unik, password hash bcrypt
- **Pengguna baru TIDAK mendapat role otomatis** — `CreateNewUser::create()` hanya mengisi `name`, `email`, `password`, `is_active`
- Setelah register, user diarahkan ke verifikasi email, lalu login
- User tanpa role diarahkan ke halaman `no-role` (menunggu administrator menetapkan role)

### Login
- Login dengan email + password (Fortify default)
- Rate limiting: 5 percobaan per menit per email+IP (`FortifyServiceProvider::configureRateLimiting`)
- Password salah menampilkan error session yang jelas

### Redirect Berdasarkan Role
Custom `LoginResponse` (`app/Http/Responses/LoginResponse.php`) menggantikan default Fortify:

| Role | Redirect |
|------|----------|
| admin | `/admin/dashboard` |
| sdm | `/sdm/dashboard` |
| finance | `/finance/dashboard` |
| pimpinan | `/pimpinan/dashboard` |
| requester | `/requester/dashboard` |
| (tanpa role) | `/no-role` |

Route `/dashboard` juga memvalidasi role dan me-redirect sesuai (fallback Fortify home).

### Logout
- `POST /logout` mengakhiri session dan redirect ke halaman login
- Starter kit logout tetap digunakan

### Halaman no-role
`resources/views/pages/no-role.php` — menampilkan pesan agar user menghubungi administrator, dengan tombol logout.

## Keamanan

- Password hashing: bcrypt (12 rounds, 4 rounds di test)
- CSRF: token otomatis pada semua form Blade
- Session regeneration setelah login (Fortify default)
- Route protection: middleware `auth` + `verified` + `role:{role}` (kustom `CheckRole`)
- Rate limiting login aktif

## File Penting

| File | Fungsi |
|------|--------|
| `app/Actions/Fortify/CreateNewUser.php` | Registrasi tanpa role selection |
| `app/Http/Responses/LoginResponse.php` | Redirect berdasarkan role |
| `app/Http/Middleware/CheckRole.php` | Middleware role check |
| `app/Http/Middleware/CheckPermission.php` | Middleware permission check |
| `resources/views/pages/no-role.blade.php` | Landing page user tanpa role |
| `routes/web.php` | Semua route dengan middleware |

## Testing

`tests/Feature/Auth/`:
- `RegistrationTest` — register sukses, email duplikat ditolak, password di-hash, user baru tanpa role
- `LoginTest` — login sukses, password salah, redirect per role, akses tanpa auth, logout
- Starter kit tests (AuthenticationTest, EmailVerificationTest, dll) tetap berjalan
