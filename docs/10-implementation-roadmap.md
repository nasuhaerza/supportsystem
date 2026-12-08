# Implementation Roadmap
## Sistem Informasi Pengajuan Kebutuhan dan SPK SDM

Metode: Iterative Incremental Development
Total: 5 Increment

---

## Increment 1 — Authentication, User, Role, Division, Dashboard

**Estimasi:** 2 minggu

### Yang Dibangun

**Database:**
- Migrasi: `users`, `roles`, `permissions`, `user_roles`, `role_permissions`, `divisions`
- Seeders: `RoleSeeder` (5 role default), `PermissionSeeder` (semua permission), `AdminUserSeeder`, `DivisionSeeder`

**Authentication:**
- Fortify: register, login, logout, email verification
- `CreateNewUser.php` tanpa role selection
- Password validation rules

**Authorization:**
- Middleware `CheckRole`
- Middleware `CheckPermission`
- Registrasi model binding di `AuthServiceProvider`

**Models:**
- `User`, `Role`, `Permission`, `Division`
- Pivot models: `UserRole`, `RolePermission`

**Livewire Components:**
- `Admin\UserManagement` — CRUD users + assign role & divisi
- `Admin\RoleManagement` — CRUD roles & permissions
- `Admin\DivisionManagement` — CRUD divisions dengan hierarki
- `Dashboard\AdminDashboard` — skeleton
- `Dashboard\RequesterDashboard` — skeleton
- `Dashboard\SdmDashboard` — skeleton
- `Dashboard\FinanceDashboard` — skeleton
- `Dashboard\PimpinanDashboard` — skeleton

**Services:**
- `AuditLogService` — log login, logout, user management

**Tests:**
- `RegistrationTest` — register tanpa role selection
- `LoginTest` — login, redirect berdasarkan role
- `RoleAssignmentTest` — hanya admin yang bisa assign role

### Hasil yang Harus Tersedia
Admin dapat login, membuat user baru, menetapkan role dan divisi.
Setiap user diarahkan ke dashboard yang sesuai dengan role-nya.
User tanpa role mendapat pesan untuk menghubungi admin.

### Dependensi
Tidak ada. Ini adalah fondasi seluruh increment berikutnya.

---

## Increment 2 — Manpower Request dan Approval Workflow

**Estimasi:** 3 minggu

### Yang Dibangun

**Database:**
- Migrasi: `manpower_requests`, `request_requirements`, `approval_workflows`, `approval_steps`, `approval_records`, `notifications`
- Seeders: `ApprovalWorkflowSeeder` (template default: SDM→Finance→Pimpinan)

**Enums:**
- `RequestStatus` — draft, submitted, under_sdm_review, sdm_approved, under_finance_review, finance_approved, under_pimpinan_review, fully_approved, rejected, revision_required
- `ApprovalDecision` — approved, rejected, revision_required
- `EmploymentType` — full_time, part_time, contract, internship

**Models:**
- `ManpowerRequest`, `RequestRequirement`
- `ApprovalWorkflow`, `ApprovalStep`, `ApprovalRecord`

**Services:**
- `ManpowerRequestService` — create, update, submit, validasi state
- `ApprovalWorkflowService` — initializeWorkflow, recordDecision, validateApproverAuthority, advanceToNextStep
- `NotificationService` — dispatch ke role yang relevan
- `RequestNumberGenerator` — generate REQ-YYYY-XXXX

**Events & Listeners:**
- `ManpowerRequestSubmitted` → `SendRequestSubmittedNotification`
- `ApprovalDecisionRecorded` → `SendApprovalDecisionNotification`, `LogApprovalDecision`
- `ManpowerRequestFullyApproved` → `SendRequestApprovedNotification`
- `ManpowerRequestRejected` → `SendRequestRejectedNotification`

**Livewire Components:**
- `ManpowerRequest\RequestForm` — create/edit dengan persyaratan dinamis
- `ManpowerRequest\RequestList` — daftar berdasarkan role
- `ManpowerRequest\RequestDetail` — detail + timeline approval
- `Approval\ApprovalQueue` — antrian approval per role
- `Approval\ApprovalDetail` — form keputusan approval

**Policies:**
- `ManpowerRequestPolicy` — create, update, view, submit
- `ApprovalRecordPolicy` — create (hanya giliran yang tepat)

**Blade Components:**
- `approval-timeline.blade.php` — timeline visual riwayat approval
- `status-badge.blade.php` — badge warna per status

**Tests:**
- `CreateRequestTest` — validasi form, simpan draft, submit
- `ApprovalWorkflowTest` — alur lengkap SDM→Finance→Pimpinan
- `UnauthorizedApprovalTest` — Finance tidak bisa approve di step SDM
- `RevisionWorkflowTest` — siklus revisi dan resubmit

### Hasil yang Harus Tersedia
Requester dapat membuat dan submit pengajuan.
SDM, Finance, Pimpinan dapat melakukan approval berurutan.
Penolakan menghentikan proses. Revisi mengembalikan ke Requester.
Notifikasi dikirim ke pihak yang relevan di setiap langkah.

### Dependensi
Increment 1 harus selesai (users, roles, middleware tersedia).

---

## Increment 3 — Recruitment dan Candidate Management

**Estimasi:** 2 minggu

### Yang Dibangun

**Database:**
- Migrasi: `job_vacancies`, `candidates`, `candidate_documents`

**Enums:**
- `VacancyStatus` — open, selection_in_progress, closed, cancelled
- `CandidateStatus` — active, withdrawn, disqualified, accepted, rejected
- `DocumentType` — cv, transcript, diploma, certificate, portfolio, other

**Models:**
- `JobVacancy`, `Candidate`, `CandidateDocument`

**Services:**
- `DocumentService` — validasi MIME, ukuran, simpan ke private storage, generate hash filename
- `VacancyNumberGenerator` — generate VAC-YYYY-XXXX

**Controllers:**
- `DocumentController` — stream file dari private storage dengan auth check
- `ExportController` — PDF dan Excel export (placeholder, diisi di Increment 5)

**Livewire Components:**
- `Vacancy\VacancyList` — daftar lowongan
- `Vacancy\VacancyForm` — create/edit lowongan (hanya dari approved request)
- `Vacancy\VacancyDetail` — detail lowongan + statistik kandidat
- `Candidate\CandidateList` — daftar kandidat per lowongan
- `Candidate\CandidateForm` — create/edit data kandidat
- `Candidate\CandidateDetail` — profil lengkap kandidat
- `Candidate\DocumentUploader` — upload dokumen dengan preview

**Policies:**
- `JobVacancyPolicy` — create (hanya dari fully_approved request), update, delete
- `CandidatePolicy` — semua aksi (hanya SDM dan Admin)
- `CandidateDocumentPolicy` — view, download, delete

**Configuration:**
- `config/filesystems.php` — konfigurasi private disk
- `storage/app/private/` directory (via `.gitignore`)

**Tests:**
- `CreateVacancyTest` — gagal dari non-approved request, berhasil dari approved
- `CandidateManagementTest` — CRUD kandidat
- `DocumentUploadTest` — validasi MIME, ukuran, penyimpanan private
- `DocumentAccessTest` — unauthorized tidak bisa download dokumen

### Hasil yang Harus Tersedia
SDM dapat membuat lowongan dari pengajuan yang disetujui.
SDM dapat menambahkan kandidat dan mengunggah dokumen.
Dokumen tidak dapat diakses langsung via URL publik.
Finance dan Pimpinan tidak memiliki akses ke halaman kandidat.

### Dependensi
Increment 2 harus selesai (`manpower_requests` dengan status `fully_approved` tersedia).

---

## Increment 4 — Dynamic Criteria, AHP, dan TOPSIS

**Estimasi:** 3 minggu

### Yang Dibangun

**Database:**
- Migrasi: `criteria`, `subcriteria`, `job_criteria`, `ahp_comparisons`, `ahp_weights`, `candidate_assessments`, `topsis_results`

**Enums:**
- `CriteriaType` — benefit, cost
- `CriteriaInputType` — numeric, scale_1_to_5, scale_1_to_10, boolean, categorical

**Models:**
- `Criteria`, `Subcriteria`, `JobCriteria`
- `AhpComparison`, `AhpWeight`
- `CandidateAssessment`, `TopsisResult`

**Services:**
- `AHPCalculationService`:
  - `calculate(vacancyId, matrix)` — entry point
  - `normalizeMatrix(matrix)` — normalisasi kolom
  - `computePriorityVector(normalized)` — rata-rata baris
  - `computeLambdaMax(matrix, vector)` — eigenvalue maksimum
  - `computeCI(lambdaMax, n)` — Consistency Index
  - `computeCR(CI, n)` — Consistency Ratio dengan Random Index table
  - `validateConsistency(CR)` — throw jika > 0.1
  - `saveWeights(vacancyId, weights, CR)` — simpan dengan versioning

- `TOPSISCalculationService`:
  - `calculate(vacancyId, weightVersion)` — entry point
  - `buildDecisionMatrix()` — dari candidate_assessments
  - `normalizeMatrix(matrix)` — normalisasi vektor
  - `applyWeights(normalized, weights)` — weighted normalized matrix
  - `computeIdealSolutions(weighted)` — A+ dan A- berdasarkan criteria_type
  - `computeDistances(weighted, ideals)` — Euclidean distance D+ dan D-
  - `computePreferenceScores(distances)` — Ci = D- / (D+ + D-)
  - `rankCandidates(scores)` — sort DESC
  - `saveResults(vacancyId, ranked)` — simpan dengan snapshot

**Exceptions:**
- `InconsistentAHPMatrixException` — CR > 0.1
- `InsufficientCriteriaException` — kriteria < 2
- `InsufficientCandidatesException` — kandidat < 1 yang dinilai

**Livewire Components:**
- `Selection\CriteriaManager` — CRUD kriteria per lowongan, aktifasi
- `Selection\AhpMatrixInput` — input matriks n×n dengan auto-fill resiprokal
- `Selection\AhpWeightResult` — tampil bobot, CR, versi riwayat
- `Selection\CandidateAssessment` — input nilai kandidat per kriteria (grid)
- `Selection\TopsisRunner` — trigger kalkulasi, monitor progress
- `Selection\SelectionResult` — tabel peringkat, detail perhitungan, chart

**Policies:**
- `CriteriaPolicy` — CRUD (hanya SDM)
- `TopsisResultPolicy` — view, run (hanya SDM)

**Chart.js Integration:**
- `selection-chart.js` — bar chart preference scores, radar chart perbandingan

**Tests:**
- `AHPCalculationServiceTest` — matriks 2×2 sampai 7×7, CR valid/invalid
- `TOPSISCalculationServiceTest` — benefit/cost mixed, single/multiple kandidat
- `CriteriaConfigTest` — konfigurasi kriteria berbeda per lowongan
- `SelectionVersioningTest` — versi lama tetap dapat diakses

### Hasil yang Harus Tersedia
SDM dapat mendefinisikan kriteria per lowongan (tidak ada kriteria terkunci).
SDM dapat menghitung bobot AHP dengan validasi CR.
SDM dapat menilai kandidat dan menjalankan TOPSIS.
Peringkat ditampilkan dengan detail perhitungan.
Versioning bobot dan hasil tersimpan untuk traceability.

### Dependensi
Increment 3 harus selesai (vacancies dan candidates tersedia).

---

## Increment 5 — Reporting, Notification, Audit Trail, Testing, Deployment

**Estimasi:** 2 minggu

### Yang Dibangun

**Reporting:**
- `ReportService` — koordinasi generate laporan
- PDF views: `reports/selection-result.blade.php`, `reports/manpower-summary.blade.php`
- Excel exports: `SelectionResultExport`, `CandidateListExport`, `RequestSummaryExport`
- Halaman laporan di `resources/views/pages/reports/`

**Notifications (Penyempurnaan):**
- Mail channel untuk semua notifikasi (selain database channel)
- Notification preferences per user (database vs email)
- Halaman notifikasi dengan mark-as-read

**Audit Log (Penyempurnaan):**
- Halaman audit log lengkap dengan filter: user, module, action, date range
- Export audit log ke Excel
- Observer untuk semua model yang belum tercakup

**Dashboard (Penyempurnaan dari skeleton):**
- `AdminDashboard` — statistik user, pengajuan, lowongan, audit log terbaru
- `SdmDashboard` — pengajuan pending review, lowongan aktif, kandidat terbaru
- `FinanceDashboard` — pengajuan pending budget review
- `PimpinanDashboard` — ringkasan pengajuan menunggu keputusan
- `RequesterDashboard` — status pengajuan, riwayat

**Performance:**
- Review N+1 query di semua Livewire components
- Eager loading pada semua relasi yang diperlukan
- Tambah index database jika diperlukan berdasarkan query actual

**Testing (Complete Suite):**
- Review dan lengkapi semua Feature tests dari Increment 1-4
- Unit tests untuk semua Service classes
- Coverage check — target ≥ 80% pada Service dan Model layer
- Browser testing untuk Livewire components (opsional)

**CI/CD:**
- `.github/workflows/tests.yml` — jalankan Pest pada setiap push/PR
- Tambah langkah: PHPStan static analysis, Laravel Pint code style

**Deployment:**
- Environment configuration untuk production
- `php artisan optimize`, `php artisan config:cache`, `php artisan route:cache`
- Database migration dan seeding checklist
- Storage link dan permission setup
- Queue worker configuration

### Hasil yang Harus Tersedia
Sistem lengkap dan siap deploy.
Semua laporan dapat diekspor ke PDF dan Excel.
Audit trail lengkap dan dapat difilter.
Test suite hijau dengan coverage ≥ 80% pada layer bisnis.
CI/CD pipeline berjalan pada setiap push.

### Dependensi
Increment 1–4 harus selesai.

---

## Ringkasan Dependensi

```
Increment 1 (Auth, User, Role, Division)
    ↓
Increment 2 (Manpower Request, Approval Workflow)
    ↓
Increment 3 (Recruitment, Candidate Management)
    ↓
Increment 4 (Criteria, AHP, TOPSIS)
    ↓
Increment 5 (Reporting, Notification, Testing, Deployment)
```

Setiap increment menghasilkan fitur yang dapat didemonstrasikan dan diuji
secara independen sebelum melanjutkan ke increment berikutnya.

---

## Checkpoint Validasi per Increment

| Increment | Kriteria Selesai |
|-----------|-----------------|
| 1 | Admin login ✓, Buat user ✓, Assign role ✓, Dashboard per role ✓ |
| 2 | Submit pengajuan ✓, Approval berurutan ✓, Notifikasi ✓, Tolak/Revisi ✓ |
| 3 | Buat lowongan dari approved request ✓, Tambah kandidat ✓, Upload dokumen ✓, Private storage ✓ |
| 4 | Konfigurasi kriteria ✓, AHP CR valid ✓, TOPSIS ranking ✓, Versioning ✓ |
| 5 | Export PDF/Excel ✓, Audit log lengkap ✓, Test coverage ≥80% ✓, Deploy checklist ✓ |
