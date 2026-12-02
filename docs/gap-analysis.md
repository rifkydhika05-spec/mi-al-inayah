# Audit dan gap implementasi

## Kondisi awal, 23 November 2026

- Folder proyek berisi prototipe PHP native: satu front controller `public/index.php`, helper PDO `app/bootstrap.php`, skema `sql/schema.sql`, CSS, dan setup admin CLI. Skema awal memiliki `users`, `settings`, `content`, `students`, `messages`, `activity_logs`.
- Fitur awal: halaman generik, CRUD konten 14 kelompok, siswa internal/publik sakelar, pesan kontak, login dua peran, upload gambar. Bagian profil, jadwal, struktur, galeri dan PPDB masih generik.
- XAMPP menyediakan PHP 8.0.30, Composer tersedia. MySQL lokal tidak berjalan pada audit, sehingga isi database lama tidak dapat diperiksa atau dibackup. Tidak ada operasi destruktif pada database lama.
- PRD dan Project P3L.pdf tersedia. ERD FINAL.pdf dan activity diagram.pdf yang dirujuk PRD tidak ditemukan di lokasi referensi. Pemetaan ERD tidak bisa dinyatakan final.

## Gap terhadap PRD

| Area | Status implementasi Laravel | Gap tersisa |
| --- | --- | --- |
| Basis data | Migrasi terpisah untuk database baru; konten, kelas, siswa, jadwal, pesan, pengaturan, audit | Struktur ERD final belum dapat diverifikasi; migrasi data lama belum dibuat |
| Autentikasi | Login/logout, hash, lock 5 gagal/15 menit, dua peran, reset melalui broker bila mailer riil | Uji kirim SMTP dan invalidasi semua sesi lama belum dilakukan |
| Publik | Beranda, profil, program, informasi, guru, prestasi, fasilitas, siswa, jadwal, galeri, PPDB, kontak, 404 | Visual hanya terinspirasi referensi PDF, belum perbandingan per halaman; konten faktual menunggu sekolah |
| Konten admin | CRUD generik draf/terbit/jadwal/arsip, pencarian, pagination, unggah gambar/PDF; foto jamak galeri/fasilitas | Preview privat, rich text, kategori khusus per modul, publikasi otomatis, media library terpisah belum ada |
| Akademik | Kelas/siswa CRUD, jadwal tambah/hapus dan validasi bentrok, direktori siswa privat default | Relasi guru ke jadwal/ekskul, edit jadwal, impor CSV, agregat siswa yang disetujui belum lengkap |
| Organisasi | Relasi parent-child, bagan bertingkat, validasi siklus | Belum diverifikasi dengan ERD final dan data struktur resmi |
| Keamanan | Laravel CSRF, autentikasi, RBAC, escaping Blade, validasi unggahan, honeypot dan throttle | Audit keamanan produksi, backup terjadwal, hardening Apache dan uji file upload nyata belum selesai |
| Operasional | README, migrasi, dokumen QA | Manual bergambar PDF, screenshot pembanding, uji XAMPP MySQL dan staging belum selesai |

## Urutan lanjutan

1. Dapatkan ERD FINAL dan activity diagram, verifikasi kolom/relasi, lalu buat migrasi korektif tanpa menyentuh database lama.
2. Aktifkan MySQL staging, backup skema lama, migrasikan database baru dan uji perbandingan data.
3. Lengkapi modul spesifik: media library yang dapat dipakai ulang, jadwal dengan referensi guru, profil dan PPDB terstruktur.
4. Jalankan QA browser desktop/mobile dan UAT bersama sekolah menggunakan konten resmi.
