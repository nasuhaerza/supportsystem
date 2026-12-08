# Candidate Management
## SPK SDM — Increment 3

---

## Profil Kandidat

Kandidat adalah entitas profil terpisah dari lamaran. Satu kandidat dapat melamar banyak lowongan melalui `candidate_applications`.

### Data yang Dikumpulkan (Data Minimization)
- **Pribadi**: nama, email, telepon, alamat (opsional), tanggal lahir (opsional), gender (opsional)
- **Pendidikan**: jenjang, institusi, prodi, tahun lulus, IPK (opsional)
- **Pengalaman**: lama kerja, ringkasan, keahlian, status pekerjaan
- **Administrasi**: `created_by` (SDM), `registered_at`, `notes`

Tanggal lahir dan gender opsional — hanya diisi jika relevan. Tidak ada field yang tidak berhubungan dengan rekrutmen.

## Lamaran (candidate_applications)

- Satu kandidat per lowongan: unique constraint `(candidate_id, job_vacancy_id)`
- Hanya lowongan `published` yang menerima lamaran baru
- Status awal: `registered`
- `applied_at` otomatis terisi

### Validasi Apply
1. Lowongan harus `published` (draft/closed/cancelled ditolak)
2. Kandidat belum pernah apply ke lowongan ini (termasuk yang di-soft-delete)

## Arsip (Soft Delete)

`CandidateService::archiveCandidate()`:
- Soft delete kandidat
- Soft delete semua lamarannya
- Data tetap tersimpan untuk audit; dapat dipulihkan di level database

## Search & Filter (Index)

- Search: nama, email, telepon
- Filter: status lamaran, pendidikan, lowongan
- Pagination 10 per halaman
- Eager loading `applications.vacancy` untuk menghindari N+1

## Policy

Semua operasi kandidat (view/create/update/archive/status/dokumen) hanya untuk role `admin` dan `sdm`. Requester, Finance, dan Pimpinan tidak memiliki akses ke data kandidat.

## Service

`CandidateService`:
- `createCandidate(creator, data)` — buat profil
- `updateCandidate(candidate, data)` — update profil
- `applyToVacancy(candidate, vacancy, actor)` — daftarkan ke lowongan
- `archiveCandidate(candidate)` — soft delete profil + lamaran

## Testing

`tests/Feature/Recruitment/CandidateTest.php` — 18 test:
- CRUD kandidat ✅
- Apply ke published vacancy ✅
- Duplicate application ditolak ✅
- Apply ke draft vacancy ditolak ✅
- Requester tidak bisa update kandidat ✅
- Archive soft-deletes lamaran ✅
- Status workflow (lihat 22-candidate-status-workflow.md) ✅
