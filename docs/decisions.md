# Keputusan implementasi

1. **Tech stack:** PRD mengunci PHP native, tetapi permintaan pengguna yang lebih baru secara eksplisit meminta Laravel. Implementasi menggunakan Laravel 9 karena XAMPP memakai PHP 8.0.30. Perubahan arsitektur ini dilakukan tanpa menghapus skema/database lama.
2. **Identitas:** nama dasar memakai MI Al-Inayah Jakarta Timur sesuai PRD. Identitas lain seperti Kalisari, alamat, NSM/NPSN, logo, nama guru, statistik, serta jadwal tidak diambil dari desain karena belum disahkan.
3. **Privasi siswa:** identitas siswa tidak di-query pada halaman publik saat dua sakelar pengaturan belum aktif. Administrator bertanggung jawab memverifikasi dokumen kebijakan dan persetujuan sebelum mengaktifkan keduanya.
4. **PPDB:** hanya informasi, brosur PDF, dan tautan resmi eksternal. Tidak ada formulir pendaftaran internal.
5. **Unggahan:** gambar JPG/PNG/WebP maksimal 5 MB dan PDF maksimal 10 MB, disimpan dengan nama acak oleh Laravel. Fitur media library/thumbnail lanjutan menunggu fase berikutnya.
6. **ERD:** ERD FINAL.pdf tidak tersedia saat implementasi. Migrasi Laravel adalah skema sementara untuk aplikasi baru, bukan klaim kesesuaian dengan ERD final. Tidak ada DROP database lama.
7. **Reset password:** hanya pengiriman saat mailer dikonfigurasi selain `log` atau `array`; saat SMTP tidak tersedia, halaman menjelaskan reset email belum tersedia.
8. **Penerbitan terjadwal:** data `scheduled` tetap tidak publik. Editor perlu mengubahnya ke `published`; belum ada cron otomatis. Ini menghindari publikasi prematur.
