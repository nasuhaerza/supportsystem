# Database Design
## Sistem Informasi Pengajuan Kebutuhan dan SPK SDM

Database: MySQL
Konvensi: Laravel default (BIGINT UNSIGNED untuk PK, timestamps, soft deletes)

---

## Tabel: `users`

**Tujuan:** Menyimpan data akun pengguna sistem.

| Kolom | Tipe | Nullable | Default | Keterangan |
|-------|------|----------|---------|------------|
| id | BIGINT UNSIGNED | No | auto_increment | PK |
| name | VARCHAR(255) | No | — | Nama lengkap |
| email | VARCHAR(255) | No | — | UNIQUE |
| email_verified_at | TIMESTAMP | Yes | NULL | |
| password | VARCHAR(255) | No | — | Bcrypt hash |
| division_id | BIGINT UNSIGNED | Yes | NULL | FK → divisions |
| is_active | TINYINT(1) | No | 1 | Soft disable akun |
| remember_token | VARCHAR(100) | Yes | NULL | |
| created_at | TIMESTAMP | Yes | NULL | |
| updated_at | TIMESTAMP | Yes | NULL | |
| deleted_at | TIMESTAMP | Yes | NULL | Soft delete |

**Index:** UNIQUE(email), INDEX(division_id)

---

## Tabel: `roles`

**Tujuan:** Mendefinisikan role yang tersedia dalam sistem.

| Kolom | Tipe | Nullable | Default | Keterangan |
|-------|------|----------|---------|------------|
| id | BIGINT UNSIGNED | No | auto_increment | PK |
| name | VARCHAR(100) | No | — | UNIQUE: admin, sdm, finance, pimpinan, requester |
| display_name | VARCHAR(150) | No | — | Label tampilan |
| description | TEXT | Yes | NULL | |
| created_at | TIMESTAMP | Yes | NULL | |
| updated_at | TIMESTAMP | Yes | NULL | |

**Index:** UNIQUE(name)

---

## Tabel: `permissions`

**Tujuan:** Mendefinisikan permission granular dalam sistem.

| Kolom | Tipe | Nullable | Default | Keterangan |
|-------|------|----------|---------|------------|
| id | BIGINT UNSIGNED | No | auto_increment | PK |
| name | VARCHAR(150) | No | — | UNIQUE: request.create, vacancy.create, dll |
| display_name | VARCHAR(200) | No | — | |
| module | VARCHAR(100) | No | — | Grup permission |
| created_at | TIMESTAMP | Yes | NULL | |
| updated_at | TIMESTAMP | Yes | NULL | |

**Index:** UNIQUE(name), INDEX(module)

---

## Tabel: `user_roles`

**Tujuan:** Pivot many-to-many user dan role.

| Kolom | Tipe | Nullable | Default | Keterangan |
|-------|------|----------|---------|------------|
| id | BIGINT UNSIGNED | No | auto_increment | PK |
| user_id | BIGINT UNSIGNED | No | — | FK → users |
| role_id | BIGINT UNSIGNED | No | — | FK → roles |
| assigned_by | BIGINT UNSIGNED | Yes | NULL | FK → users (admin yang assign) |
| assigned_at | TIMESTAMP | No | CURRENT_TIMESTAMP | |

**Index:** UNIQUE(user_id, role_id)

---

## Tabel: `role_permissions`

**Tujuan:** Pivot many-to-many role dan permission.

| Kolom | Tipe | Nullable | Default | Keterangan |
|-------|------|----------|---------|------------|
| id | BIGINT UNSIGNED | No | auto_increment | PK |
| role_id | BIGINT UNSIGNED | No | — | FK → roles |
| permission_id | BIGINT UNSIGNED | No | — | FK → permissions |

**Index:** UNIQUE(role_id, permission_id)

---

## Tabel: `divisions`

**Tujuan:** Menyimpan struktur divisi organisasi (mendukung hierarki).

| Kolom | Tipe | Nullable | Default | Keterangan |
|-------|------|----------|---------|------------|
| id | BIGINT UNSIGNED | No | auto_increment | PK |
| name | VARCHAR(200) | No | — | Nama divisi |
| code | VARCHAR(50) | No | — | UNIQUE: kode singkat |
| parent_id | BIGINT UNSIGNED | Yes | NULL | FK → divisions (self-referential) |
| head_user_id | BIGINT UNSIGNED | Yes | NULL | FK → users (kepala divisi) |
| description | TEXT | Yes | NULL | |
| is_active | TINYINT(1) | No | 1 | |
| created_at | TIMESTAMP | Yes | NULL | |
| updated_at | TIMESTAMP | Yes | NULL | |
| deleted_at | TIMESTAMP | Yes | NULL | Soft delete |

**Index:** UNIQUE(code), INDEX(parent_id)

---

## Tabel: `manpower_requests`

**Tujuan:** Menyimpan data pengajuan kebutuhan SDM beserta status approval.

| Kolom | Tipe | Nullable | Default | Keterangan |
|-------|------|----------|---------|------------|
| id | BIGINT UNSIGNED | No | auto_increment | PK |
| request_number | VARCHAR(50) | No | — | UNIQUE: auto-generated (REQ-YYYY-XXXX) |
| division_id | BIGINT UNSIGNED | No | — | FK → divisions |
| requested_by | BIGINT UNSIGNED | No | — | FK → users |
| position_name | VARCHAR(200) | No | — | Nama posisi yang dibutuhkan (free-text) |
| employment_type | ENUM | No | — | full_time, part_time, contract, internship |
| quantity | TINYINT UNSIGNED | No | 1 | Jumlah tenaga kerja dibutuhkan |
| reason | TEXT | No | — | Alasan kebutuhan SDM |
| estimated_budget | DECIMAL(15,2) | Yes | NULL | Estimasi anggaran |
| target_start_date | DATE | Yes | NULL | Target mulai kerja |
| status | ENUM | No | draft | draft, submitted, under_sdm_review, sdm_approved, under_finance_review, finance_approved, under_pimpinan_review, fully_approved, rejected, revision_required |
| current_approval_step | TINYINT UNSIGNED | No | 0 | 0=draft, 1=sdm, 2=finance, 3=pimpinan |
| rejection_reason | TEXT | Yes | NULL | Alasan penolakan terakhir |
| submitted_at | TIMESTAMP | Yes | NULL | Waktu pertama kali submit |
| created_at | TIMESTAMP | Yes | NULL | |
| updated_at | TIMESTAMP | Yes | NULL | |
| deleted_at | TIMESTAMP | Yes | NULL | Soft delete |

**Index:** UNIQUE(request_number), INDEX(division_id), INDEX(requested_by), INDEX(status)

---

## Tabel: `request_requirements`

**Tujuan:** Menyimpan persyaratan wajib dan kualifikasi detail dari sebuah pengajuan.
Persyaratan ini dipisahkan dari kriteria penilaian AHP-TOPSIS.

| Kolom | Tipe | Nullable | Default | Keterangan |
|-------|------|----------|---------|------------|
| id | BIGINT UNSIGNED | No | auto_increment | PK |
| manpower_request_id | BIGINT UNSIGNED | No | — | FK → manpower_requests |
| requirement_type | ENUM | No | — | education, experience, competency, certification, other |
| description | TEXT | No | — | Detail persyaratan |
| is_mandatory | TINYINT(1) | No | 1 | Knockout criteria |
| sort_order | TINYINT UNSIGNED | No | 0 | Urutan tampilan |
| created_at | TIMESTAMP | Yes | NULL | |
| updated_at | TIMESTAMP | Yes | NULL | |

**Index:** INDEX(manpower_request_id)

---

## Tabel: `approval_workflows`

**Tujuan:** Mendefinisikan template alur approval yang dapat digunakan oleh pengajuan.

| Kolom | Tipe | Nullable | Default | Keterangan |
|-------|------|----------|---------|------------|
| id | BIGINT UNSIGNED | No | auto_increment | PK |
| name | VARCHAR(200) | No | — | Nama workflow |
| description | TEXT | Yes | NULL | |
| is_active | TINYINT(1) | No | 1 | |
| created_at | TIMESTAMP | Yes | NULL | |
| updated_at | TIMESTAMP | Yes | NULL | |

---

## Tabel: `approval_steps`

**Tujuan:** Mendefinisikan langkah-langkah dalam sebuah workflow beserta role yang berwenang.

| Kolom | Tipe | Nullable | Default | Keterangan |
|-------|------|----------|---------|------------|
| id | BIGINT UNSIGNED | No | auto_increment | PK |
| approval_workflow_id | BIGINT UNSIGNED | No | — | FK → approval_workflows |
| step_order | TINYINT UNSIGNED | No | — | Urutan langkah (1, 2, 3) |
| role_id | BIGINT UNSIGNED | No | — | FK → roles (siapa yang berwenang) |
| step_name | VARCHAR(150) | No | — | SDM Review, Finance Review, Pimpinan Review |
| created_at | TIMESTAMP | Yes | NULL | |
| updated_at | TIMESTAMP | Yes | NULL | |

**Index:** UNIQUE(approval_workflow_id, step_order), INDEX(role_id)

---

## Tabel: `approval_records`

**Tujuan:** Menyimpan rekaman setiap keputusan approval yang diambil. Immutable setelah dibuat.

| Kolom | Tipe | Nullable | Default | Keterangan |
|-------|------|----------|---------|------------|
| id | BIGINT UNSIGNED | No | auto_increment | PK |
| manpower_request_id | BIGINT UNSIGNED | No | — | FK → manpower_requests |
| approval_step_id | BIGINT UNSIGNED | No | — | FK → approval_steps |
| decided_by | BIGINT UNSIGNED | No | — | FK → users |
| decision | ENUM | No | — | approved, rejected, revision_required |
| notes | TEXT | Yes | NULL | Catatan keputusan |
| decided_at | TIMESTAMP | No | CURRENT_TIMESTAMP | |
| created_at | TIMESTAMP | Yes | NULL | |
| updated_at | TIMESTAMP | Yes | NULL | |

**Index:** INDEX(manpower_request_id), INDEX(decided_by)

---

## Tabel: `job_vacancies`

**Tujuan:** Menyimpan data lowongan yang dibuat dari pengajuan yang telah disetujui.

| Kolom | Tipe | Nullable | Default | Keterangan |
|-------|------|----------|---------|------------|
| id | BIGINT UNSIGNED | No | auto_increment | PK |
| vacancy_number | VARCHAR(50) | No | — | UNIQUE: auto-generated (VAC-YYYY-XXXX) |
| manpower_request_id | BIGINT UNSIGNED | No | — | FK → manpower_requests |
| title | VARCHAR(255) | No | — | Judul lowongan |
| description | TEXT | Yes | NULL | Deskripsi posisi |
| requirements_summary | TEXT | Yes | NULL | Ringkasan persyaratan tampil ke kandidat |
| open_date | DATE | No | — | Tanggal lowongan dibuka |
| close_date | DATE | Yes | NULL | Tanggal lowongan ditutup |
| max_candidates | SMALLINT UNSIGNED | Yes | NULL | Batas jumlah kandidat |
| status | ENUM | No | open | open, selection_in_progress, closed, cancelled |
| created_by | BIGINT UNSIGNED | No | — | FK → users |
| created_at | TIMESTAMP | Yes | NULL | |
| updated_at | TIMESTAMP | Yes | NULL | |
| deleted_at | TIMESTAMP | Yes | NULL | Soft delete |

**Index:** UNIQUE(vacancy_number), INDEX(manpower_request_id), INDEX(status)

---

## Tabel: `candidates`

**Tujuan:** Menyimpan data pribadi dan profil kandidat yang mendaftar pada lowongan tertentu.

| Kolom | Tipe | Nullable | Default | Keterangan |
|-------|------|----------|---------|------------|
| id | BIGINT UNSIGNED | No | auto_increment | PK |
| job_vacancy_id | BIGINT UNSIGNED | No | — | FK → job_vacancies |
| full_name | VARCHAR(255) | No | — | |
| email | VARCHAR(255) | No | — | |
| phone | VARCHAR(30) | Yes | NULL | |
| date_of_birth | DATE | Yes | NULL | |
| gender | ENUM | Yes | NULL | male, female |
| address | TEXT | Yes | NULL | |
| last_education | ENUM | Yes | NULL | sma, d3, s1, s2, s3 |
| education_major | VARCHAR(200) | Yes | NULL | Program studi |
| education_institution | VARCHAR(255) | Yes | NULL | Nama institusi |
| graduation_year | YEAR | Yes | NULL | |
| gpa | DECIMAL(4,2) | Yes | NULL | IPK 0.00 - 4.00 |
| years_of_experience | TINYINT UNSIGNED | Yes | NULL | Tahun pengalaman kerja |
| current_employment_status | ENUM | Yes | NULL | employed, unemployed, freelance |
| status | ENUM | No | active | active, withdrawn, disqualified, accepted, rejected |
| notes | TEXT | Yes | NULL | Catatan SDM |
| registered_at | TIMESTAMP | No | CURRENT_TIMESTAMP | Waktu pendaftaran |
| created_at | TIMESTAMP | Yes | NULL | |
| updated_at | TIMESTAMP | Yes | NULL | |
| deleted_at | TIMESTAMP | Yes | NULL | Soft delete |

**Index:** INDEX(job_vacancy_id), INDEX(email), INDEX(status)

---

## Tabel: `candidate_documents`

**Tujuan:** Menyimpan metadata dokumen kandidat yang diunggah ke private storage.
File fisik disimpan di luar public directory.

| Kolom | Tipe | Nullable | Default | Keterangan |
|-------|------|----------|---------|------------|
| id | BIGINT UNSIGNED | No | auto_increment | PK |
| candidate_id | BIGINT UNSIGNED | No | — | FK → candidates |
| document_type | ENUM | No | — | cv, transcript, diploma, certificate, portfolio, other |
| file_name | VARCHAR(255) | No | — | Nama asli file (untuk tampilan) |
| file_path | VARCHAR(500) | No | — | Path di private storage (hashed) |
| file_size | INT UNSIGNED | No | — | Ukuran dalam bytes |
| mime_type | VARCHAR(100) | No | — | Tipe MIME tervalidasi |
| uploaded_by | BIGINT UNSIGNED | No | — | FK → users |
| uploaded_at | TIMESTAMP | No | CURRENT_TIMESTAMP | |
| created_at | TIMESTAMP | Yes | NULL | |
| updated_at | TIMESTAMP | Yes | NULL | |

**Index:** INDEX(candidate_id), INDEX(uploaded_by)

---

## Tabel: `criteria`

**Tujuan:** Menyimpan master data kriteria seleksi yang dapat digunakan lintas lowongan.
Tidak ada kriteria yang dikunci untuk jenis posisi tertentu.

| Kolom | Tipe | Nullable | Default | Keterangan |
|-------|------|----------|---------|------------|
| id | BIGINT UNSIGNED | No | auto_increment | PK |
| name | VARCHAR(200) | No | — | Nama kriteria |
| code | VARCHAR(50) | No | — | UNIQUE: kode singkat |
| description | TEXT | Yes | NULL | |
| criteria_type | ENUM | No | — | benefit, cost |
| input_type | ENUM | No | — | numeric, scale_1_to_5, scale_1_to_10, boolean, categorical |
| unit | VARCHAR(50) | Yes | NULL | Satuan: tahun, IPK, poin, dll |
| is_global | TINYINT(1) | No | 0 | Dapat dipakai semua lowongan tanpa konfigurasi ulang |
| created_by | BIGINT UNSIGNED | No | — | FK → users |
| created_at | TIMESTAMP | Yes | NULL | |
| updated_at | TIMESTAMP | Yes | NULL | |
| deleted_at | TIMESTAMP | Yes | NULL | Soft delete |

**Index:** UNIQUE(code), INDEX(criteria_type)

---

## Tabel: `subcriteria`

**Tujuan:** Menyimpan sub-kriteria (level detail) dari sebuah kriteria untuk penilaian kategoris.

| Kolom | Tipe | Nullable | Default | Keterangan |
|-------|------|----------|---------|------------|
| id | BIGINT UNSIGNED | No | auto_increment | PK |
| criteria_id | BIGINT UNSIGNED | No | — | FK → criteria |
| name | VARCHAR(200) | No | — | Label subkriteria |
| description | TEXT | Yes | NULL | |
| numeric_value | DECIMAL(10,4) | Yes | NULL | Nilai numerik yang dikonversi dari kategori ini |
| sort_order | TINYINT UNSIGNED | No | 0 | |
| created_at | TIMESTAMP | Yes | NULL | |
| updated_at | TIMESTAMP | Yes | NULL | |

**Index:** INDEX(criteria_id)

---

## Tabel: `job_criteria`

**Tujuan:** Mendefinisikan kriteria mana yang aktif digunakan untuk seleksi suatu lowongan.
Pivot antara job_vacancies dan criteria.

| Kolom | Tipe | Nullable | Default | Keterangan |
|-------|------|----------|---------|------------|
| id | BIGINT UNSIGNED | No | auto_increment | PK |
| job_vacancy_id | BIGINT UNSIGNED | No | — | FK → job_vacancies |
| criteria_id | BIGINT UNSIGNED | No | — | FK → criteria |
| is_active | TINYINT(1) | No | 1 | |
| sort_order | TINYINT UNSIGNED | No | 0 | Urutan dalam matriks AHP |
| created_at | TIMESTAMP | Yes | NULL | |
| updated_at | TIMESTAMP | Yes | NULL | |

**Index:** UNIQUE(job_vacancy_id, criteria_id)

---

## Tabel: `ahp_comparisons`

**Tujuan:** Menyimpan nilai matriks perbandingan berpasangan AHP yang diinput oleh SDM.

| Kolom | Tipe | Nullable | Default | Keterangan |
|-------|------|----------|---------|------------|
| id | BIGINT UNSIGNED | No | auto_increment | PK |
| job_vacancy_id | BIGINT UNSIGNED | No | — | FK → job_vacancies |
| criteria_i_id | BIGINT UNSIGNED | No | — | FK → criteria (baris) |
| criteria_j_id | BIGINT UNSIGNED | No | — | FK → criteria (kolom) |
| value | DECIMAL(10,4) | No | — | Nilai perbandingan 1/9 sampai 9 |
| version | TINYINT UNSIGNED | No | 1 | Versi perhitungan (increment setiap recalculate) |
| created_at | TIMESTAMP | Yes | NULL | |
| updated_at | TIMESTAMP | Yes | NULL | |

**Index:** UNIQUE(job_vacancy_id, criteria_i_id, criteria_j_id, version)

---

## Tabel: `ahp_weights`

**Tujuan:** Menyimpan hasil perhitungan bobot AHP dan nilai konsistensi.
Versi lama disimpan untuk traceability.

| Kolom | Tipe | Nullable | Default | Keterangan |
|-------|------|----------|---------|------------|
| id | BIGINT UNSIGNED | No | auto_increment | PK |
| job_vacancy_id | BIGINT UNSIGNED | No | — | FK → job_vacancies |
| criteria_id | BIGINT UNSIGNED | No | — | FK → criteria |
| weight | DECIMAL(10,8) | No | — | Bobot ternormalisasi (jumlah semua = 1) |
| lambda_max | DECIMAL(12,8) | Yes | NULL | Nilai lambda maksimum |
| consistency_index | DECIMAL(12,8) | Yes | NULL | CI = (lambda_max - n) / (n - 1) |
| consistency_ratio | DECIMAL(12,8) | Yes | NULL | CR = CI / RI, harus <= 0.1 |
| version | TINYINT UNSIGNED | No | 1 | Versi bobot |
| is_active | TINYINT(1) | No | 1 | Versi aktif yang digunakan TOPSIS |
| calculated_by | BIGINT UNSIGNED | No | — | FK → users |
| calculated_at | TIMESTAMP | No | CURRENT_TIMESTAMP | |
| created_at | TIMESTAMP | Yes | NULL | |
| updated_at | TIMESTAMP | Yes | NULL | |

**Index:** INDEX(job_vacancy_id), UNIQUE(job_vacancy_id, criteria_id, version)

---

## Tabel: `candidate_assessments`

**Tujuan:** Menyimpan nilai/skor tiap kandidat pada tiap kriteria untuk input TOPSIS.

| Kolom | Tipe | Nullable | Default | Keterangan |
|-------|------|----------|---------|------------|
| id | BIGINT UNSIGNED | No | auto_increment | PK |
| candidate_id | BIGINT UNSIGNED | No | — | FK → candidates |
| job_vacancy_id | BIGINT UNSIGNED | No | — | FK → job_vacancies |
| criteria_id | BIGINT UNSIGNED | No | — | FK → criteria |
| raw_value | DECIMAL(15,4) | No | — | Nilai mentah sebelum normalisasi |
| normalized_value | DECIMAL(15,8) | Yes | NULL | Diisi setelah proses TOPSIS |
| notes | TEXT | Yes | NULL | Keterangan penilaian |
| assessed_by | BIGINT UNSIGNED | No | — | FK → users |
| created_at | TIMESTAMP | Yes | NULL | |
| updated_at | TIMESTAMP | Yes | NULL | |

**Index:** UNIQUE(candidate_id, job_vacancy_id, criteria_id), INDEX(job_vacancy_id)

---

## Tabel: `topsis_results`

**Tujuan:** Menyimpan hasil perhitungan TOPSIS beserta snapshot detail untuk auditabilitas.
Versi lama dipertahankan.

| Kolom | Tipe | Nullable | Default | Keterangan |
|-------|------|----------|---------|------------|
| id | BIGINT UNSIGNED | No | auto_increment | PK |
| job_vacancy_id | BIGINT UNSIGNED | No | — | FK → job_vacancies |
| candidate_id | BIGINT UNSIGNED | No | — | FK → candidates |
| ahp_weight_version | TINYINT UNSIGNED | No | — | Versi bobot AHP yang digunakan |
| distance_positive | DECIMAL(15,8) | No | — | Jarak ke solusi ideal positif D+ |
| distance_negative | DECIMAL(15,8) | No | — | Jarak ke solusi ideal negatif D- |
| preference_score | DECIMAL(15,8) | No | — | Nilai preferensi Ci = D- / (D+ + D-) |
| rank | SMALLINT UNSIGNED | No | — | Peringkat final (1 = terbaik) |
| calculation_snapshot | JSON | No | — | Snapshot detail: matrix, ideal solutions, distances |
| version | TINYINT UNSIGNED | No | 1 | Versi perhitungan TOPSIS |
| calculated_by | BIGINT UNSIGNED | No | — | FK → users |
| calculated_at | TIMESTAMP | No | CURRENT_TIMESTAMP | |
| created_at | TIMESTAMP | Yes | NULL | |
| updated_at | TIMESTAMP | Yes | NULL | |

**Index:** UNIQUE(job_vacancy_id, candidate_id, version), INDEX(job_vacancy_id, rank)

> **Catatan:** `calculation_snapshot` (JSON) menyimpan snapshot detail pada saat eksekusi:
> normalized matrix, weighted matrix, ideal solution positif/negatif.
> Ini memastikan hasil lama dapat ditelusuri tanpa join ke tabel lain meskipun data master berubah.

---

## Tabel: `notifications`

**Tujuan:** Menyimpan notifikasi dalam sistem (Laravel database notification channel).

| Kolom | Tipe | Nullable | Default | Keterangan |
|-------|------|----------|---------|------------|
| id | CHAR(36) | No | — | PK (UUID) |
| type | VARCHAR(255) | No | — | Nama class notifikasi |
| notifiable_type | VARCHAR(255) | No | — | Polymorphic type |
| notifiable_id | BIGINT UNSIGNED | No | — | Polymorphic id |
| data | JSON | No | — | Payload notifikasi |
| read_at | TIMESTAMP | Yes | NULL | Waktu dibaca |
| created_at | TIMESTAMP | Yes | NULL | |
| updated_at | TIMESTAMP | Yes | NULL | |

**Index:** INDEX(notifiable_type, notifiable_id)

---

## Tabel: `audit_logs`

**Tujuan:** Mencatat seluruh aktivitas penting yang terjadi di sistem.
Bersifat immutable — tidak ada updated_at, tidak dapat diedit melalui UI.

| Kolom | Tipe | Nullable | Default | Keterangan |
|-------|------|----------|---------|------------|
| id | BIGINT UNSIGNED | No | auto_increment | PK |
| user_id | BIGINT UNSIGNED | Yes | NULL | FK → users (NULL jika aksi sistem) |
| action | VARCHAR(100) | No | — | create, update, delete, approve, reject, login, logout |
| module | VARCHAR(100) | No | — | manpower_request, candidate, vacancy, dll |
| auditable_type | VARCHAR(255) | Yes | NULL | Polymorphic model type |
| auditable_id | BIGINT UNSIGNED | Yes | NULL | Polymorphic model id |
| old_values | JSON | Yes | NULL | Nilai sebelum perubahan |
| new_values | JSON | Yes | NULL | Nilai setelah perubahan |
| ip_address | VARCHAR(45) | Yes | NULL | IP address pengguna |
| user_agent | TEXT | Yes | NULL | Browser info |
| created_at | TIMESTAMP | No | CURRENT_TIMESTAMP | Tidak ada updated_at |

**Index:** INDEX(user_id), INDEX(auditable_type, auditable_id), INDEX(module), INDEX(created_at)

---

## Ringkasan Relasi

| Relasi | Tipe | Keterangan |
|--------|------|------------|
| users ↔ roles | Many-to-Many via user_roles | Satu user bisa punya beberapa role |
| roles ↔ permissions | Many-to-Many via role_permissions | Satu role punya banyak permission |
| divisions → users | One-to-Many | Satu divisi punya banyak user |
| divisions → divisions | Self-referential | Hierarki divisi |
| users → manpower_requests | One-to-Many | Satu user buat banyak pengajuan |
| divisions → manpower_requests | One-to-Many | Satu divisi punya banyak pengajuan |
| manpower_requests → request_requirements | One-to-Many | Detail persyaratan per pengajuan |
| manpower_requests → approval_records | One-to-Many | Riwayat keputusan per pengajuan |
| manpower_requests → job_vacancies | One-to-Many | Satu pengajuan bisa jadi beberapa lowongan |
| approval_workflows → approval_steps | One-to-Many | Template langkah workflow |
| approval_steps → approval_records | One-to-Many | Record per langkah |
| job_vacancies → candidates | One-to-Many | Satu lowongan banyak kandidat |
| candidates → candidate_documents | One-to-Many | Dokumen per kandidat |
| job_vacancies ↔ criteria | Many-to-Many via job_criteria | Kriteria per lowongan |
| criteria → subcriteria | One-to-Many | Sub-level kriteria |
| job_vacancies → ahp_comparisons | One-to-Many | Matriks per lowongan |
| job_vacancies → ahp_weights | One-to-Many | Bobot per lowongan (versioned) |
| candidates → candidate_assessments | One-to-Many | Nilai kandidat per kriteria |
| job_vacancies → topsis_results | One-to-Many | Hasil seleksi per lowongan (versioned) |
