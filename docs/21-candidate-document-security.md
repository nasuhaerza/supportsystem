# Candidate Document Security
## SPK SDM — Increment 3

---

## Arsitektur Penyimpanan

Dokumen kandidat disimpan di **private disk** (`storage/app/private/`), di luar `public/` directory.

### Struktur Path
```
candidates/{candidate_id}/profile/{uuid}.{ext}          ← dokumen profil
candidates/{candidate_id}/applications/{app_id}/{uuid}.{ext}  ← dokumen per lamaran
```

- Nama penyimpanan: UUID v4 + ekstensi (tidak bisa ditebak)
- Nama asli file (`file_name`) disimpan di database, terpisah dari path
- MIME type disimpan untuk response header saat download

## Validasi Upload

`DocumentService::validate()` memeriksa:

1. **Ukuran**: maks 5 MB
2. **Ekstensi**: pdf, doc, docx, jpg, jpeg, png (whitelist)
3. **MIME type aktual**: diverifikasi via `finfo` (bukan hanya ekstensi) — mencegah file `.exe` berganti nama `.pdf`

Livewire layer juga memvalidasi `max:5120` (5MB) sebelum sampai ke service.

## Download Aman

```
GET /documents/{document}/download
```

- Route dilindungi `auth` + `verified` middleware
- `DocumentController` memanggil `Gate::authorize('downloadDocument', $document)` — hanya role `sdm` dan `admin`
- **IDOR protection**: policy memvalidasi role user; ID dokumen tidak bisa ditebak untuk akses tanpa otorisasi
- Setiap download dicatat di `audit_logs` (actor, entity, timestamp)
- Response via `Storage::download()` — streaming, bukan public URL

## Penggantian Dokumen (Replace)

`DocumentService::replace()`:
1. Validasi file baru
2. Simpan file baru ke path UUID baru
3. Update record DB (nama, path, size, mime, uploader, waktu)
4. **Baru setelah itu** hapus file lama
5. Jika DB gagal → file baru dihapus (tidak ada file yatim)

## Penghapusan

`DocumentService::delete()`:
- Transaction: delete record, lalu hapus file
- Jika file physical gagal dihapus, record sudah ter-commit (file orphan akan dibersihkan manual)

## Upload Failure Safety

`DocumentService::upload()`:
1. File ditulis ke storage dulu
2. DB insert dalam transaction
3. Jika DB gagal → file fisik dihapus otomatis (rollback file)

## Yang TIDAK Dilakukan

- ❌ Tidak menyimpan dokumen di `public/` disk
- ❌ Tidak generate URL publik ke file
- ❌ Tidak mengizinkan download tanpa auth (route + policy + gate)
- ❌ Tidak menyimpan isi file ke audit log (hanya metadata)
- ❌ Finance/Pimpinan/Requester tidak bisa download dokumen kandidat

## Testing

`tests/Feature/Recruitment/CandidateDocumentTest.php` — 7 test:
- Upload valid ✅ (file tersimpan di private disk)
- Ekstensi invalid ditolak ✅
- Ukuran > 5MB ditolak ✅
- Finance tidak bisa download ✅
- Replace dokumen bekerja ✅ (file lama terhapus, baru ada)
- Delete dokumen ✅ (record + file)
- Path tidak public ✅
