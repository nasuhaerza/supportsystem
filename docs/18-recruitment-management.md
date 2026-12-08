# Recruitment Management Module
## SPK SDM — Increment 3

---

## Overview

Modul recruitment mengelola proses setelah manpower request disetujui penuh: pembuatan lowongan, pengelolaan kandidat, dokumen, dan status proses rekrutmen.

## Business Process

```
Manpower Request (fully_approved)
    ↓
SDM buat lowongan (draft)
    ↓
SDM publikasikan lowongan
    ↓
SDM tambah kandidat → apply ke lowongan
    ↓
Review dokumen → administrative eligible/ineligible
    ↓
Shortlist → Interview → Final Review
    ↓
Accepted / Rejected / Withdrawn (final)
```

## Database Structure

### job_vacancies (diperluas)
- `manpower_request_id` FK — sumber pengajuan (wajib)
- `division_id` FK — divisi
- `position_name`, `job_category`, `employment_type`, `quantity` — snapshot info posisi
- `required_education_level`, `required_experience_years`, `required_skills` — kualifikasi
- `status` enum: draft, published, closed, cancelled
- `published_at`, `closed_at` — timestamp perubahan
- `open_date`, `close_date` — periode

### candidates (diubah: profil terpisah dari lowongan)
- Data pribadi: `full_name`, `email`, `phone`, `address`, `date_of_birth`, `gender`
- Pendidikan: `last_education`, `education_institution`, `education_major`, `graduation_year`, `gpa`
- Pengalaman: `years_of_experience`, `experience_summary`, `skills`
- `created_by` FK — SDM yang membuat
- **Kolom `job_vacancy_id` dihapus** — relasi ke lowongan sekarang via `candidate_applications` (many-to-many)

### candidate_applications (baru)
- Pivot kandidat ↔ lowongan (many-to-many)
- `status` enum — status lamaran (lihat 22-candidate-status-workflow.md)
- `applied_at`, `status_changed_by`, `status_changed_at`
- Unique constraint `(candidate_id, job_vacancy_id)` — tidak bisa melamar dua kali
- Soft delete

### candidate_status_histories (baru)
- Riwayat transisi status lamaran (immutable)
- `from_status`, `to_status`, `reason`, `changed_by`, `changed_at`

### vacancy_status_histories (baru)
- Riwayat transisi status lowongan (immutable)

### candidate_documents (diperluas)
- `application_id` FK nullable — dokumen bisa per-lamaran atau per-profil
- `document_type` enum: cv, cover_letter, transcript, diploma, certificate, portfolio, other

## Relasi

- ManpowerRequest 1—N JobVacancy
- Candidate 1—N CandidateApplication N—1 JobVacancy
- CandidateApplication 1—N CandidateStatusHistory
- Candidate 1—N CandidateDocument (profile-level)
- CandidateApplication 1—N CandidateDocument (application-level)
- JobVacancy 1—N VacancyStatusHistory

## Permission Matrix

| Permission | Admin | SDM | Finance | Pimpinan | Requester |
|-----------|-------|-----|---------|----------|-----------|
| vacancy.view | ✅ | ✅ | ✅ (metadata) | ✅ (metadata) | ✅ (divisi sendiri) |
| vacancy.create/update/publish/close/cancel | ✅ | ✅ | ❌ | ❌ | ❌ |
| candidate.view/create/update/archive | ✅ | ✅ | ❌ | ❌ | ❌ |
| candidate.change-status | ✅ | ✅ | ❌ | ❌ | ❌ |
| candidate.upload/download/delete-document | ✅ | ✅ | ❌ | ❌ | ❌ |

Finance dan Pimpinan hanya dapat melihat metadata lowongan (nomor, judul, status), bukan data kandidat.

## Routes

```
GET /vacancies                      vacancies.index   (sdm,admin)
GET /vacancies/create/{request}     vacancies.create  (sdm,admin)
GET /vacancies/{vacancy}/edit       vacancies.edit    (sdm,admin)
GET /vacancies/{vacancy}            vacancies.show    (sdm,admin)

GET /candidates                     candidates.index  (sdm,admin)
GET /candidates/create              candidates.create (sdm,admin)
GET /candidates/{candidate}/edit    candidates.edit   (sdm,admin)
GET /candidates/{candidate}         candidates.show   (sdm,admin)

GET /documents/{document}/download  documents.download (auth + policy)
```
