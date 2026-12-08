# User & Role Management Module
## SPK SDM — Increment 1

---

## Overview

Modul manajemen pengguna, role, permission, dan audit log. Hanya dapat diakses oleh role `admin`. Authorization dilakukan berlapis: middleware `role:admin` di route, dan `checkPermission()` di setiap Livewire action.

## Role Bawaan

Dibuat oleh `RoleSeeder`:

| Role | Slug | Keterangan |
|------|------|------------|
| Administrator | `admin` | Semua permission (45) |
| Staff SDM | `sdm` | Modul request, approval, vacancy, candidate, criteria, spk, report |
| Staff Finance | `finance` | Lihat request, approval finance, laporan |
| Pimpinan | `pimpinan` | Lihat request, approval pimpinan, laporan |
| Requester / Divisi | `requester` | Buat/edit/submit request, lihat approval |

## Permission Naming Convention

Permission menggunakan format `modul.aksi` (singular):

- `user.view`, `user.create`, `user.edit`, `user.delete`, `user.assign_role`, `user.activate`
- `role.view`, `role.create`, `role.edit`, `role.delete`, `role.assign_permission`
- `division.view`, `division.create`, `division.edit`, `division.delete`
- `auditlog.view`
- (Permission modul lain didefinisikan untuk increment berikutnya: `request.*`, `vacancy.*`, `candidate.*`, `criteria.*`, `ahp.run`, `topsis.run`, `spk.view`, `report.*`)

`PermissionSeeder` membuat 45 permission dan memetakan role-permission mapping.

## Livewire Components

### UserManagement (`/admin/users`)
- List dengan search (nama/email), filter role, divisi, status aktif, pagination 15
- Create: nama, email, password, role, divisi, status aktif
- Edit: semua field, password opsional
- Toggle active/nonaktif (tidak untuk akun sendiri)
- Soft delete dengan guard: tidak bisa hapus admin terakhir
- Setiap aksi tercatat di audit log

### RoleManagement (`/admin/roles`)
- List role dengan jumlah pengguna
- Create/edit role (slug + display name + deskripsi)
- Hapus role (ditolak jika masih dipakai pengguna)
- Assign permission via modal checkbox per modul
- Role bawaan tidak dapat dihapus jika masih digunakan

### AuditLogViewer (`/admin/audit-logs`)
- List log dengan filter: user, modul, aksi, rentang tanggal
- Pagination 20
- Read-only (immutable, tidak ada updated_at)

## Guard Keamanan

1. **Privilege escalation**: pengguna tidak bisa mengakses route admin (middleware + permission check di setiap action)
2. **Self-deactivation**: admin tidak bisa menonaktifkan akun sendiri
3. **Last admin protection**: tidak bisa hapus admin aktif terakhir
4. **Role assignment**: hanya dilakukan via admin, dicatat `assigned_by` dan `assigned_at` di pivot
5. **Permission check**: setiap Livewire action memanggil `checkPermission()` → `abort_unless(403)`

## Model & Relasi

- `User` — `roles()` (belongsToMany via `user_roles`), `division()` (belongsTo)
- `Role` — `users()`, `permissions()` (belongsToMany via `role_permissions`)
- `Permission` — `roles()`
- Helper di User: `hasRole()`, `hasAnyRole()`, `hasPermission()` (query fresh dengan eager load), `hasAnyPermission()`

## Seeder

- `RoleSeeder` — 5 role bawaan
- `PermissionSeeder` — 45 permission + role-permission mapping
- `AdminUserSeeder` — akun admin awal: `admin@spksdm.test` / `password` (wajib diganti di production)

## File Penting

| File | Fungsi |
|------|--------|
| `app/Livewire/Admin/UserManagement.php` | CRUD pengguna |
| `app/Livewire/Admin/RoleManagement.php` | CRUD role + assign permission |
| `app/Livewire/Admin/AuditLogViewer.php` | Viewer audit log |
| `app/Services/AuditLogService.php` | Pencatatan log |
| `app/Concerns/HasToastNotifications.php` | Toast fallback (flux() vs session) |
| `database/seeders/RoleSeeder.php` | Role bawaan |
| `database/seeders/PermissionSeeder.php` | Permission + mapping |

## Testing

`tests/Feature/Admin/`:
- `UserManagementTest` — 8 test: view page, akses ditolak non-admin, create user, email duplikat, toggle status, self-deactivate ditolak, last-admin delete ditolak, privilege escalation ditolak
- `RoleManagementTest` — 10 test: view, akses ditolak (requester/sdm/finance/pimpinan), create role, slug duplikat, assign permission, delete role yang dipakai, dll
