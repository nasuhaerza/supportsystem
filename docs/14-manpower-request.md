# Manpower Request Module
## SPK SDM — Increment 2

---

## Overview

Modul pengajuan kebutuhan SDM. Requester (divisi) membuat pengajuan, kemudian pengajuan melewati proses approval berjenjang sebelum SDM dapat membuat lowongan.

## Field Pengajuan

| Field | Tipe | Keterangan |
|-------|------|------------|
| request_number | string (auto) | REQ-YYYY-NNNN, unik, dibuat otomatis |
| title | string | Judul pengajuan |
| division_id | FK | Divisi pemohon |
| requested_by | FK | User pemohon |
| position_name | string | Nama posisi |
| job_category | enum | dosen, staff, other |
| employment_type | enum | full_time, part_time, contract, internship, other |
| quantity | int | Jumlah tenaga (1–100) |
| work_location | string? | Lokasi kerja |
| reason | text | Alasan kebutuhan (min 20 karakter) |
| job_description | text? | Deskripsi pekerjaan |
| required_education_level | enum? | sma, d3, s1, s2, s3 |
| required_experience_years | int? | Minimal pengalaman (tahun) |
| required_skills | text? | Keterampilan wajib |
| estimated_salary | decimal? | Estimasi gaji per orang |
| estimated_budget | decimal? | Total estimasi anggaran |
| target_start_date | date? | Target mulai bekerja |
| status | enum | Lihat Status pengajuan |
| current_approval_step | int | 0=draft, 1=SDM, 2=Finance, 3=Pimpinan |
| submitted_at | timestamp? | Waktu pertama submit |
| resubmitted_at | timestamp? | Waktu submit ulang terakhir |
| cancelled_at | timestamp? | Waktu pembatalan |

## Persyaratan (request_requirements)

Ditambahkan secara dinamis. Setiap baris memiliki:
- `requirement_type`: education, experience, competency, certification, other
- `description`: deskripsi persyaratan
- `is_mandatory`: true = persyaratan wajib (knockout), false = nilai plus

Persyaratan wajib dan tambahan ditampilkan terpisah di form dan detail pengajuan.

## Status Pengajuan

| Status | Deskripsi | Dapat Diedit? |
|--------|-----------|---------------|
| draft | Baru dibuat | ✅ |
| submitted | Dikirim ke SDM | ❌ |
| under_sdm_review | Menunggu SDM | ❌ |
| under_finance_review | Menunggu Finance | ❌ |
| under_pimpinan_review | Menunggu Pimpinan | ❌ |
| fully_approved | Disetujui semua tahap | ❌ |
| rejected | Ditolak | ❌ |
| revision_required | Perlu revisi | ✅ |
| cancelled | Dibatalkan | ❌ |

## Service Layer

`ManpowerRequestService`:
- `createRequest(user, data, requirements)` — buat draft baru dengan nomor otomatis
- `updateRequest(request, user, data, requirements)` — update draft/revision
- `submitRequest(request)` — kirim ke SDM (status → under_sdm_review)
- `resubmitRequest(request)` — kirim ulang setelah revisi (status → pending step semula)
- `cancelRequest(request, reason)` — batalkan pengajuan

`RequestNumberGenerator::generate()` — menghasilkan `REQ-YYYY-NNNN` dengan row locking untuk mencegah duplikat.

## Hak Akses

| Role | View All | View Own | Create | Edit | Submit | Cancel |
|------|----------|----------|--------|------|--------|--------|
| admin | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ |
| sdm | ✅ | ✅ | ❌ | ❌ | ❌ | ❌ |
| finance | Setelah tahap SDM | ❌ | ❌ | ❌ | ❌ | ❌ |
| pimpinan | Setelah tahap Finance | ❌ | ❌ | ❌ | ❌ | ❌ |
| requester | ❌ | ✅ | ✅ | ✅ | ✅ | ✅ |

## Livewire Components

| Component | Route | Fungsi |
|-----------|-------|--------|
| `ManpowerRequest\RequestList` | GET /requests | List dengan filter, search, sort, pagination |
| `ManpowerRequest\RequestForm` | GET /requests/create, GET /requests/{id}/edit | Form create/edit |
| `ManpowerRequest\RequestShow` | GET /requests/{id} | Detail + actions (submit, cancel, resubmit) |

## Routes

```
GET  /requests           requests.index   (auth + verified + role:requester,sdm,finance,pimpinan,admin)
GET  /requests/create    requests.create  (auth + verified + role:requester,admin)
GET  /requests/{id}/edit requests.edit    (same)
GET  /requests/{id}      requests.show    (same)
```

## Audit Log

Setiap aksi tercatat via `ManpowerRequestObserver`: create, update, submit (via event), cancel.
