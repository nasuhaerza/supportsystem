# Entity Relationship Diagram (ERD)
## Sistem Informasi Pengajuan Kebutuhan dan SPK SDM

---

## ERD Lengkap

```mermaid
erDiagram
    users {
        bigint id PK
        varchar name
        varchar email
        bigint division_id FK
        tinyint is_active
        timestamp deleted_at
    }
    roles {
        bigint id PK
        varchar name
        varchar display_name
    }
    permissions {
        bigint id PK
        varchar name
        varchar module
    }
    user_roles {
        bigint id PK
        bigint user_id FK
        bigint role_id FK
        bigint assigned_by FK
        timestamp assigned_at
    }
    role_permissions {
        bigint id PK
        bigint role_id FK
        bigint permission_id FK
    }
    divisions {
        bigint id PK
        varchar name
        varchar code
        bigint parent_id FK
        bigint head_user_id FK
        tinyint is_active
    }
    manpower_requests {
        bigint id PK
        varchar request_number
        bigint division_id FK
        bigint requested_by FK
        varchar position_name
        enum employment_type
        tinyint quantity
        decimal estimated_budget
        enum status
        tinyint current_approval_step
        timestamp submitted_at
    }
    request_requirements {
        bigint id PK
        bigint manpower_request_id FK
        enum requirement_type
        text description
        tinyint is_mandatory
        tinyint sort_order
    }
    approval_workflows {
        bigint id PK
        varchar name
        tinyint is_active
    }
    approval_steps {
        bigint id PK
        bigint approval_workflow_id FK
        tinyint step_order
        bigint role_id FK
        varchar step_name
    }
    approval_records {
        bigint id PK
        bigint manpower_request_id FK
        bigint approval_step_id FK
        bigint decided_by FK
        enum decision
        text notes
        timestamp decided_at
    }
    job_vacancies {
        bigint id PK
        varchar vacancy_number
        bigint manpower_request_id FK
        varchar title
        date open_date
        date close_date
        smallint max_candidates
        enum status
        bigint created_by FK
    }
    candidates {
        bigint id PK
        bigint job_vacancy_id FK
        varchar full_name
        varchar email
        enum last_education
        decimal gpa
        tinyint years_of_experience
        enum status
        timestamp registered_at
    }
    candidate_documents {
        bigint id PK
        bigint candidate_id FK
        enum document_type
        varchar file_name
        varchar file_path
        int file_size
        varchar mime_type
        bigint uploaded_by FK
    }
    criteria {
        bigint id PK
        varchar name
        varchar code
        enum criteria_type
        enum input_type
        varchar unit
        tinyint is_global
        bigint created_by FK
    }
    subcriteria {
        bigint id PK
        bigint criteria_id FK
        varchar name
        decimal numeric_value
        tinyint sort_order
    }
    job_criteria {
        bigint id PK
        bigint job_vacancy_id FK
        bigint criteria_id FK
        tinyint is_active
        tinyint sort_order
    }
    ahp_comparisons {
        bigint id PK
        bigint job_vacancy_id FK
        bigint criteria_i_id FK
        bigint criteria_j_id FK
        decimal value
        tinyint version
    }
    ahp_weights {
        bigint id PK
        bigint job_vacancy_id FK
        bigint criteria_id FK
        decimal weight
        decimal consistency_index
        decimal consistency_ratio
        tinyint version
        tinyint is_active
        bigint calculated_by FK
        timestamp calculated_at
    }
    candidate_assessments {
        bigint id PK
        bigint candidate_id FK
        bigint job_vacancy_id FK
        bigint criteria_id FK
        decimal raw_value
        decimal normalized_value
        bigint assessed_by FK
    }
    topsis_results {
        bigint id PK
        bigint job_vacancy_id FK
        bigint candidate_id FK
        tinyint ahp_weight_version
        decimal distance_positive
        decimal distance_negative
        decimal preference_score
        smallint rank
        json calculation_snapshot
        tinyint version
        bigint calculated_by FK
        timestamp calculated_at
    }
    notifications {
        char id PK
        varchar type
        varchar notifiable_type
        bigint notifiable_id
        json data
        timestamp read_at
    }
    audit_logs {
        bigint id PK
        bigint user_id FK
        varchar action
        varchar module
        varchar auditable_type
        bigint auditable_id
        json old_values
        json new_values
        varchar ip_address
        timestamp created_at
    }

    users ||--o{ user_roles : "has"
    roles ||--o{ user_roles : "assigned to"
    roles ||--o{ role_permissions : "has"
    permissions ||--o{ role_permissions : "granted to"
    divisions ||--o{ users : "has members"
    divisions ||--o{ divisions : "parent of"
    users ||--o{ divisions : "heads"
    users ||--o{ manpower_requests : "creates"
    divisions ||--o{ manpower_requests : "generates"
    manpower_requests ||--o{ request_requirements : "has"
    manpower_requests ||--o{ approval_records : "tracked by"
    manpower_requests ||--o{ job_vacancies : "produces"
    approval_workflows ||--o{ approval_steps : "contains"
    roles ||--o{ approval_steps : "approver is"
    approval_steps ||--o{ approval_records : "records"
    users ||--o{ approval_records : "decides"
    job_vacancies ||--o{ candidates : "receives"
    job_vacancies ||--o{ job_criteria : "configures"
    job_vacancies ||--o{ ahp_comparisons : "has"
    job_vacancies ||--o{ ahp_weights : "has"
    job_vacancies ||--o{ topsis_results : "produces"
    users ||--o{ job_vacancies : "created by"
    candidates ||--o{ candidate_documents : "has"
    candidates ||--o{ candidate_assessments : "evaluated by"
    candidates ||--o{ topsis_results : "ranked in"
    users ||--o{ candidate_documents : "uploaded by"
    criteria ||--o{ subcriteria : "has"
    criteria ||--o{ job_criteria : "used in"
    criteria ||--o{ ahp_comparisons : "compared as row"
    criteria ||--o{ ahp_weights : "weighted"
    criteria ||--o{ candidate_assessments : "assessed on"
    users ||--o{ ahp_weights : "calculated by"
    users ||--o{ topsis_results : "calculated by"
    users ||--o{ candidate_assessments : "assessed by"
    users ||--o{ audit_logs : "generates"
    users ||--o{ notifications : "receives"
```

---

## Penjelasan Relasi Penting

### 1. `manpower_requests` → `job_vacancies` (One-to-Many)
Satu pengajuan yang disetujui dapat menghasilkan lebih dari satu lowongan.
Ini adalah gerbang antara proses pengajuan/approval dan proses rekrutmen.
Lowongan tidak dapat dibuat tanpa pengajuan berstatus `fully_approved`.

### 2. `job_vacancies` sebagai Pusat SPK (Hub)
Lowongan menjadi pusat gravitasi seluruh proses seleksi:
- `job_criteria` — kriteria yang aktif untuk lowongan ini
- `ahp_comparisons` — matriks perbandingan AHP untuk lowongan ini
- `ahp_weights` — bobot hasil AHP (versioned)
- `candidate_assessments` — nilai setiap kandidat pada setiap kriteria
- `topsis_results` — peringkat final (versioned)

### 3. `approval_records` → `approval_steps` → `approval_workflows` (Workflow Chain)
Memastikan setiap rekaman keputusan terhubung ke template langkah yang berwenang.
`approval_steps.step_order` mencegah lompatan urutan approval.
`approval_steps.role_id` memastikan hanya role yang tepat yang bisa memutuskan.

### 4. `candidate_assessments` (Pivot Tri-arah)
Menghubungkan `candidates`, `job_vacancies`, dan `criteria` dalam satu record.
Menjadi input utama perhitungan TOPSIS.
Constraint UNIQUE(candidate_id, job_vacancy_id, criteria_id) mencegah duplikasi penilaian.

### 5. Versioning AHP-TOPSIS
`ahp_weights.version` + `ahp_weights.is_active` memungkinkan recalculate tanpa menghapus data lama.
`topsis_results.ahp_weight_version` merekam versi bobot yang digunakan saat itu.
`topsis_results.calculation_snapshot` (JSON) menyimpan detail lengkap — hasil lama tetap dapat ditelusuri
meskipun data master (criteria, candidates) berubah di kemudian hari.

### 6. `divisions` Self-Referential
`divisions.parent_id` FK ke `divisions.id` memungkinkan struktur hierarki organisasi
(contoh: Fakultas → Jurusan → Program Studi) tanpa tabel tambahan.

### 7. `audit_logs` Polymorphic
`auditable_type` + `auditable_id` memungkinkan satu tabel audit_logs mencatat
perubahan dari model manapun (ManpowerRequest, Candidate, JobVacancy, dll).
Tidak ada `updated_at` — record immutable untuk integritas audit trail.
