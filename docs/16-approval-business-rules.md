# Approval Business Rules
## SPK SDM — Increment 2

---

## BR-01: Urutan Approval Wajib Berurutan
Approval harus melewati SDM → Finance → Pimpinan secara berurutan. Tidak ada langkah yang dapat dilewati atau dilakukan terbalik.

**Implementasi**: `validateApprovalSequence()` membandingkan `request->status` dengan `RequestStatus::pendingForStep(step_order)`.

## BR-02: Role Validation per Step
Hanya user dengan role yang terdaftar di `approval_steps.role_id` yang dapat memutuskan pada step tersebut.

**Implementasi**: `validateApprovalPermission()` menggunakan `$user->roles()->where('roles.id', $step->role_id)->exists()`.

## BR-03: Notes Wajib untuk Reject dan Revision
Penolakan dan permintaan revisi wajib disertai catatan yang menjelaskan alasan.

**Implementasi**: Metode `reject()` dan `requestRevision()` di service melempar `InvalidWorkflowStateException` jika notes kosong.

## BR-04: Approval Records Tidak Pernah Dihapus
Semua rekaman keputusan bersifat permanen untuk keperluan audit dan traceability. Revisi dan resubmit menambah record baru, bukan menghapus yang lama.

## BR-05: Revisi Mengulang dari Tahap yang Meminta Revisi
Jika Finance meminta revisi, setelah requester memperbaiki dan resubmit, pengajuan kembali ke Finance — bukan mundur ke SDM. Approval SDM sebelumnya tetap tercatat dan tidak diulang.

**Catatan**: Jika organisasi menginginkan bahwa revisi pada tahap Finance mengharuskan SDM mereview ulang, ini perlu dikonfigurasi sebagai aturan tambahan. Saat ini tidak diimplementasikan karena belum ada keputusan bisnis yang jelas.

## BR-06: Fully Approved Merupakan Terminal State
Pengajuan dengan status `fully_approved` tidak dapat diproses approval ulang. Untuk membuat lowongan harus melewati modul Vacancy (Increment 3).

## BR-07: Rejected Merupakan Terminal State
Pengajuan yang ditolak tidak dapat diteruskan. Untuk mengajukan kembali, requester harus membuat pengajuan baru.

## BR-08: Concurrent Approval Protection
Sistem menggunakan `lockForUpdate()` pada awal transaksi untuk mencegah dua pengguna mengubah status yang sama secara bersamaan.

## BR-09: Visibility Berbasis Tahap
- **Finance** hanya dapat melihat pengajuan dengan `current_approval_step >= 2`
- **Pimpinan** hanya dapat melihat pengajuan dengan `current_approval_step >= 3`
- **SDM** dapat melihat semua pengajuan
- **Requester** hanya dapat melihat pengajuan miliknya sendiri

## BR-10: Request Number Unik
Nomor pengajuan (`REQ-YYYY-NNNN`) dijamin unik melalui row locking di `RequestNumberGenerator::generate()`. Format: `REQ-{tahun}-{sequence 4 digit}`, reset per tahun.

## Open Issues (Keputusan Bisnis Belum Ditetapkan)

- **OI-001**: Jika revisi pada Finance, apakah SDM perlu mereview ulang? Saat ini tidak, implementasi minimal tanpa reapproval cascade.
- **OI-002**: Apakah satu user bisa memiliki lebih dari satu role approver (misal SDM dan Finance)? Jika iya, dapat menyetujui kedua tahap — perlu aturan tambahan.
- **OI-003**: Berapa batas waktu (SLA) untuk setiap tahap approval? Belum diimplementasikan.
