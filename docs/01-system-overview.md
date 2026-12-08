# System Overview
## Sistem Informasi Pengajuan Kebutuhan dan SPK SDM

### Nama Sistem
Sistem Informasi Pengajuan Kebutuhan dan Sistem Pendukung Keputusan Seleksi Sumber Daya Manusia (SPK SDM)

### Tujuan
Mendigitalisasi proses pengajuan kebutuhan tenaga kerja, approval berjenjang, rekrutmen,
pengelolaan kandidat, dan seleksi menggunakan metode Hybrid AHP-TOPSIS.

### Cakupan
Universal untuk semua jenis posisi: dosen, staff administrasi, IT, keuangan, operasional, dll.
Sistem tidak mengunci kriteria untuk jenis posisi tertentu.

---

## Technology Stack

| Layer | Teknologi |
|-------|-----------|
| Backend | Laravel 13 |
| Frontend | Laravel Livewire 4 + Blade |
| CSS Framework | Tailwind CSS 4 |
| Database | MySQL |
| Authentication | Laravel Authentication Starter Kit (Fortify) |
| Authorization | Role-Based Access Control (RBAC) custom |
| Testing | Pest PHP |
| Chart | Chart.js |
| PDF Export | DomPDF |
| Excel Export | Laravel Excel |
| Version Control | Git |

**Arsitektur:** Modular Monolith (bukan microservices)
**Akses:** Browser desktop (Google Chrome, Microsoft Edge)

---

## User Roles

| Role | Tanggung Jawab Utama |
|------|----------------------|
| Administrator | Kelola user, role, divisi, konfigurasi sistem, audit log |
| Requester / Division | Buat dan pantau pengajuan kebutuhan SDM |
| SDM | Review pengajuan, kelola lowongan, kandidat, proses seleksi AHP-TOPSIS |
| Finance | Review anggaran, approval tahap kedua |
| Pimpinan | Keputusan akhir pengajuan |

---

## Proses Bisnis Utama

1. Divisi membuat pengajuan kebutuhan SDM
2. Approval berjenjang: SDM → Finance → Pimpinan
3. SDM membuat lowongan dari pengajuan yang disetujui
4. SDM mengelola kandidat dan dokumen
5. SDM mengkonfigurasi kriteria dan melakukan proses AHP-TOPSIS
6. Sistem menampilkan peringkat kandidat sebagai rekomendasi
7. Keputusan penerimaan akhir dilakukan secara manual oleh pihak berwenang

---

## Prinsip Desain

- Persyaratan wajib (knockout criteria) dipisahkan dari kriteria penilaian berbobot
- Bobot AHP dan versi konfigurasi seleksi disimpan permanen untuk auditabilitas
- Consistency Ratio AHP harus ≤ 0,1 agar bobot dapat digunakan
- Sistem bersifat advisory, bukan pengambil keputusan otomatis
- Authorization diterapkan di backend, bukan hanya menyembunyikan menu frontend
- Semua operasi kritis menggunakan database transaction
