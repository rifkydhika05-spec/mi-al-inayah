# Pemetaan skema sementara

ERD FINAL.pdf belum tersedia pada audit. PRD menyebut 16 entitas, tetapi nama kolom, tipe, kardinalitas, dan FK persis tidak dapat diverifikasi. Jangan menganggap tabel Laravel di bawah sebagai transkripsi ERD final.

| Tabel Laravel | Asal prototipe | Kegunaan / relasi saat ini |
| --- | --- | --- |
| `users` | `users` | Pengguna; role, active, lockout tambahan |
| `school_settings` | `settings` | Pengaturan profil dan privasi |
| `contents` | `content` | Profil, visi, program, guru, prestasi, fasilitas, ekskul, struktur, berita, pengumuman, agenda, galeri, PPDB dan banner sebagai modul; `created_by` ke users |
| `content_media` | belum ada | Foto jamak galeri/fasilitas; FK ke contents. `contents.parent_id` membentuk hirarki organisasi |
| `school_classes` | belum ada | Rombel dan tingkat |
| `students` | `students` | Nama, gender, nomor internal; FK ke school_classes |
| `schedules` | belum ada | FK kelas; validasi anti bentrok per kelas/hari |
| `contact_messages` | `messages` | Pesan kontak dan status |
| `activity_logs` | `activity_logs` | Jejak aksi, FK pengguna nullable |
| `password_resets` | belum ada | Token reset bawaan Laravel |

Baseline PRD menyebut PENGGUNA, PENGATURAN_PROFIL, GALERI_ALBUM, GALERI_MEDIA, PESAN_KONTAK, FASILITAS, BERITA_PENGUMUMAN, PPDB, AGENDA, JABATAN_STRUKTUR, GURU, KELAS, SISWA, PRESTASI, EKSTRAKURIKULER, JADWAL_PELAJARAN. Pada implementasi saat ini banyak entitas konten masih digabung dalam `contents`; pecah atau petakan hanya setelah ERD tersedia dan perubahan skema disetujui. Migrasi ini dirancang untuk database baru `mi_al_inayah_v2`.
