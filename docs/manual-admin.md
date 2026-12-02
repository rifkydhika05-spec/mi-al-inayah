# Panduan singkat pengelola

1. Periksa akun dengan `php artisan school:inspect-users`. Jika Administrator aktif belum ada, buat lewat `php artisan school:create-admin` setelah migrasi. Perintah meminta password kuat dua kali secara tersembunyi. Masuk di `/admin/login` memakai username/email dan kata sandi yang dibuat sendiri.
2. Gunakan menu konten untuk membuat draf. Judul wajib. Konten baru tidak muncul publik sampai status diubah menjadi **Terbit**. Gambar maksimal 5 MB, PDF 10 MB.
   Pada modul Galeri dan Fasilitas, simpan item terlebih dahulu lalu buka **Ubah** untuk mengunggah beberapa foto tambahan. Pada Struktur Organisasi, pilih jabatan atasan untuk membentuk hirarki.
   Untuk mengisi desain beranda: unggah foto latar pada modul **Banner** dan terbitkan; unggah foto kegiatan pada modul **Profil Sekolah**; unggah foto seragam di **Panduan Seragam**. Logo diunggah lewat **Pengaturan Website**. Semua area foto menampilkan placeholder sampai unggahan tersedia.
3. Atur status PPDB dan tahun ajaran di **Pengaturan Website**. Informasi rinci/brosur dibuat di modul **Informasi PPDB**. Cek halaman publik setelah menyimpan.
4. Tambah rombel di **Kelas** sebelum mengisi **Data Siswa** atau **Jadwal Pelajaran**. Jadwal pada kelas dan hari yang sama tidak boleh bertumpuk.
5. Identitas siswa internal hanya terlihat di panel. Publikasi nama harus didahului dokumentasi kebijakan dan persetujuan; isi referensi dokumen lalu aktifkan kedua kontrol pada pengaturan.
6. Pesan kontak baru ada di **Pesan Masuk**. Tandai **Dibaca** atau **Dibalas** setelah ditindaklanjuti.
7. Administrator dapat menambah Editor, mengubah role, menonaktifkan akun, dan mengatur ulang password pengguna melalui **Pengguna**. Akun admin aktif terakhir tidak dapat diturunkan atau dinonaktifkan.
8. Jika SMTP belum tersedia, reset email tidak terkirim. Administrator dapat memberi password baru melalui menu Pengguna. Backup database dan folder unggahan sebelum operasi pemulihan.
