# System Architecture
## Sistem Informasi Pengajuan Kebutuhan dan SPK SDM

---

## Layer Overview

### Presentation Layer
Menangani semua interaksi pengguna melalui browser. Terdiri dari Blade templates,
Livewire components (reactive UI tanpa full-page reload), Tailwind CSS untuk styling,
dan Chart.js untuk visualisasi data.

### Application Layer
Livewire components sebagai pengendali alur request dari UI ke business logic.
HTTP Controllers menangani request non-Livewire (export, download). Middleware
menangani authentication, authorization, dan logging.

### Business Logic Layer
Service classes yang terisolasi dari framework. Mencakup:
- `ApprovalWorkflowService` — state machine approval berjenjang
- `AHPCalculationService` — perhitungan bobot kriteria
- `TOPSISCalculationService` — perangkingan kandidat
- `CriteriaWeightService` — pengelolaan versi bobot
- `NotificationService` — dispatch notifikasi
- `AuditLogService` — pencatatan audit trail
- `DocumentService` — validasi dan penyimpanan file

### Data Access Layer
Eloquent Models dengan Relationships, Query Scopes, dan Mutators.
Policies untuk authorization level record. Observers untuk auto audit log.

### Database Layer
MySQL dengan skema ternormalisasi. Foreign key constraints, indexes,
dan transactions untuk integritas data.

### File Storage
Laravel Storage driver local (private) untuk dokumen kandidat.
Disimpan di luar `public/` directory. Akses melalui controller terautentikasi.

### Authentication & Authorization
Laravel Fortify untuk authentication. RBAC via custom pivot tables.
Policies terikat ke setiap model. Gate untuk otorisasi granular.
Dua lapisan: Middleware (level halaman) + Policy (level record).

### Notification System
Laravel Notifications (database + mail channel).
Event-driven via Laravel Events & Listeners. Dispatched melalui Queue.

### AHP Calculation Service
Menerima matriks perbandingan berpasangan, menghitung eigenvector,
consistency ratio, dan menghasilkan bobot kriteria ternormalisasi.
Menolak hasil jika CR > 0.1.

### TOPSIS Calculation Service
Menerima data kandidat dan bobot dari AHP. Menghitung normalized decision matrix,
weighted matrix, ideal solutions, Euclidean distances, dan preference scores.
Menyimpan snapshot perhitungan untuk traceability.

### Approval Workflow Service
Mengelola state machine approval, memvalidasi urutan approval,
mencatat setiap keputusan, dan memicu notifikasi ke pihak berikutnya.

---

## Architecture Diagram

```mermaid
graph TB
    subgraph "Presentation Layer"
        BROWSER[Browser\nChrome / Edge]
        BLADE[Blade Templates]
        LWIRE[Livewire 4 Components]
        TAILWIND[Tailwind CSS 4]
        CHARTJS[Chart.js]
    end

    subgraph "Application Layer"
        CTRL[HTTP Controllers]
        MDWR[Middleware\nAuth · RBAC · Log · CSRF]
        ROUTE[Routes\nweb.php]
        REQ[Form Requests\nValidation]
        EXPORT[Export Controllers\nPDF · Excel]
    end

    subgraph "Business Logic Layer"
        APPROVAL[ApprovalWorkflow\nService]
        AHP[AHP Calculation\nService]
        TOPSIS[TOPSIS Calculation\nService]
        CRITERIA[Criteria Weight\nService]
        NOTIF[Notification\nService]
        AUDIT[AuditLog\nService]
        DOCUMENT[Document\nService]
    end

    subgraph "Data Access Layer"
        MODELS[Eloquent Models]
        POLICIES[Policies & Gates]
        SCOPES[Query Scopes]
        OBSERVER[Model Observers]
    end

    subgraph "Database Layer"
        MYSQL[(MySQL Database)]
        TRANS[DB Transactions]
    end

    subgraph "Infrastructure Layer"
        STORAGE[File Storage\nPrivate Disk]
        QUEUE[Queue / Jobs]
        MAIL[Mail Driver]
        CACHE[Cache\nRedis / File]
        DOMPDF[DomPDF]
        EXCEL[Laravel Excel]
    end

    BROWSER -->|HTTP Request| ROUTE
    ROUTE --> CTRL
    ROUTE --> LWIRE
    LWIRE --> MDWR
    CTRL --> MDWR
    MDWR --> REQ
    REQ --> APPROVAL
    REQ --> AHP
    REQ --> TOPSIS
    REQ --> CRITERIA
    APPROVAL --> MODELS
    AHP --> MODELS
    TOPSIS --> MODELS
    CRITERIA --> MODELS
    NOTIF --> QUEUE
    AUDIT --> MODELS
    MODELS --> POLICIES
    MODELS --> SCOPES
    MODELS --> OBSERVER
    OBSERVER --> AUDIT
    MODELS --> MYSQL
    MYSQL --> TRANS
    EXPORT --> DOMPDF
    EXPORT --> EXCEL
    QUEUE --> MAIL
    LWIRE --> BLADE
    BLADE --> TAILWIND
    BLADE --> CHARTJS
    DOCUMENT --> STORAGE
```

---

## Data Flow Antar Layer

```
Browser
  └─► Route (web.php)
        └─► Middleware (auth, role, permission)
              └─► Livewire Component / Controller
                    ├─► Form Request (validation)
                    ├─► Service Layer (business logic)
                    │     ├─► Eloquent Model (data access)
                    │     │     └─► MySQL (database)
                    │     ├─► Observer → AuditLogService
                    │     └─► NotificationService → Queue → Mail
                    └─► Blade View (response)
```

---

## Prinsip Arsitektur

- **Separation of Concerns:** Algoritma AHP dan TOPSIS tidak ditempatkan di Livewire component
- **Single Responsibility:** Setiap service memiliki satu tanggung jawab yang jelas
- **Dependency Injection:** Service di-inject melalui constructor, bukan dipanggil secara statis
- **Event-Driven:** Notifikasi dan audit log dipicu melalui events, bukan dipanggil langsung
- **Versioning:** Bobot AHP dan hasil TOPSIS disimpan dengan versi untuk traceability
