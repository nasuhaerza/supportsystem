# UML Diagrams
## Sistem Informasi Pengajuan Kebutuhan dan SPK SDM

---

## 1. Use Case Diagram

```mermaid
graph TB
    subgraph "SPK SDM System"
        UC1[Register Akun]
        UC2[Login]
        UC3[Logout]
        UC4[Kelola User & Role]
        UC5[Kelola Divisi]
        UC6[Lihat Audit Log]
        UC7[Buat Pengajuan SDM]
        UC8[Edit Pengajuan]
        UC9[Lihat Status Pengajuan]
        UC10[Review & Approve SDM]
        UC11[Review & Approve Finance]
        UC12[Approve Pimpinan]
        UC13[Buat Lowongan]
        UC14[Kelola Kandidat]
        UC15[Upload Dokumen Kandidat]
        UC16[Konfigurasi Kriteria]
        UC17[Input Matriks AHP]
        UC18[Hitung AHP]
        UC19[Input Penilaian Kandidat]
        UC20[Hitung TOPSIS]
        UC21[Lihat Hasil Peringkat]
        UC22[Export PDF dan Excel]
    end

    ADM([Administrator])
    REQ([Requester])
    SDM([SDM])
    FIN([Finance])
    PIM([Pimpinan])

    ADM --> UC1
    ADM --> UC2
    ADM --> UC3
    ADM --> UC4
    ADM --> UC5
    ADM --> UC6

    REQ --> UC2
    REQ --> UC3
    REQ --> UC7
    REQ --> UC8
    REQ --> UC9

    SDM --> UC2
    SDM --> UC3
    SDM --> UC10
    SDM --> UC13
    SDM --> UC14
    SDM --> UC15
    SDM --> UC16
    SDM --> UC17
    SDM --> UC18
    SDM --> UC19
    SDM --> UC20
    SDM --> UC21
    SDM --> UC22

    FIN --> UC2
    FIN --> UC3
    FIN --> UC11
    FIN --> UC9

    PIM --> UC2
    PIM --> UC3
    PIM --> UC12
    PIM --> UC9
```

---

## 2. Activity Diagram — Pengajuan SDM

```mermaid
stateDiagram-v2
    [*] --> FormPengajuan : Requester Buka Form
    FormPengajuan --> ValidasiInput : Isi Data dan Submit
    ValidasiInput --> FormPengajuan : [Data Tidak Valid]
    ValidasiInput --> SimpanDraft : [Data Valid]
    SimpanDraft --> ReviewDraft : Requester Review
    ReviewDraft --> FormPengajuan : [Perlu Edit]
    ReviewDraft --> SubmitPengajuan : [Konfirmasi Submit]
    SubmitPengajuan --> StatusSubmitted : Update Status
    StatusSubmitted --> NotifikasiSDM : Kirim Notifikasi
    NotifikasiSDM --> AuditLog : Catat Log
    AuditLog --> [*] : Selesai
```

---

## 3. Activity Diagram — Approval Workflow

```mermaid
stateDiagram-v2
    [*] --> SDMReview : Request Submitted
    SDMReview --> SDMDecision : SDM Periksa
    SDMDecision --> RevisiKeRequester : [Revisi]
    RevisiKeRequester --> SDMReview : Requester Revisi dan Resubmit
    SDMDecision --> RequestDitolak : [Tolak]
    SDMDecision --> FinanceReview : [Setuju]
    FinanceReview --> FinanceDecision : Finance Periksa
    FinanceDecision --> RevisiKeRequester2 : [Revisi]
    RevisiKeRequester2 --> SDMReview : Requester Revisi
    FinanceDecision --> RequestDitolak : [Tolak]
    FinanceDecision --> PimpinanReview : [Setuju]
    PimpinanReview --> PimpinanDecision : Pimpinan Periksa
    PimpinanDecision --> RequestDitolak : [Tolak]
    PimpinanDecision --> FullyApproved : [Setuju]
    FullyApproved --> SDMBuatLowongan : SDM Dapat Buat Lowongan
    RequestDitolak --> NotifikasiRequester : Kirim Notifikasi
    SDMBuatLowongan --> [*]
    NotifikasiRequester --> [*]
```

---

## 4. Activity Diagram — Seleksi Kandidat (AHP-TOPSIS)

```mermaid
stateDiagram-v2
    [*] --> KonfigurasiKriteria : SDM Pilih Lowongan
    KonfigurasiKriteria --> InputMatriksAHP : Kriteria Aktif minimal 2
    InputMatriksAHP --> HitungAHP : SDM Isi Matriks
    HitungAHP --> CRValid : [CR kurang dari atau sama dengan 0.1]
    HitungAHP --> InputMatriksAHP : [CR lebih dari 0.1 isi ulang]
    CRValid --> SimpanBobot : Simpan Bobot dan Versi
    SimpanBobot --> InputNilaiKandidat : SDM Input Penilaian
    InputNilaiKandidat --> HitungTOPSIS : Semua Kandidat Dinilai
    HitungTOPSIS --> SimpanHasil : Simpan Hasil dan Snapshot
    SimpanHasil --> TampilkanPeringkat : Render Hasil
    TampilkanPeringkat --> ExportLaporan : [Export PDF atau Excel]
    TampilkanPeringkat --> [*] : [Selesai]
    ExportLaporan --> [*]
```

---

## 5. Sequence Diagram — Pengajuan dan Persetujuan

```mermaid
sequenceDiagram
    actor R as Requester
    participant LW as Livewire Component
    participant RS as ManpowerRequestService
    participant AWS as ApprovalWorkflowService
    participant NS as NotificationService
    participant DB as Database
    actor S as SDM

    R->>LW: submit(formData)
    LW->>RS: createRequest(formData, userId)
    RS->>DB: BEGIN TRANSACTION
    RS->>DB: INSERT manpower_requests status=submitted
    RS->>DB: INSERT request_requirements
    RS->>AWS: initializeWorkflow(requestId)
    AWS->>DB: SET current_approval_step = 1
    RS->>DB: COMMIT
    RS->>NS: sendNotification(sdm_role, NewRequestForReview)
    NS->>DB: INSERT notifications
    LW-->>R: Flash success message

    S->>LW: approve(requestId, notes)
    LW->>AWS: recordDecision(requestId, userId, approved, notes)
    AWS->>DB: validateApproverRole(userId, step=1)
    AWS->>DB: INSERT approval_records
    AWS->>DB: UPDATE manpower_requests status=finance_approved
    AWS->>NS: sendNotification(finance_role, RequestForBudgetReview)
    NS->>DB: INSERT notifications
    LW-->>S: Flash success message
```

---

## 6. Sequence Diagram — Proses AHP-TOPSIS

```mermaid
sequenceDiagram
    actor SDM as SDM
    participant LW as Livewire Component
    participant AHP as AHPCalculationService
    participant TOP as TOPSISCalculationService
    participant DB as Database

    SDM->>LW: submitMatrix(vacancyId, matrixData)
    LW->>AHP: calculate(vacancyId, matrixData)
    AHP->>AHP: normalizeMatrix()
    AHP->>AHP: computePriorityVector()
    AHP->>AHP: computeLambdaMax()
    AHP->>AHP: computeConsistencyRatio()
    alt CR lebih dari 0.1
        AHP-->>LW: throw InconsistentMatrixException
        LW-->>SDM: Error CR tidak konsisten isi ulang
    else CR kurang dari atau sama dengan 0.1
        AHP->>DB: INSERT ahp_comparisons version increment
        AHP->>DB: INSERT ahp_weights version increment
        AHP-->>LW: weights array dan CR value
        LW-->>SDM: Tampilkan bobot dan CR

        SDM->>LW: runTOPSIS(vacancyId)
        LW->>TOP: calculate(vacancyId, activeWeightVersion)
        TOP->>DB: SELECT candidate_assessments
        TOP->>DB: SELECT ahp_weights is_active = 1
        TOP->>TOP: buildDecisionMatrix()
        TOP->>TOP: normalizeMatrix()
        TOP->>TOP: applyWeights()
        TOP->>TOP: computeIdealSolutions()
        TOP->>TOP: computeDistances()
        TOP->>TOP: computePreferenceScores()
        TOP->>TOP: rankCandidates()
        TOP->>DB: INSERT topsis_results with snapshot
        TOP-->>LW: rankedCandidates array
        LW-->>SDM: Tampilkan peringkat dan detail
    end
```

---

## 7. Class Diagram

```mermaid
classDiagram
    class User {
        +id int
        +name string
        +email string
        +division_id int
        +is_active bool
        +roles() BelongsToMany
        +division() BelongsTo
        +hasPermission(perm) bool
        +hasRole(role) bool
    }

    class ManpowerRequest {
        +id int
        +request_number string
        +division_id int
        +requested_by int
        +position_name string
        +status RequestStatus
        +current_approval_step int
        +division() BelongsTo
        +requester() BelongsTo
        +requirements() HasMany
        +approvalRecords() HasMany
        +vacancies() HasMany
        +isEditable() bool
        +canProceedToNextStep() bool
    }

    class ApprovalRecord {
        +id int
        +manpower_request_id int
        +approval_step_id int
        +decided_by int
        +decision ApprovalDecision
        +notes string
        +decided_at timestamp
    }

    class JobVacancy {
        +id int
        +vacancy_number string
        +manpower_request_id int
        +title string
        +status VacancyStatus
        +candidates() HasMany
        +criteria() BelongsToMany
        +ahpWeights() HasMany
        +topsisResults() HasMany
    }

    class Candidate {
        +id int
        +job_vacancy_id int
        +full_name string
        +email string
        +status CandidateStatus
        +vacancy() BelongsTo
        +documents() HasMany
        +assessments() HasMany
        +topsisResult() HasOne
    }

    class Criteria {
        +id int
        +name string
        +code string
        +criteria_type CriteriaType
        +input_type InputType
        +is_global bool
        +subcriteria() HasMany
        +vacancies() BelongsToMany
    }

    class AHPCalculationService {
        -matrixData array
        -criteria Collection
        +calculate(vacancyId, matrix) AHPResult
        -normalizeMatrix(matrix) array
        -computePriorityVector(normalized) array
        -computeLambdaMax(matrix, vector) float
        -computeCI(lambdaMax, n) float
        -computeCR(CI, n) float
        -validateConsistency(CR) bool
        +saveWeights(vacancyId, weights, CR) void
    }

    class TOPSISCalculationService {
        -candidates Collection
        -weights Collection
        +calculate(vacancyId, weightVersion) TOPSISResult
        -buildDecisionMatrix() array
        -normalizeMatrix(matrix) array
        -applyWeights(normalized, weights) array
        -computeIdealSolutions(weighted) array
        -computeDistances(weighted, ideals) array
        -computePreferenceScores(distances) array
        -rankCandidates(scores) Collection
        +saveResults(vacancyId, ranked) void
    }

    class ApprovalWorkflowService {
        +initializeWorkflow(requestId) void
        +recordDecision(requestId, userId, decision, notes) void
        +validateApproverAuthority(userId, stepOrder) bool
        +advanceToNextStep(requestId) void
        +finalizeRequest(requestId, decision) void
        -getCurrentStep(requestId) ApprovalStep
    }

    class AuditLogService {
        +log(userId, action, module, model, old, new) void
        +logLogin(userId, ip) void
    }

    User "1" --> "0..*" ManpowerRequest : creates
    ManpowerRequest "1" --> "0..*" ApprovalRecord : has
    ManpowerRequest "1" --> "0..*" JobVacancy : produces
    JobVacancy "1" --> "0..*" Candidate : receives
    JobVacancy "0..*" --> "0..*" Criteria : uses via job_criteria
    AHPCalculationService ..> JobVacancy : operates on
    AHPCalculationService ..> Criteria : uses
    TOPSISCalculationService ..> Candidate : ranks
    TOPSISCalculationService ..> AHPCalculationService : uses weights from
    ApprovalWorkflowService ..> ManpowerRequest : manages
    ApprovalWorkflowService ..> ApprovalRecord : creates
```

---

## 8. State Machine Diagram — Status Pengajuan

```mermaid
stateDiagram-v2
    [*] --> draft : Requester Buat Pengajuan

    draft --> submitted : Requester Submit
    draft --> draft : Requester Edit

    submitted --> under_sdm_review : SDM Buka Pengajuan
    submitted --> draft : Requester Tarik Kembali

    under_sdm_review --> sdm_approved : SDM Setujui
    under_sdm_review --> revision_required : SDM Minta Revisi
    under_sdm_review --> rejected : SDM Tolak

    revision_required --> submitted : Requester Perbaiki dan Submit

    sdm_approved --> under_finance_review : Finance Buka
    under_finance_review --> finance_approved : Finance Setujui
    under_finance_review --> revision_required : Finance Minta Revisi
    under_finance_review --> rejected : Finance Tolak

    finance_approved --> under_pimpinan_review : Pimpinan Buka
    under_pimpinan_review --> fully_approved : Pimpinan Setujui
    under_pimpinan_review --> rejected : Pimpinan Tolak

    fully_approved --> [*] : SDM Buat Lowongan
    rejected --> [*] : Terminal State
```

---

## Konsistensi Antar Diagram

| Aspek | DFD | Flowchart | ERD | Class Diagram |
|-------|-----|-----------|-----|---------------|
| Alur approval | ✓ Level 1 Approval | ✓ Flowchart 3 | ✓ approval_records + steps | ✓ ApprovalWorkflowService |
| Proses AHP | ✓ Level 1 AHP-TOPSIS | ✓ Flowchart 7 | ✓ ahp_comparisons + weights | ✓ AHPCalculationService |
| Proses TOPSIS | ✓ Level 1 AHP-TOPSIS | ✓ Flowchart 8 | ✓ topsis_results | ✓ TOPSISCalculationService |
| Status pengajuan | ✓ Level 1 Pengajuan | ✓ Flowchart 2 | ✓ manpower_requests.status | ✓ State Machine |
| Kandidat & dokumen | ✓ Level 1 Rekrutmen | ✓ Flowchart 5 | ✓ candidates + documents | ✓ Candidate class |
