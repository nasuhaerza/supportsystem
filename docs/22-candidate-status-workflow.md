# Candidate Status Workflow
## SPK SDM — Increment 3

---

## Status Lamaran

| Status | Arti |
|--------|------|
| Registered | Baru terdaftar ke lowongan |
| Document Review | Dokumen sedang diperiksa |
| Incomplete Documents | Dokumen kurang — dikembalikan untuk dilengkapi |
| Administrative Eligible | Lolos administrasi (bukan hasil akhir!) |
| Administrative Ineligible | Gugur administrasi (dengan alasan) |
| Shortlisted | Masuk daftar pendek |
| Interview | Tahap wawancara |
| Final Review | Peninjauan akhir |
| Accepted | Diterima (final) |
| Rejected | Ditolak (final) |
| Withdrawn | Mengundurkan diri (final) |

## Diagram Transisi

```mermaid
stateDiagram-v2
    [*] --> Registered : Apply
    Registered --> DocumentReview
    Registered --> Withdrawn
    DocumentReview --> IncompleteDocuments
    DocumentReview --> AdministrativeEligible
    DocumentReview --> AdministrativeIneligible
    DocumentReview --> Withdrawn
    IncompleteDocuments --> DocumentReview : Dokumen dilengkapi
    IncompleteDocuments --> AdministrativeIneligible
    IncompleteDocuments --> Withdrawn
    AdministrativeEligible --> Shortlisted
    AdministrativeEligible --> Rejected
    AdministrativeEligible --> Withdrawn
    AdministrativeIneligible --> Rejected
    AdministrativeIneligible --> Withdrawn
    Shortlisted --> Interview
    Shortlisted --> Rejected
    Shortlisted --> Withdrawn
    Interview --> FinalReview
    Interview --> Rejected
    Interview --> Withdrawn
    FinalReview --> Accepted
    FinalReview --> Rejected
    FinalReview --> Withdrawn
```

## Aturan Penting

1. **Transisi tidak valid ditolak** — `InvalidStatusTransitionException` (contoh: Registered → Accepted langsung)
2. **Status final tidak bisa berubah** — Accepted/Rejected/Withdrawn tidak punya transisi keluar
3. **Administrative Eligible ≠ Accepted** — hanya kelengkapan administrasi, bukan hasil kompetensi
4. **Actor + timestamp tercatat** — setiap transisi menyimpan `changed_by` dan `changed_at` di `candidate_status_histories`
5. **Hanya SDM/admin** yang dapat mengubah status (via `CandidatePolicy::changeStatus` + cek `isFinal()`)

## Implementasi

`CandidateStatusService`:
- `transition(application, newStatus, actor, reason?)` — validasi, update, catat history
- `allowedTransitions(application)` — untuk dropdown UI (hanya transisi valid yang ditampilkan)

Status transition rules didefinisikan di `App\Enums\CandidateStatus::allowedTransitions()` — single source of truth, digunakan oleh service, UI dropdown, dan test.

## UI

Form perubahan status di halaman detail kandidat:
- Dropdown hanya menampilkan transisi yang valid
- Field alasan opsional
- Riwayat lengkap ditampilkan per lamaran (timeline sederhana)

## Testing

`tests/Feature/Recruitment/CandidateTest.php`:
- Status awal = registered ✅
- Chain valid: registered → doc review → eligible → shortlist → interview → final review → accepted ✅
- Transisi invalid (registered → accepted) ditolak ✅
- History menyimpan actor + timestamp + reason ✅
- Status final tidak bisa berubah ✅
- Eligible tidak auto-accept ✅
