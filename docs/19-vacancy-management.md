# Vacancy Management
## SPK SDM — Increment 3

---

## Pembuatan Lowongan

Hanya SDM (atau admin) yang dapat membuat lowongan, dan **hanya dari manpower request berstatus `fully_approved`**. Attempt membuat dari request pending/rejected/cancelled melempar `InvalidWorkflowStateException`.

### Field Snapshot vs Live

| Field | Sifat | Sumber Awal |
|-------|-------|-------------|
| vacancy_number | Auto-generated (VAC-YYYY-NNNN) | System |
| manpower_request_id | Relasi live ke pengajuan | Route param |
| title, position_name, quantity | Snapshot (dapat disesuaikan SDM) | Pre-filled dari request |
| job_category, employment_type, work_location | Snapshot | Pre-filled |
| required_* (kualifikasi) | Snapshot | Pre-filled |
| division_id | Live ke divisi | Pre-filled dari request |

Satu manpower request dapat menghasilkan **banyak lowongan** (contoh: pengajuan 5 orang dosen pecah jadi 2 lowongan berbeda keahlian).

## Status Lowongan

| Status | Dapat diubah? | Menerima Kandidat? |
|--------|---------------|---------------------|
| Draft | ✅ (edit fields, publish, cancel) | ❌ |
| Published | ✅ (edit fields, close, cancel) | ✅ |
| Closed | ❌ | ❌ |
| Cancelled | ❌ | ❌ |

### Transisi Valid
- `draft → published` (publish)
- `draft → cancelled` (cancel, alasan wajib)
- `published → closed` (close)
- `published → cancelled` (cancel, alasan wajib)
- Transisi lain ditolak `InvalidWorkflowStateException`

## Audit Trail

- Setiap transisi tercatat di `vacancy_status_histories` (from, to, reason, actor, timestamp)
- `JobVacancyObserver` mencatat create/update/delete ke `audit_logs`
- `VacancyNumberGenerator` menggunakan `lockForUpdate` untuk mencegah duplikat nomor

## Service

`RecruitmentService`:
- `createVacancy(request, creator, data)` — validasi approved, generate nomor, create + history
- `updateVacancy(vacancy, updater, data)` — hanya draft/published
- `publishVacancy(vacancy, actor)` — set published_at + open_date default
- `closeVacancy(vacancy, actor, reason?)` — set closed_at + close_date default
- `cancelVacancy(vacancy, actor, reason)` — alasan wajib

## Detail Lowongan Menampilkan

- Info lengkap posisi, kualifikasi, periode
- Link ke manpower request asal
- Jumlah pelamar (total + per status)
- Daftar pelamar dengan paginasi
- Riwayat status lowongan

## Testing

`tests/Feature/Recruitment/VacancyTest.php` — 11 test:
- Buat dari approved request ✅
- Gagal dari pending/rejected request ✅
- Requester tidak bisa buat ✅
- Publish/close/cancel ✅
- Closed tidak menerima kandidat ✅
- Riwayat transisi tersimpan ✅
- Draft tidak bisa langsung closed ✅
- Cancel butuh alasan ✅
- Satu request banyak lowongan ✅
