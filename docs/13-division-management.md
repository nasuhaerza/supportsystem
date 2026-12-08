# Division Management Module
## SPK SDM — Increment 1

---

## Overview

Modul pengelolaan divisi organisasi. Divisi mendukung **hierarki** (parent-child via `parent_id` self-referential FK) dan menjadi acuan pemilik pengajuan kebutuhan SDM pada Increment 2.

## Fitur

### List Divisi (`/admin/divisions`)
- Search nama/kode
- Menampilkan: nama, kode, divisi induk, jumlah anggota, status
- Pagination 15

### Create / Edit
- Nama divisi (required)
- Kode divisi (required, unique, alpha_dash, otomatis uppercase)
- Deskripsi (opsional)
- Divisi induk (opsional, dropdown — divisi aktif saja, tidak bisa jadi induk dirinya sendiri)
- Status aktif/nonaktif

### Toggle Status
- Divisi nonaktif tidak muncul di dropdown pilihan user baru / parent
- Divisi nonaktif tetap terdaftar di database (tidak dihapus)

### Hapus Divisi
- **Ditolak jika masih memiliki anggota** — harus pindahkan user dulu
- Menggunakan soft delete
- Setiap aksi tercatat di audit log

## Validasi

| Field | Rule |
|-------|------|
| name | required, max 200 |
| code | required, max 50, alpha_dash, unique (soft-delete aware) |
| description | nullable, max 1000 |
| parentId | nullable, exists:divisions,id (self excluded saat edit) |
| isActive | boolean |

## Aturan Bisnis Terkait

- Divisi yang digunakan pengguna tidak boleh dihapus (validasi `users_count > 0`)
- Divisi nonaktif tidak dipilih untuk pengguna baru (dropdown filter `is_active = true`)
- Divisi dengan `parent_id` membentuk hierarki (contoh: Fakultas → Jurusan)

## Model & Relasi

```
Division
├── parent()     → belongsTo Division (self)
├── children()   → hasMany Division
├── head()       → belongsTo User
├── users()      → hasMany User
└── manpowerRequests() → hasMany ManpowerRequest (Increment 2)
```

## Seeder

`DivisionSeeder` membuat 5 divisi contoh:
- HR, FIN, IT, OPS, ACAD (kode), semuanya aktif

## File Penting

| File | Fungsi |
|------|--------|
| `app/Livewire/Admin/DivisionManagement.php` | CRUD divisi + toggle |
| `app/Models/Division.php` | Model + relasi hierarki |
| `database/factories/DivisionFactory.php` | Factory untuk testing |
| `database/seeders/DivisionSeeder.php` | Data awal |

## Testing

`tests/Feature/Admin/DivisionManagementTest.php` — 7 test:
- Admin bisa view halaman
- Buat divisi
- Kode duplikat ditolak
- Update divisi
- Divisi dengan anggota tidak bisa dihapus
- Toggle status aktif
- Non-admin tidak bisa akses
