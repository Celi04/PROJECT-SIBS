# TODO: Upgrade Sistem Informasi Bimbingan Skripsi

## 1. Upgrade Form Pendaftaran Skripsi
- [ ] Tambahkan kolom baru: email mahasiswa, nomor telepon, kategori skripsi, tingkat kesulitan
- [ ] Perbaiki tampilan UI: animasi transisi, layout lebih responsif, validasi real-time
- [ ] Tambahkan fitur auto-save draft untuk efisiensi
- [ ] Update validasi di ThesisStoreRequest.php untuk kolom baru

## 2. Hapus Fitur Pesan
- [ ] Hapus file MessageController.php
- [ ] Hapus file Message.php (model)
- [ ] Hapus views messages/index.blade.php dan show.blade.php
- [ ] Hapus migration create_messages_table.php
- [ ] Rollback migration untuk hapus tabel messages dari database
- [ ] Update routes/web.php: hapus route messages
- [ ] Update sidebar.blade.php: hapus link pesan jika ada

## 3. Sesuaikan dengan Rumusan Masalah
- [ ] Integrasikan form dengan guidance scheduling: otomatis buat jadwal awal setelah pendaftaran
- [ ] Pastikan data aktivitas bimbingan terstruktur dengan log otomatis
- [ ] Tambahkan notifikasi email untuk mahasiswa dan dosen setelah pendaftaran

## 4. Testing dan Verifikasi
- [ ] Test form pendaftaran baru dengan data dummy
- [ ] Verifikasi integrasi dengan guidance dan aktivitas bimbingan
- [ ] Jalankan aplikasi dan pastikan tidak ada error
- [ ] Update dokumentasi jika diperlukan
