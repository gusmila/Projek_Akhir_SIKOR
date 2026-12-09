# Tugas Anggota 3 — Financial Transaction

> Update status checklist ini setiap selesai satu tugas. Referensi umum: docs/TEAM.md, docs/ROADMAP.md, docs/DATABASE.md, docs/PRD.md (aturan bisnis no.1–11), docs/TESTING.md.
> Prasyarat terpenuhi per 2026-11-23: Fase 5 (auth) dan Fase 6 (master data/kategori) selesai dan test regresinya lulus. Anggota 3 dapat mulai Fase 7.

## Ringkasan Peran
- Fase 7 — Financial Transactions (✅ selesai 2026-12-08)
- Modul: CRUD pemasukan, CRUD pengeluaran, perhitungan saldo, bukti transaksi, pembatalan, riwayat

## Fase 7 — Financial Transactions ✅

### Controller & Service
- [x] `app/Http/Controllers/IncomeController.php` — index (filter tanggal/kategori/cari), create, store, show, edit, update, destroy
- [x] `app/Http/Controllers/ExpenseController.php` — pola sama untuk pengeluaran
- [x] `app/Services/TransactionService.php` — create/update/cancel memakai `DB::transaction()`
- [x] Nomor transaksi: panggil `TransactionNumberService::generate()` DI DALAM DB transaction + `lockForUpdate()` pada query hitungan (lihat komentar di file service)
- [x] Perhitungan saldo: query agregat `SUM(amount) WHERE status='active'` — jangan simpan saldo

### Validasi (Form Request)
- [x] `StoreTransactionRequest.php` + `UpdateTransactionRequest.php`:
- [x] Nominal > 0 (T-T03)
- [x] Kategori harus sesuai jenis transaksi: income→kategori income, expense→kategori expense (T-T04)
- [x] Pengeluaran tidak boleh membuat saldo negatif — cek di service, bukan di Form Request (T-T05)
- [x] Tanggal tidak boleh masa depan (opsional, sesuaikan PRD)

### Upload Bukti
- [x] Validasi: maks 2 MB, format jpg/png/webp/pdf
- [x] Simpan disk `public` (folder `transactions/`), nama file acak
- [x] Simpan path di `proof_path`, tampil di detail transaksi
- [x] Hapus file fisik saat transaksi dihapus secara nyata

### Mekanisme Pembatalan (BUKAN delete)
- [x] Tombol batal → status `cancelled` + `cancelled_at` + log `cancelled`
- [x] Transaksi cancelled otomatis keluar dari perhitungan saldo (status filter)
- [x] Konfirmasi modal sebelum batal (Anggota 4 membantu tampilannya)

### Riwayat & Audit
- [x] Setiap create/update/cancel menulis `transaction_logs` (action, old_data, new_data, user_id)
- [x] Detail transaksi menampilkan riwayat perubahan
- [x] Search & filter tanggal + kategori di halaman index

### Pengujian (docs/TESTING.md)
- [x] T-T01 tambah pemasukan valid
- [x] T-T02 tambah pengeluaran valid
- [x] T-T03 nominal ≤ 0 ditolak
- [x] T-T04 kategori salah jenis ditolak
- [x] T-T05 pengeluaran > saldo ditolak
- [x] T-T06 edit transaksi + log updated
- [x] T-T07 batal transaksi → saldo kembali
- [x] T-T08 saldo = income − expense (aktif) — cocokkan dengan query manual
- [x] T-T09 upload bukti melebihi batas ditolak

### Catatan Implementasi (2026-12-08)
- Route transaksi bersifat per jenis: `/transactions/income/*` dan `/transactions/expense/*` dengan nama route `income.*` / `expense.*`. Detail/ubah/hapus/batal memakai `{transaction}` yang divalidasi agar tidak bisa diakses lewat jenis yang salah (404).
- `IncomeController` dan `ExpenseController` mewarisi seluruh aksi CRUD dari `TransactionController` (abstract) agar logika saldo, nomor, bukti, dan audit hanya ditulis sekali.
- Hapus permanen hanya diizinkan untuk transaksi berstatus `cancelled`; transaksi aktif harus dibatalkan lebih dulu agar riwayat keuangan tetap terjaga. File bukti fisik ikut dihapus.
- Ganti bukti saat edit akan menghapus file lama setelah commit berhasil; file baru dibersihkan jika DB transaction gagal.
- Activity log global modul `transaction` juga ditulis untuk aksi created/updated/cancelled/deleted.
- Nomor transaksi tetap unik setelah hapus permanen: karena `TransactionNumberService::generate()` berbasis hitungan baris, service menaikkan nomor ke urutan tertinggi + 1 bila terdeteksi bentrok akibat nomor yang bolong. Service milik Anggota 1 tidak diubah.
- 20 test modul lulus (121 assertions) dan regresi penuh 79 test lulus. Navigasi sidebar untuk transaksi belum ditambahkan karena layout dipegang Anggota 4; halaman dapat diakses lewat URL route atau setelah tautan sidebar ditambahkan.

**Branch:** `feature/transaction-management` (buat dari `develop`)
**File tanggung jawab:**
```
app/Http/Controllers/IncomeController.php, ExpenseController.php
app/Http/Requests/*Transaction*
app/Services/TransactionService.php
resources/views/transactions/*
```
File yang dipegang anggota lain (jangan diubah tanpa koordinasi): `app/Services/TransactionNumberService.php` (Anggota 1), view layout/komponen (Anggota 4).

## Git
- Branch dari `develop`: `git checkout -b feature/transaction-management`
- Commit prefix: `feat:`, `test:`, `fix:`
- PR ke `develop` → review Anggota 2 → merge
- Update docs/ROADMAP.md (status fase + Riwayat Progres) setiap sesi kerja
