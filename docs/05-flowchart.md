# Flowchart
## Sistem Informasi Pengajuan Kebutuhan dan SPK SDM

---

## 1. Register dan Login

```mermaid
flowchart TD
    START([Start]) --> CHOICE{Pilih Aksi}
    CHOICE -->|Register| REG_FORM[Isi Form Registrasi\nnama, email, password]
    REG_FORM --> REG_VAL{Validasi Input}
    REG_VAL -->|Gagal| REG_ERR[Tampilkan Error] --> REG_FORM
    REG_VAL -->|Valid| EMAIL_CHECK{Email\nsudah ada?}
    EMAIL_CHECK -->|Ya| EMAIL_ERR[Email sudah terdaftar] --> REG_FORM
    EMAIL_CHECK -->|Tidak| CREATE_USER[Buat Akun\nRole: default/no-role]
    CREATE_USER --> WAIT_ADMIN[Menunggu Admin\nTetapkan Role & Divisi]
    WAIT_ADMIN --> LOGIN_PAGE[Redirect ke Login]

    CHOICE -->|Login| LOGIN_FORM[Isi Email & Password]
    LOGIN_FORM --> LOGIN_VAL{Validasi Kredensial}
    LOGIN_VAL -->|Gagal| LOGIN_ERR[Tampilkan Error] --> LOGIN_FORM
    LOGIN_VAL -->|Valid| ROLE_CHECK{Cek Role\nPengguna}
    ROLE_CHECK -->|Belum punya role| NO_ROLE[Tampilkan Pesan\nHubungi Admin]
    ROLE_CHECK -->|Punya role| REDIRECT{Redirect\nberdasarkan Role}
    REDIRECT -->|Admin| ADMIN_DASH[Admin Dashboard]
    REDIRECT -->|Requester| REQ_DASH[Requester Dashboard]
    REDIRECT -->|SDM| SDM_DASH[SDM Dashboard]
    REDIRECT -->|Finance| FIN_DASH[Finance Dashboard]
    REDIRECT -->|Pimpinan| PIM_DASH[Pimpinan Dashboard]
```

---

## 2. Pengajuan Kebutuhan SDM

```mermaid
flowchart TD
    START([Start]) --> AUTH{Authenticated\n& Requester?}
    AUTH -->|Tidak| LOGIN([Login])
    AUTH -->|Ya| FORM[Buka Form Pengajuan]
    FORM --> FILL[Isi: divisi, posisi, jumlah,\nalasan, jenis hubungan kerja,\nkualifikasi, kompetensi,\npengalaman, anggaran]
    FILL --> SAVE_DRAFT[Simpan sebagai Draft]
    SAVE_DRAFT --> REVIEW{Review\nPengajuan}
    REVIEW -->|Edit lagi| FILL
    REVIEW -->|Submit| SUBMIT_VAL{Validasi\nKelengkapan}
    SUBMIT_VAL -->|Tidak lengkap| ERR[Tampilkan Validasi Error] --> FILL
    SUBMIT_VAL -->|Lengkap| CHANGE_STATUS[Status: Submitted]
    CHANGE_STATUS --> NOTIF_SDM[Kirim Notifikasi\nke SDM]
    NOTIF_SDM --> LOG[Catat Audit Log]
    LOG --> END([End: Menunggu\nReview SDM])
```

---

## 3. Approval Berjenjang

```mermaid
flowchart TD
    START([Start: Request Submitted]) --> SDM_NOTIF[SDM Terima Notifikasi]
    SDM_NOTIF --> SDM_REVIEW[SDM Review Pengajuan]
    SDM_REVIEW --> SDM_DEC{Keputusan SDM}
    SDM_DEC -->|Revisi| SDM_REV[Status: Revision Required\nKirim ke Requester]
    SDM_REV --> REQUESTER_REVISE[Requester Revisi\ndan Submit Ulang] --> SDM_NOTIF
    SDM_DEC -->|Tolak| SDM_REJ[Status: Rejected\nNotif Requester] --> REJECTED_END([End: Ditolak])
    SDM_DEC -->|Setuju| SDM_APP[Catat Approval\nStatus: SDM Approved]

    SDM_APP --> FIN_NOTIF[Finance Terima Notifikasi]
    FIN_NOTIF --> FIN_REVIEW[Finance Review Anggaran]
    FIN_REVIEW --> FIN_DEC{Keputusan Finance}
    FIN_DEC -->|Revisi| FIN_REV[Status: Revision Required\nKirim ke Requester]
    FIN_REV --> REQUESTER_REVISE2[Requester Revisi\ndan Submit Ulang] --> SDM_NOTIF
    FIN_DEC -->|Tolak| FIN_REJ[Status: Rejected\nNotif Requester] --> REJECTED_END
    FIN_DEC -->|Setuju| FIN_APP[Catat Approval\nStatus: Finance Approved]

    FIN_APP --> PIM_NOTIF[Pimpinan Terima Notifikasi]
    PIM_NOTIF --> PIM_REVIEW[Pimpinan Review]
    PIM_REVIEW --> PIM_DEC{Keputusan Pimpinan}
    PIM_DEC -->|Tolak| PIM_REJ[Status: Rejected\nNotif Requester] --> REJECTED_END
    PIM_DEC -->|Setuju| PIM_APP[Catat Approval\nStatus: Fully Approved]

    PIM_APP --> SDM_CREATE_VAC[SDM Dapat Membuat Lowongan]
    SDM_CREATE_VAC --> APPROVED_END([End: Siap Rekrutmen])
```

---

## 4. Pembuatan Lowongan

```mermaid
flowchart TD
    START([Start]) --> CHECK{Pengajuan\nFully Approved?}
    CHECK -->|Tidak| DENY[Akses Ditolak] --> END([End])
    CHECK -->|Ya| FORM[Buka Form Lowongan]
    FORM --> FILL[Isi: judul, deskripsi,\nbatas pelamar, tanggal buka/tutup,\nlink ke request]
    FILL --> VAL{Validasi Input}
    VAL -->|Gagal| ERR[Tampilkan Error] --> FILL
    VAL -->|Valid| SAVE[Simpan Lowongan\nStatus: Open]
    SAVE --> CRITERIA_Q{Konfigurasi\nKriteria Sekarang?}
    CRITERIA_Q -->|Ya| CRITERIA_FLOW[Alur Pengaturan Kriteria]
    CRITERIA_Q -->|Nanti| LOG[Catat Audit Log]
    CRITERIA_FLOW --> LOG
    LOG --> END2([End: Lowongan Aktif])
```

---

## 5. Pengelolaan Kandidat

```mermaid
flowchart TD
    START([Start]) --> AUTH{SDM\nAuthenticated?}
    AUTH -->|Tidak| LOGIN([Login])
    AUTH -->|Ya| SELECT_VAC[Pilih Lowongan]
    SELECT_VAC --> ACTION{Aksi}
    ACTION -->|Tambah Kandidat| CAND_FORM[Isi Data Kandidat\nnama, kontak, pendidikan,\npengalaman, dll]
    CAND_FORM --> CAND_VAL{Validasi}
    CAND_VAL -->|Gagal| CAND_ERR[Error] --> CAND_FORM
    CAND_VAL -->|Valid| SAVE_CAND[Simpan Kandidat]
    SAVE_CAND --> DOC_Q{Upload\nDokumen?}
    DOC_Q -->|Ya| DOC_UPLOAD[Pilih File\nCV, Ijazah, dll]
    DOC_UPLOAD --> DOC_VAL{Validasi File\nMIME, ukuran}
    DOC_VAL -->|Gagal| DOC_ERR[Error] --> DOC_UPLOAD
    DOC_VAL -->|Valid| STORE[Simpan ke\nPrivate Storage]
    STORE --> META[Simpan Metadata\nke Database]
    META --> NEXT{Lanjut?}
    DOC_Q -->|Tidak| NEXT
    NEXT -->|Tambah lagi| ACTION
    NEXT -->|Selesai| LOG[Audit Log] --> END([End])

    ACTION -->|Edit Kandidat| EDIT[Form Edit] --> CAND_VAL
    ACTION -->|Hapus Kandidat| CONFIRM{Konfirmasi\nHapus?}
    CONFIRM -->|Tidak| ACTION
    CONFIRM -->|Ya| DELETE[Soft Delete Kandidat\n& Dokumen] --> LOG
```

---

## 6. Pengaturan Kriteria

```mermaid
flowchart TD
    START([Start]) --> SELECT_VAC[Pilih Lowongan]
    SELECT_VAC --> ADD_CRIT[Tambah Kriteria]
    ADD_CRIT --> CRIT_FORM[Isi: nama, tipe benefit/cost,\ndeskripsi, input type]
    CRIT_FORM --> CRIT_VAL{Validasi}
    CRIT_VAL -->|Gagal| CRIT_ERR[Error] --> CRIT_FORM
    CRIT_VAL -->|Valid| SAVE_CRIT[Simpan Kriteria]
    SAVE_CRIT --> SUB_Q{Tambah\nSubkriteria?}
    SUB_Q -->|Ya| SUB_FORM[Isi Subkriteria]
    SUB_FORM --> SAVE_SUB[Simpan Subkriteria] --> SUB_Q
    SUB_Q -->|Tidak| MORE_CRIT{Tambah\nKriteria Lagi?}
    MORE_CRIT -->|Ya| ADD_CRIT
    MORE_CRIT -->|Tidak| MIN_CHECK{Minimal\n2 Kriteria?}
    MIN_CHECK -->|Tidak| ADD_CRIT
    MIN_CHECK -->|Ya| ACTIVATE[Aktifkan Konfigurasi\nuntuk Lowongan Ini]
    ACTIVATE --> LOG[Audit Log] --> END([End])
```

---

## 7. Perhitungan AHP

```mermaid
flowchart TD
    START([Start]) --> LOAD_CRIT[Muat Daftar Kriteria\naktif untuk Lowongan]
    LOAD_CRIT --> MATRIX_INPUT[Tampilkan Matriks\nPerbandingan Berpasangan n x n]
    MATRIX_INPUT --> FILL[SDM Isi Nilai\nSkala 1/9 sampai 9]
    FILL --> RECIPROCAL[Auto-fill Nilai\nResiprokal]
    RECIPROCAL --> CALC_SUM[Hitung Jumlah\nSetiap Kolom]
    CALC_SUM --> NORMALIZE[Normalisasi Matriks:\nBagi tiap elemen\ndengan jumlah kolom]
    NORMALIZE --> EIGEN[Hitung Priority Vector\nrata-rata tiap baris]
    EIGEN --> LAMBDA[Hitung lambda max]
    LAMBDA --> CI[Hitung CI:\nCI = lambda_max - n / n - 1]
    CI --> CR[Hitung CR:\nCR = CI / RI]
    CR --> CR_CHECK{CR kurang dari\natau sama dengan 0.1?}
    CR_CHECK -->|Tidak| CR_ERR[Tampilkan Error:\nMatriks tidak konsisten\nMinta SDM isi ulang]
    CR_ERR --> MATRIX_INPUT
    CR_CHECK -->|Ya| SAVE_WEIGHTS[Simpan Bobot +\nVersi + CR ke DB]
    SAVE_WEIGHTS --> DISPLAY[Tampilkan Bobot\ndan Nilai CR]
    DISPLAY --> END([End: Siap TOPSIS])
```

---

## 8. Perhitungan TOPSIS

```mermaid
flowchart TD
    START([Start]) --> LOAD[Muat Data:\nKandidat, Skor, Bobot AHP]
    LOAD --> CHECK_DATA{Data\nlengkap?}
    CHECK_DATA -->|Tidak| ERR[Tampilkan Peringatan] --> END_ERR([End])
    CHECK_DATA -->|Ya| BUILD_MATRIX[Bangun Decision Matrix\nm kandidat x n kriteria]
    BUILD_MATRIX --> NORMALIZE[Normalisasi Matrix:\nrij = xij dibagi akar dari sigma xij kuadrat]
    NORMALIZE --> WEIGHT[Terapkan Bobot:\nvij = wj x rij]
    WEIGHT --> IDEAL[Hitung Solusi Ideal:\nA+ = max benefit min cost\nA- = min benefit max cost]
    IDEAL --> DIST_PLUS[Hitung Jarak ke A+:\nD+i = akar dari sigma vij-vj+ kuadrat]
    DIST_PLUS --> DIST_MINUS[Hitung Jarak ke A-:\nD-i = akar dari sigma vij-vj- kuadrat]
    DIST_MINUS --> PREF[Hitung Preference Score:\nCi = D-i dibagi D+i + D-i]
    PREF --> RANK[Urutkan Kandidat\nberdasarkan Ci DESC]
    RANK --> SAVE[Simpan Hasil ke\ntopsis_results\ndengan versi snapshot]
    SAVE --> DISPLAY[Tampilkan Peringkat,\nSkor, Detail Perhitungan]
    DISPLAY --> END([End])
```

---

## 9. Penampilan Hasil Perangkingan

```mermaid
flowchart TD
    START([Start]) --> AUTH{SDM\nAuthenticated?}
    AUTH -->|Tidak| LOGIN([Login])
    AUTH -->|Ya| SELECT[Pilih Lowongan\ndengan Hasil Seleksi]
    SELECT --> LOAD[Muat Data dari\ntopsis_results]
    LOAD --> DISPLAY[Tampilkan:\n1. Tabel Peringkat + Skor\n2. Detail Perhitungan\n3. Chart Perbandingan]
    DISPLAY --> ACTION{Aksi}
    ACTION -->|Export PDF| PDF[Generate PDF\nmenggunakan DomPDF]
    PDF --> DOWNLOAD[Download File]
    ACTION -->|Export Excel| EXCEL[Generate Excel\nmenggunakan Laravel Excel]
    EXCEL --> DOWNLOAD
    ACTION -->|Lihat Detail| DETAIL[Tampilkan:\nNormalized Matrix\nWeighted Matrix\nIdeal Solution\nDistance Values]
    DETAIL --> ACTION
    ACTION -->|Selesai| END([End])
    DOWNLOAD --> ACTION
```
