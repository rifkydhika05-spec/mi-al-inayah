# Catatan pengujian

Lingkungan awal: Windows, XAMPP PHP 8.0.30, Laravel 9.52.23. MySQL XAMPP tidak aktif. Migrasi dan HTTP awal dijalankan dengan SQLite lokal; pengujian otomatis menggunakan SQLite in-memory.

| Skenario | Status | Bukti / batas |
| --- | --- | --- |
| Instalasi dependensi PHP 8.0 | PASS | `composer check-platform-reqs` lulus |
| Migrasi SQLite | PASS | 7 migrasi selesai, termasuk skema sekolah, media, dan organisasi |
| Beranda HTTP | PASS | Browser menampilkan beranda dari database kosong |
| MySQL XAMPP dan migrasi database baru | BLOCKED | Server MySQL lokal belum berjalan |
| ERD final dan relasi persis | BLOCKED | PDF ERD FINAL tidak tersedia |
| SMTP reset password | BLOCKED | SMTP resmi belum disediakan |
| Rute publik dan 404 | PASS | Pengujian fitur memeriksa 15 rute publik dan 404 |
| Draf/terbit, XSS, RBAC, lockout, privasi siswa, bentrok jadwal, pesan kontak, sinkron PPDB, hirarki organisasi | PASS | PHPUnit: 14 tes, 76 assertions; menggunakan SQLite in-memory |
| Halaman admin | PASS | Pengujian fitur merender 9 rute admin sebagai Administrator |
| Layout 320/768/1440 px | PASS | Browser Playwright membuka beranda, visi-misi, PPDB dan login pada tiga viewport; tidak ada overflow horizontal |
| Referensi visual Project P3L | PARTIAL | Beranda, profil, login, dashboard dan tema global disesuaikan; perbandingan detail semua 64 halaman belum lengkap |
| Upload PNG dan tolak PHP | PASS | Tes fitur mengunggah PNG utama dan tambahan, merender galeri foto, serta menolak file PHP; uji batas 5 MB masih pending |
| Apache XAMPP | BLOCKED | Apache lokal belum berjalan; uji HTTP dilakukan melalui `artisan serve` |
| Audit dependensi | FAIL | Composer melaporkan 20 advisori pada 7 paket, termasuk Laravel 9 dan Symfony 6; stack PHP 8.0 perlu upgrade sebelum produksi |

Rute publik yang harus diperiksa: `/`, `/profil`, `/profil/visi-misi`, `/program`, `/informasi`, `/berita`, `/pengumuman`, `/agenda`, `/galeri`, `/ppdb`, `/kontak`, `/guru`, `/prestasi`, `/fasilitas`, `/siswa`, `/ekstrakurikuler`, `/struktur-organisasi`, `/jadwal`, serta rute tidak dikenal (404).
