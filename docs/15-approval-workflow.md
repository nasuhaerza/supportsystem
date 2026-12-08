# Approval Workflow Module
## SPK SDM — Increment 2

---

## Overview

Mesin approval berjenjang: **SDM → Finance → Pimpinan**. Setiap tahap dapat menyetujui, menolak, atau meminta revisi. Semua keputusan disimpan permanen (append-only).

## Urutan Approval

```
Requester submit
    ↓
[Step 1] SDM Review   (status: under_sdm_review)
    ├── Approve  → [Step 2] Finance Review (status: under_finance_review)
    ├── Reject   → status: rejected (terminal)
    └── Revision → status: revision_required (kembali ke requester, step = 1)

[Step 2] Finance Review  (status: under_finance_review)
    ├── Approve  → [Step 3] Pimpinan Review (status: under_pimpinan_review)
    ├── Reject   → status: rejected (terminal)
    └── Revision → status: revision_required (kembali ke requester, step = 2)

[Step 3] Pimpinan Review  (status: under_pimpinan_review)
    ├── Approve  → status: fully_approved (terminal)
    ├── Reject   → status: rejected (terminal)
    └── Revision → status: revision_required (kembali ke requester, step = 3)
```

## Service Layer

`ApprovalWorkflowService`:
- `approve(request, user, notes?)` — catat approval, advance ke step berikutnya
- `reject(request, user, notes)` — catat penolakan, hentikan workflow (notes wajib)
- `requestRevision(request, user, notes)` — catat permintaan revisi, kembalikan ke requester (notes wajib)
- `validateApprovalPermission(request, user, step?)` — pastikan role user sesuai step aktif
- `validateApprovalSequence(request, step)` — pastikan request sedang di status yang sesuai
- `getApprovalHistory(request)` — ambil semua rekaman keputusan

Semua metode menggunakan `DB::transaction` + `lockForUpdate` untuk mencegah concurrent duplicate decisions.

## Approval Records

Setiap keputusan disimpan di `approval_records`:
- `manpower_request_id` — FK ke pengajuan
- `approval_step_id` — FK ke template step (SDM/Finance/Pimpinan)
- `decided_by` — FK ke user yang memutuskan
- `decision` — approved, rejected, revision_required
- `notes` — catatan (wajib untuk reject dan revision)
- `decided_at` — timestamp keputusan

Records bersifat append-only: tidak pernah dihapus meski ada revisi dan resubmit.

## Revision Flow

Ketika approver memilih "Revision Required":
1. Record approval dicatat dengan `decision = revision_required`
2. Status pengajuan → `revision_required`
3. `current_approval_step` **tidak berubah** (tetap di tahap yang meminta revisi)
4. Notifikasi dikirim ke requester
5. Requester memperbaiki data dan klik "Kirim Ulang"
6. `ManpowerRequestService::resubmitRequest()` mengembalikan status ke `pending` di step yang sama

Contoh: Finance meminta revisi pada step 2 → setelah resubmit → kembali ke `under_finance_review` (tidak mundur ke SDM).

## Proteksi

- **Urutan tidak bisa dilewati**: Finance tidak bisa approve saat masih `under_sdm_review`
- **Role validation**: query pakai `roles.id` (qualified) untuk mencegah SQL ambiguity
- **Duplicate prevention**: setelah approve, status maju — user yang sama tidak bisa approve lagi di step yang sudah lewat
- **Terminal state guard**: pengajuan `rejected`/`fully_approved`/`cancelled` tidak dapat diproses ulang
- **Notes enforcement**: reject dan revision_required membutuhkan catatan minimal ada isinya

## Livewire Components

| Component | Route | Fungsi |
|-----------|-------|--------|
| `Approval\ApprovalInbox` | GET /approvals | Daftar pengajuan menunggu keputusan user saat ini |
| `Approval\ApprovalShow` | GET /approvals/{id} | Detail pengajuan + tombol keputusan + modal |

## Notifications (database channel)

| Event | Penerima | Notifikasi |
|-------|----------|------------|
| Submit | SDM (semua user role sdm) | ApprovalRequiredNotification |
| Resubmit | Approver di step aktif | ApprovalRequiredNotification |
| Approve | Requester + approver berikutnya | ApprovalDecisionNotification + ApprovalRequiredNotification |
| Reject | Requester | ApprovalDecisionNotification + RequestRejectedNotification |
| Revision | Requester | RequestRevisionRequiredNotification |
| Fully Approved | Requester | RequestFullyApprovedNotification |
| Cancelled | Approver step aktif (jika ada) | RequestCancelledNotification |

## Routes

```
GET  /approvals        approvals.index  (auth + verified + role:sdm,finance,pimpinan,admin)
GET  /approvals/{id}   approvals.show   (same)
```
