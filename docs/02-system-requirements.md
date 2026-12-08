# System Requirements
## Sistem Informasi Pengajuan Kebutuhan dan SPK SDM

---

## Functional Requirements

| Kode | Deskripsi | Prioritas |
|------|-----------|-----------|
| FR-001 | Sistem menyediakan halaman registrasi akun baru | High |
| FR-002 | Sistem menyediakan halaman login dengan validasi kredensial | High |
| FR-003 | Administrator dapat membuat, mengubah, menonaktifkan akun pengguna | High |
| FR-004 | Administrator dapat menetapkan role dan divisi kepada pengguna | High |
| FR-005 | Administrator dapat mengelola konfigurasi divisi | High |
| FR-006 | Administrator dapat melihat audit log seluruh aktivitas | Medium |
| FR-007 | Requester dapat membuat pengajuan kebutuhan SDM | High |
| FR-008 | Pengajuan mencakup informasi posisi, jumlah, alasan, jenis hubungan kerja, kualifikasi, kompetensi, pengalaman, dan estimasi anggaran | High |
| FR-009 | Requester dapat mengubah pengajuan selama masih berstatus draft atau revision_required | High |
| FR-010 | Requester dapat melihat status dan riwayat pengajuannya | High |
| FR-011 | SDM dapat memeriksa dan menyetujui/menolak/meminta revisi pengajuan | High |
| FR-012 | Finance dapat memeriksa dan menyetujui/menolak/meminta revisi pengajuan yang telah disetujui SDM | High |
| FR-013 | Pimpinan dapat memberikan keputusan akhir atas pengajuan yang telah disetujui Finance | High |
| FR-014 | Setiap keputusan approval mencatat pengguna, waktu, keputusan, dan catatan | High |
| FR-015 | Sistem mengirimkan notifikasi kepada pihak yang relevan pada setiap perubahan status | High |
| FR-016 | SDM dapat membuat lowongan dari pengajuan yang telah disetujui seluruh tahapan | High |
| FR-017 | Satu pengajuan dapat menghasilkan lebih dari satu lowongan | Medium |
| FR-018 | SDM dapat mengelola data kandidat per lowongan | High |
| FR-019 | SDM dapat mengunggah dan mengelola dokumen kandidat | High |
| FR-020 | SDM dapat mendefinisikan kriteria dan subkriteria seleksi per lowongan | High |
| FR-021 | Kriteria dapat dikonfigurasi sebagai benefit atau cost dengan definisi bisnis yang eksplisit | High |
| FR-022 | SDM dapat melakukan input matriks perbandingan berpasangan AHP | High |
| FR-023 | Sistem menghitung bobot kriteria menggunakan metode AHP dan menampilkan consistency ratio | High |
| FR-024 | Sistem menolak bobot AHP jika consistency ratio > 0,1 | High |
| FR-025 | Sistem melakukan perangkingan kandidat menggunakan metode TOPSIS | High |
| FR-026 | Sistem menyimpan versi bobot dan konfigurasi seleksi untuk traceability | High |
| FR-027 | Sistem menampilkan hasil seleksi berupa nilai preferensi, peringkat, dan detail perhitungan | High |
| FR-028 | SDM dapat mencetak laporan hasil seleksi dalam format PDF | Medium |
| FR-029 | SDM dapat mengekspor data ke format Excel | Medium |
| FR-030 | Sistem menampilkan chart hasil seleksi menggunakan Chart.js | Medium |
| FR-031 | Keputusan penerimaan akhir dilakukan secara manual oleh pihak berwenang, bukan otomatis | High |
| FR-032 | Setiap perubahan data penting dicatat dalam audit log | High |
| FR-033 | Administrator dapat mengelola permissions per role | High |

---

## Non-Functional Requirements

| Kode | Deskripsi | Prioritas |
|------|-----------|-----------|
| NFR-001 | Halaman harus merespons dalam waktu < 3 detik pada koneksi normal | High |
| NFR-002 | Sistem harus dapat diakses via browser desktop Chrome dan Edge versi terkini | High |
| NFR-003 | Arsitektur modular monolith yang dapat dikembangkan secara incremental | High |
| NFR-004 | Kode mengikuti PSR-12 dan konvensi Laravel | High |
| NFR-005 | Test coverage minimal 80% untuk business logic layer | Medium |
| NFR-006 | Semua operasi kritis menggunakan database transaction | High |
| NFR-007 | Dokumen kandidat disimpan di private storage dan hanya dapat diakses oleh pihak berwenang | High |
| NFR-008 | Sistem harus dapat di-maintain dan dikembangkan tanpa mengubah core logic | Medium |
| NFR-009 | Log audit harus immutable dan tidak dapat dihapus oleh pengguna biasa | High |
| NFR-010 | Sistem mendukung konfigurasi posisi yang fleksibel tanpa perubahan kode | High |

---

## User Requirements

| Kode | Deskripsi | Prioritas |
|------|-----------|-----------|
| UR-001 | Pengguna dapat mendaftar akun melalui halaman registrasi | High |
| UR-002 | Pengguna dapat masuk menggunakan email dan password | High |
| UR-003 | Pengguna melihat dashboard yang sesuai dengan role-nya | High |
| UR-004 | Pengguna mendapatkan notifikasi saat ada tindakan yang diperlukan | High |
| UR-005 | Pengguna dapat melihat riwayat pengajuan dan keputusan | High |
| UR-006 | SDM dapat melihat perbandingan kandidat secara visual | Medium |
| UR-007 | Pengguna dapat logout dengan aman | High |

---

## Business Requirements

| Kode | Deskripsi | Prioritas |
|------|-----------|-----------|
| BR-001 | Proses approval harus mengikuti urutan: Divisi → SDM → Finance → Pimpinan | High |
| BR-002 | Lowongan hanya dibuat dari pengajuan yang telah disetujui semua tahapan | High |
| BR-003 | Setiap posisi memiliki kriteria seleksi yang dapat dikonfigurasi secara independen | High |
| BR-004 | Bobot dan versi konfigurasi seleksi disimpan permanen untuk keperluan audit | High |
| BR-005 | Persyaratan wajib (knockout criteria) dipisahkan dari kriteria penilaian berbobot | High |
| BR-006 | Sistem tidak mengunci kriteria untuk jenis posisi tertentu | High |
| BR-007 | Consistency Ratio AHP harus ≤ 0,1 agar bobot dapat digunakan | High |
| BR-008 | Keputusan penerimaan bersifat advisory, bukan otomatis | High |

---

## Security Requirements

| Kode | Deskripsi | Prioritas |
|------|-----------|-----------|
| SR-001 | Semua endpoint dilindungi oleh middleware authentication | High |
| SR-002 | Authorization diterapkan di backend (Policies/Gates), bukan hanya disembunyikan di frontend | High |
| SR-003 | Proteksi CSRF pada semua form | High |
| SR-004 | Query database menggunakan Eloquent/parameterized query untuk mencegah SQL Injection | High |
| SR-005 | Output di-escape untuk mencegah XSS | High |
| SR-006 | File upload divalidasi tipe MIME, ukuran, dan ekstensi | High |
| SR-007 | Dokumen kandidat disimpan di luar public directory | High |
| SR-008 | Password disimpan dalam format hash bcrypt | High |
| SR-009 | Role tidak dapat dipilih sendiri oleh pengguna saat registrasi | High |
| SR-010 | Rate limiting pada endpoint login | Medium |

---

## System Constraints

| Kode | Deskripsi |
|------|-----------|
| SC-001 | Teknologi backend wajib Laravel 13 |
| SC-002 | Teknologi frontend wajib Livewire 4 + Blade + Tailwind CSS 4 |
| SC-003 | Database wajib MySQL |
| SC-004 | Arsitektur modular monolith, bukan microservices |
| SC-005 | Akses hanya melalui browser desktop |
| SC-006 | Authentication menggunakan Laravel Authentication Starter Kit |
