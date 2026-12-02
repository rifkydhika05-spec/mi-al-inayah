# Website MI Al-Inayah Jakarta Timur (Laravel)

Website publik dan panel pengelola berbasis Laravel 9, kompatibel dengan PHP 8.0.30 XAMPP. Konten sekolah kosong secara sengaja sampai dimasukkan dan disahkan oleh sekolah. Implementasi ini berjalan di lingkungan pengembangan; lihat [catatan pengujian](docs/testing.md) dan [gap](docs/gap-analysis.md) sebelum dipakai untuk staging.

Tampilan publik dan admin mengikuti warna, hierarki, serta layout `Project P3L.pdf`. Foto dan logo dari PDF tidak disalin; slotnya dapat diisi dari panel pengelola. Lihat [panduan admin](docs/manual-admin.md) untuk lokasi unggah masing-masing aset.

**Catatan keamanan:** Laravel 9/PHP 8.0 sudah tua. Audit Composer saat implementasi menemukan 20 advisori pada 7 paket. Upgrade PHP dan Laravel serta audit ulang sebelum deployment produksi.

## Menjalankan di XAMPP

1. Gunakan PHP 8.0.30 atau lebih baru, ekstensi `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, dan Composer.
2. Jalankan `composer install` di folder proyek.
3. Salin `.env.example` menjadi `.env`. Atur `DB_DATABASE=mi_al_inayah_v2`, user dan password MySQL sesuai lingkungan. Jangan gunakan database lama `mi_al_inayah`; jangan menaruh `.env` di document root.
4. Buat database kosong `mi_al_inayah_v2` dengan `utf8mb4`. Nyalakan Apache dan MySQL.
5. Jalankan `C:\xampp\php\php.exe artisan key:generate`, `C:\xampp\php\php.exe artisan migrate`, dan `C:\xampp\php\php.exe artisan storage:link`.
6. Buat administrator pertama dengan `C:\xampp\php\php.exe artisan school:create-admin`. Perintah meminta nama akun, email dan password secara interaktif tanpa menulis password di source atau command history.
7. Buka `http://localhost/mi-al-inayah/public/`; panel di `/mi-al-inayah/public/admin/login`. Pastikan Apache mengizinkan `.htaccess` (`AllowOverride All`). Untuk produksi, arahkan document root langsung ke `public/`.

Untuk uji tanpa MySQL, gunakan `DB_CONNECTION=sqlite` dan `DB_DATABASE` path absolut ke file SQLite, lalu jalankan migrasi. Konfigurasi lokal saat pengembangan memakai cara ini karena MySQL XAMPP tidak aktif saat audit.

Periksa koneksi database aktif dan daftar akun tanpa menampilkan password hash dengan `C:\xampp\php\php.exe artisan school:inspect-users`. Bila belum ada Administrator, jalankan `school:create-admin` pada terminal interaktif. Kata sandi minimal 12 karakter berisi huruf dan angka, diketik dua kali secara tersembunyi. Jangan kirim kata sandi lewat chat atau menaruhnya sebagai argumen command.

## Pengelolaan konten

Administrator dapat membuat Editor, mengubah pengaturan, status PPDB, dan visibilitas siswa. Editor dapat mengelola konten, kelas, siswa internal, jadwal, dan pesan. Semua konten baru berstatus draf. Status `published` ditampilkan jika `publish_at` kosong atau sudah lewat. `scheduled` selalu tersembunyi sampai diubah menjadi `published`; otomatisasi penerbitan belum tersedia.

Halaman PPDB hanya menyajikan informasi dan tautan eksternal resmi. Direktori identitas siswa hanya muncul jika Administrator mengaktifkan kedua kontrol persetujuan dan publikasi; secara bawaan keduanya mati. Jangan mengaktifkannya tanpa dokumentasi kebijakan dan persetujuan yang sah.

## Pengujian

Jalankan `C:\xampp\php\php.exe vendor\phpunit\phpunit\phpunit tests\Feature\SchoolWebsiteTest.php`. Basis data uji menggunakan SQLite in-memory. Lihat [matriks QA](docs/testing.md) untuk hasil dan batasnya.

## Deploy dan backup

Gunakan `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` domain resmi, HTTPS, cookie secure, dan SMTP resmi bila reset email dibutuhkan. Pastikan `storage/` dan `bootstrap/cache/` dapat ditulis web server. Simpan backup database dan `storage/app/public/` bersama-sama, di lokasi aman dengan akses terbatas. Uji restore pada staging sebelum mengganti situs produksi.

Kode prototipe PHP lama tetap tersedia sebagai referensi di `app/bootstrap.php`, `sql/schema.sql`, `setup-admin.php`, dan `public/assets/style.css`; entry point aktif sekarang adalah Laravel `public/index.php`. Jangan menjalankan setup admin prototipe pada database baru.
