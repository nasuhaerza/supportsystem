# Business Rules & Security Design
## Sistem Informasi Pengajuan Kebutuhan dan SPK SDM

---

## Business Rules

### BR-01 — Alur Approval Berjenjang
Approval harus mengikuti urutan: **Divisi (Requester) → SDM → Finance → Pimpinan**.
Tidak ada langkah yang dapat dilewati. Setiap langkah divalidasi berdasarkan
`approval_steps.step_order` dan `approval_steps.role_id`.

### BR-02 — Pembuatan Lowongan
Lowongan **hanya dapat dibuat** dari pengajuan dengan status `fully_approved`.
SDM yang mencoba membuat lowongan dari pengajuan belum disetujui akan mendapat
error 403 dari `JobVacancyPolicy`.

### BR-03 — Satu Pengajuan, Banyak Lowongan
Satu pengajuan yang disetujui dapat menghasilkan lebih dari satu lowongan
jika kebutuhan bisnis mengharuskannya (contoh: dua posisi berbeda dari satu pengajuan).

### BR-04 — Ketidakberpihakan Approval
Pengguna tidak boleh menyetujui tahapan yang bukan kewenangannya.
`ApprovalWorkflowService::validateApproverAuthority()` memverifikasi
bahwa role pengguna sesuai dengan role yang didefinisikan di `approval_steps`.

### BR-05 — Rekaman Keputusan
Setiap approval harus mencatat: pengguna yang memutuskan, waktu keputusan,
jenis keputusan (approved/rejected/revision_required), dan catatan opsional.
Data ini disimpan di `approval_records` dan tidak dapat diubah.

### BR-06 — Status Approval
Status yang tersedia:
- `pending` — menunggu keputusan
- `approved` — disetujui, lanjut ke tahap berikutnya
- `rejected` — ditolak, proses berhenti
- `revision_required` — dikembalikan ke Requester untuk diperbaiki

### BR-07 — Pengajuan Ditolak
Pengajuan dengan status `rejected` tidak dapat diteruskan ke tahapan berikutnya.
Requester harus membuat pengajuan baru jika ingin mengajukan kembali.

### BR-08 — Revisi Pengajuan
Pengajuan yang memerlukan revisi (`revision_required`) dikembalikan ke Requester.
Requester memperbaiki dan submit ulang, kemudian proses kembali dari step SDM.

### BR-09 — Editabilitas Pengajuan
Pengajuan hanya dapat diedit jika berstatus `draft` atau `revision_required`.
Pengajuan yang sedang dalam proses approval tidak dapat diubah oleh Requester.

### BR-10 — Kriteria Seleksi Universal
Sistem tidak mengunci kriteria untuk jenis posisi tertentu.
Setiap lowongan dapat memiliki konfigurasi kriteria yang berbeda melalui `job_criteria`.
Ini memungkinkan seleksi dosen, staff IT, staff keuangan, dan posisi lainnya
menggunakan kriteria yang sesuai masing-masing.

### BR-11 — Pemisahan Persyaratan dan Kriteria
Persyaratan wajib (knockout) disimpan di `request_requirements`.
Kriteria penilaian berbobot disimpan di `criteria` dan `job_criteria`.
Keduanya tidak boleh dicampur — kandidat yang tidak memenuhi persyaratan wajib
harus didiskualifikasi sebelum masuk proses AHP-TOPSIS.

### BR-12 — Validasi Consistency Ratio AHP
Bobot AHP hanya dapat digunakan jika Consistency Ratio (CR) ≤ 0,1.
Jika CR > 0,1, sistem menolak bobot dan meminta SDM mengisi ulang matriks.
Ini memastikan keputusan pembobotan bersifat konsisten.

### BR-13 — Versioning Bobot AHP
Setiap recalculate AHP menghasilkan versi baru di `ahp_weights`.
Hanya satu versi yang berstatus `is_active = 1` pada satu waktu.
Versi lama dipertahankan untuk keperluan audit.

### BR-14 — Versioning Hasil TOPSIS
Setiap run TOPSIS menghasilkan versi baru di `topsis_results`.
`ahp_weight_version` merekam versi bobot yang digunakan.
`calculation_snapshot` (JSON) menyimpan detail lengkap perhitungan pada saat itu,
memastikan hasil lama dapat ditelusuri meskipun data master berubah.

### BR-15 — Keputusan Penerimaan Manual
Sistem hanya memberikan **rekomendasi** berupa peringkat kandidat.
Keputusan penerimaan akhir tetap dilakukan secara manual oleh pihak berwenang.
Sistem tidak secara otomatis mengubah status kandidat berdasarkan peringkat TOPSIS.

### BR-16 — Definisi Benefit dan Cost
Tipe kriteria (benefit/cost) harus didefinisikan secara eksplisit oleh SDM,
tidak diasumsikan secara otomatis berdasarkan nama atau tipe data.
Contoh: "usia" bisa benefit (semakin muda lebih baik) atau cost tergantung kebutuhan posisi.

### BR-17 — Audit Log
Setiap perubahan penting dicatat dalam `audit_logs` melalui Model Observers.
Audit log bersifat append-only — tidak ada mekanisme penghapusan melalui UI.
Hanya administrator yang dapat mengakses halaman audit log.

### BR-18 — Role Assignment
Pengguna tidak dapat memilih role saat registrasi.
Hanya administrator yang dapat menetapkan role dan divisi kepada pengguna.

---

## Security Design

### Authentication
- Laravel Fortify menangani registrasi, login, logout, verifikasi email
- Password di-hash menggunakan `bcrypt`
- Rate limiting: 5 percobaan login per menit per IP
- Session disimpan di database untuk kontrol lebih baik
- Remember token di-rotate setelah login

### Authorization (Dua Lapisan)

**Lapisan 1 — Middleware (Level Halaman):**
```
CheckRole::class → memblokir akses seluruh route group berdasarkan role
CheckPermission::class → memblokir akses berdasarkan permission granular
```

**Lapisan 2 — Policy (Level Record):**
```
ManpowerRequestPolicy::update()  → hanya requester pemilik & status editable
ApprovalRecordPolicy::create()   → hanya approver giliran yang tepat
JobVacancyPolicy::create()       → hanya jika request fully_approved
CandidatePolicy::view()          → hanya SDM dan Admin
TopsisResultPolicy::view()       → hanya SDM dan Admin
```

Frontend hanya menyembunyikan menu. Backend selalu memvalidasi ulang.

### CSRF Protection
Laravel secara otomatis menyertakan token CSRF pada semua form Blade.
Livewire menangani CSRF secara internal untuk setiap request reaktif.

### SQL Injection Protection
Seluruh query menggunakan Eloquent ORM atau Query Builder dengan parameterized bindings.
Raw query hanya diizinkan menggunakan `DB::select()` dengan bindings eksplisit.
Tidak ada interpolasi string langsung ke dalam query.

### XSS Protection
Blade menggunakan `{{ }}` (escaped output) secara default.
Penggunaan `{!! !!}` hanya diizinkan untuk konten yang sudah divalidasi dan di-sanitize.
Livewire secara default meng-escape semua output ke template.

### File Upload Validation
`DocumentService` memvalidasi setiap file yang diunggah:
- Ekstensi yang diizinkan: `pdf`, `doc`, `docx`, `jpg`, `png`
- MIME type aktual divalidasi (bukan hanya ekstensi)
- Ukuran maksimal: 5MB per file
- File disimpan ke `storage/app/private/candidates/{vacancy_id}/` dengan nama file yang di-hash

### Private Document Storage
Dokumen kandidat disimpan di luar `public/` directory.
Akses melalui `DocumentController` yang:
1. Memverifikasi authentication
2. Memverifikasi permission `candidate.documents.view`
3. Memverifikasi kandidat terkait dengan lowongan yang boleh diakses user tersebut
4. Mencatat akses di audit log
5. Mengembalikan file sebagai response stream

### Audit Trail
- `AuditLogService` dipanggil melalui Model Observers
- Create, update, delete pada semua model utama dicatat
- Nilai lama dan baru disimpan dalam JSON
- Tidak ada `updated_at` di `audit_logs` — record tidak dapat dimodifikasi
- IP address dan User-Agent dicatat untuk setiap entri

### Database Backup
- Laravel Scheduler menjalankan backup otomatis setiap malam
- Disarankan menggunakan `spatie/laravel-backup`
- Backup disimpan ke penyimpanan lokal dan/atau remote (S3-compatible)

### Data Retention
- Data kandidat menggunakan soft delete
- Hard delete hanya dilakukan melalui scheduled command setelah periode retensi
- Default periode retensi: 2 tahun (dapat dikonfigurasi admin)
- Data yang dihapus tetap ada di backup untuk keperluan pemulihan

### Perlindungan Data Pribadi Kandidat
- Data pribadi kandidat hanya dapat diakses oleh role SDM dan Administrator
- Dokumen disimpan dengan nama file ter-hash, bukan nama asli yang dapat ditebak
- Akses file melalui URL yang terautentikasi, bukan URL publik langsung
- Setiap akses ke dokumen kandidat dicatat di audit log
- Tidak ada endpoint publik yang mengembalikan data pribadi kandidat

### Input Validation
- Semua input melalui Laravel Form Requests dengan aturan validasi eksplisit
- Livewire menggunakan `#[Rule]` attribute atau `rules()` method
- Validasi dilakukan di server side — client side validation hanya untuk UX
- Nilai numerik AHP (1/9 sampai 9) divalidasi range di service layer
- File MIME type divalidasi menggunakan `finfo_file()`, bukan hanya ekstensi
