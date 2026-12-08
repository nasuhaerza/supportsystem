# Data Flow Diagram (DFD)
## Sistem Informasi Pengajuan Kebutuhan dan SPK SDM

---

## Context Diagram

```mermaid
graph LR
    REQ_USER([Requester\nDivisi])
    SDM_USER([Staff SDM])
    FIN_USER([Staff Finance])
    PIM_USER([Pimpinan])
    ADM_USER([Administrator])

    SPK[["SPK SDM\nSystem"]]

    REQ_USER -->|Data Pengajuan Kebutuhan SDM| SPK
    SPK -->|Status Pengajuan & Notifikasi| REQ_USER

    SDM_USER -->|Keputusan Review, Data Lowongan,\nData Kandidat, Konfigurasi Kriteria, Input AHP| SPK
    SPK -->|Daftar Pengajuan, Profil Kandidat,\nHasil AHP-TOPSIS, Laporan| SDM_USER

    FIN_USER -->|Keputusan Anggaran| SPK
    SPK -->|Daftar Pengajuan + Estimasi Anggaran, Notifikasi| FIN_USER

    PIM_USER -->|Keputusan Akhir| SPK
    SPK -->|Ringkasan Kebutuhan SDM, Notifikasi| PIM_USER

    ADM_USER -->|Data User, Role, Divisi, Konfigurasi Sistem| SPK
    SPK -->|Audit Log, Laporan Sistem| ADM_USER
```

---

## DFD Level 0

```mermaid
graph TB
    REQ([Requester])
    SDM([SDM])
    FIN([Finance])
    PIM([Pimpinan])
    ADM([Administrator])

    P1[["1\nUser &\nAccess\nManagement"]]
    P2[["2\nManpower\nRequest\nManagement"]]
    P3[["3\nApproval\nWorkflow"]]
    P4[["4\nRecruitment &\nCandidate\nManagement"]]
    P5[["5\nAHP-TOPSIS\nSelection"]]
    P6[["6\nReporting &\nAudit"]]

    DS1[(users\nroles\npermissions)]
    DS2[(manpower\nrequests)]
    DS3[(approval\nworkflows)]
    DS4[(job_vacancies\ncandidates)]
    DS5[(criteria\nahp_weights\ntopsis_results)]
    DS6[(audit_logs\nnotifications)]

    ADM -->|User & role data| P1
    P1 --> DS1

    REQ -->|Request submission| P2
    P2 --> DS2
    DS2 -->|Request data| P3
    P3 -->|Approval decisions| DS3
    SDM -->|Review decision| P3
    FIN -->|Budget decision| P3
    PIM -->|Final decision| P3
    P3 -->|Approved request| P4

    SDM -->|Candidate data, documents| P4
    P4 --> DS4
    DS4 -->|Candidate scores| P5
    SDM -->|AHP matrix input, criteria config| P5
    P5 --> DS5
    DS5 -->|Rankings & weights| P6
    DS2 & DS3 & DS4 -->|Activity data| P6
    P6 --> DS6
    P6 -->|Reports, audit logs| ADM & SDM
```

---

## DFD Level 1 — Proses Pengajuan Kebutuhan SDM

```mermaid
graph TB
    REQ([Requester])
    SDM([SDM])

    P2_1[["2.1\nCreate\nRequest\nDraft"]]
    P2_2[["2.2\nValidate\nRequest\nData"]]
    P2_3[["2.3\nSubmit\nRequest"]]
    P2_4[["2.4\nRevise\nRequest"]]

    DS_REQ[(manpower_requests)]
    DS_REQR[(request_requirements)]
    DS_DIV[(divisions)]

    REQ -->|Isi form pengajuan| P2_1
    DS_DIV -->|Data divisi| P2_1
    P2_1 -->|Draft data| P2_2
    P2_2 -->|Validation error| REQ
    P2_2 -->|Valid draft| DS_REQ
    P2_2 -->|Requirements data| DS_REQR
    REQ -->|Submit trigger| P2_3
    DS_REQ -->|Draft request| P2_3
    P2_3 -->|Status: submitted| DS_REQ
    P2_3 -->|Trigger approval| SDM

    SDM -->|Revision notes| P2_4
    P2_4 -->|Revision request| REQ
    REQ -->|Updated data| P2_4
    P2_4 -->|Updated request| DS_REQ
```

---

## DFD Level 1 — Approval Workflow

```mermaid
graph TB
    SDM([SDM])
    FIN([Finance])
    PIM([Pimpinan])
    REQ([Requester])

    P3_1[["3.1\nRoute to\nNext Approver"]]
    P3_2[["3.2\nRecord\nApproval\nDecision"]]
    P3_3[["3.3\nValidate\nApproval\nSequence"]]
    P3_4[["3.4\nSend\nNotification"]]
    P3_5[["3.5\nUpdate\nRequest\nStatus"]]

    DS_AW[(approval_workflows)]
    DS_AS[(approval_steps)]
    DS_AR[(approval_records)]
    DS_REQ[(manpower_requests)]
    DS_NOTIF[(notifications)]

    DS_REQ -->|Submitted request| P3_1
    DS_AS -->|Step config| P3_1
    P3_1 -->|Routing info| P3_3

    SDM -->|Decision + notes| P3_2
    FIN -->|Decision + notes| P3_2
    PIM -->|Decision + notes| P3_2

    P3_2 --> P3_3
    P3_3 -->|Valid sequence| DS_AR
    P3_3 -->|Invalid attempt| REQ

    DS_AR -->|Decision recorded| P3_5
    P3_5 -->|New status| DS_REQ
    P3_5 -->|Notify next party| P3_4
    P3_4 --> DS_NOTIF
    P3_4 -->|Notification| REQ
    P3_4 -->|Notification| SDM
    P3_4 -->|Notification| FIN
    P3_4 -->|Notification| PIM
```

---

## DFD Level 1 — Recruitment dan Pengelolaan Kandidat

```mermaid
graph TB
    SDM([SDM])

    P4_1[["4.1\nCreate\nJob Vacancy"]]
    P4_2[["4.2\nManage\nCandidates"]]
    P4_3[["4.3\nUpload &\nValidate\nDocuments"]]
    P4_4[["4.4\nAssign\nCandidates\nto Vacancy"]]

    DS_REQ[(manpower_requests)]
    DS_VAC[(job_vacancies)]
    DS_CAND[(candidates)]
    DS_CDOC[(candidate_documents)]
    DS_STORAGE[(File\nStorage)]

    DS_REQ -->|Approved request| P4_1
    SDM -->|Vacancy details| P4_1
    P4_1 --> DS_VAC

    SDM -->|Candidate personal data| P4_2
    P4_2 --> DS_CAND

    SDM -->|Document files| P4_3
    P4_3 -->|Validated metadata| DS_CDOC
    P4_3 -->|File| DS_STORAGE

    DS_CAND & DS_VAC -->|Assignment data| P4_4
    P4_4 -->|Candidate-vacancy link| DS_CAND
```

---

## DFD Level 1 — Proses AHP-TOPSIS

```mermaid
graph TB
    SDM([SDM])

    P5_1[["5.1\nDefine Criteria\n& Subcriteria"]]
    P5_2[["5.2\nInput AHP\nPairwise\nComparison"]]
    P5_3[["5.3\nCalculate\nAHP Weights\n& CR"]]
    P5_4[["5.4\nInput\nCandidate\nAssessments"]]
    P5_5[["5.5\nCalculate\nTOPSIS\nRanking"]]
    P5_6[["5.6\nStore &\nDisplay\nResults"]]

    DS_CRIT[(criteria\nsubcriteria)]
    DS_JC[(job_criteria)]
    DS_AHP[(ahp_comparisons\nahp_weights)]
    DS_ASSESS[(candidate_assessments)]
    DS_TOPSIS[(topsis_results)]
    DS_VAC[(job_vacancies)]

    SDM -->|Criteria definition| P5_1
    DS_VAC -->|Vacancy context| P5_1
    P5_1 --> DS_CRIT
    P5_1 --> DS_JC

    SDM -->|Comparison matrix values| P5_2
    DS_JC -->|Active criteria| P5_2
    P5_2 --> DS_AHP

    DS_AHP -->|Raw comparisons| P5_3
    P5_3 -->|CR valid: weights| DS_AHP
    P5_3 -->|CR invalid: error| SDM

    SDM -->|Assessment scores| P5_4
    DS_CRIT -->|Criteria list| P5_4
    P5_4 --> DS_ASSESS

    DS_ASSESS & DS_AHP -->|Scores + weights| P5_5
    P5_5 --> DS_TOPSIS

    DS_TOPSIS -->|Rankings & detail| P5_6
    P5_6 -->|Results display| SDM
```

---

## Identifikasi Elemen DFD

### External Entities
- Requester (Divisi) — pembuat pengajuan
- SDM — pengelola rekrutmen dan seleksi
- Finance — reviewer anggaran
- Pimpinan — pemberi keputusan akhir
- Administrator — pengelola sistem

### Data Processes
1. User & Access Management
2. Manpower Request Management
3. Approval Workflow
4. Recruitment & Candidate Management
5. AHP-TOPSIS Selection
6. Reporting & Audit

### Data Stores
- users, roles, permissions
- manpower_requests, request_requirements
- approval_workflows, approval_steps, approval_records
- job_vacancies, candidates, candidate_documents
- criteria, subcriteria, job_criteria
- ahp_comparisons, ahp_weights
- candidate_assessments, topsis_results
- notifications, audit_logs
- File Storage (private disk)

### Data Flows
- Pengajuan SDM (Requester → System)
- Keputusan Approval (Approver → System)
- Notifikasi (System → Pengguna)
- Konfigurasi Kriteria (SDM → System)
- Matriks AHP (SDM → System)
- Penilaian Kandidat (SDM → System)
- Hasil Peringkat (System → SDM)
- Laporan & Audit Log (System → Admin/SDM)
