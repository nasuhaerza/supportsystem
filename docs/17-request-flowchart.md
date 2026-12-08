# Request & Approval Flowchart
## SPK SDM — Increment 2

---

## Flowchart: Pengajuan dan Approval

```mermaid
flowchart TD
    START([Requester Login]) --> CREATE[Buat Pengajuan\nIsi Form + Persyaratan]
    CREATE --> SAVE_DRAFT[Simpan sebagai Draft]
    SAVE_DRAFT --> EDIT{Edit Lagi?}
    EDIT -->|Ya| CREATE
    EDIT -->|Tidak| SUBMIT[Submit Pengajuan]
    SUBMIT --> VALIDATE{Validasi\nData Lengkap?}
    VALIDATE -->|Tidak| ERR[Tampilkan Error] --> CREATE
    VALIDATE -->|Ya| STATUS_SDM[Status: Pending SDM\nNotif → SDM]

    STATUS_SDM --> SDM_REVIEW[SDM Review Pengajuan]
    SDM_REVIEW --> SDM_DEC{Keputusan SDM}
    SDM_DEC -->|Revisi| REVISION_SDM[Status: Revision Required\nNotif → Requester]
    REVISION_SDM --> RESUBMIT[Requester Edit\n+ Kirim Ulang]
    RESUBMIT --> STATUS_SDM

    SDM_DEC -->|Tolak| REJECTED([Status: Rejected\nNotif → Requester\nTerminal])
    SDM_DEC -->|Setuju| STATUS_FIN[Status: Pending Finance\nNotif → Finance]

    STATUS_FIN --> FIN_REVIEW[Finance Review Anggaran]
    FIN_REVIEW --> FIN_DEC{Keputusan Finance}
    FIN_DEC -->|Revisi| REVISION_FIN[Status: Revision Required\nNotif → Requester]
    REVISION_FIN --> RESUBMIT_FIN[Requester Edit\n+ Kirim Ulang]
    RESUBMIT_FIN --> STATUS_FIN

    FIN_DEC -->|Tolak| REJECTED
    FIN_DEC -->|Setuju| STATUS_PIM[Status: Pending Pimpinan\nNotif → Pimpinan]

    STATUS_PIM --> PIM_REVIEW[Pimpinan Review\n+ Lihat Semua Riwayat]
    PIM_REVIEW --> PIM_DEC{Keputusan Pimpinan}
    PIM_DEC -->|Revisi| REVISION_PIM[Status: Revision Required\nNotif → Requester]
    REVISION_PIM --> RESUBMIT_PIM[Requester Edit\n+ Kirim Ulang]
    RESUBMIT_PIM --> STATUS_PIM

    PIM_DEC -->|Tolak| REJECTED
    PIM_DEC -->|Setuju| APPROVED([Status: Fully Approved\nNotif → Requester\nSiap untuk Recruitment])
```

## Flowchart: Revision Cycle

```mermaid
flowchart LR
    REV[status: revision_required\ncurrent_step = N]
    REQ[Requester Edit Request\nupdate + resubmit]
    BACK[status: pendingForStep N\ncurrent_step = N tetap]
    APP[Approver di Step N\nReview ulang]

    REV --> REQ --> BACK --> APP
    APP -->|Revisi lagi| REV
    APP -->|Setuju| NEXT[Lanjut ke Step N+1]
    APP -->|Tolak| TERMINAL[Rejected - Terminal]
```
