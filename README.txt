CATATAN TUGAS KULIAH - PHP & MYSQL

CARA MENJALANKAN:
1. Ekstrak ZIP.
2. Pindahkan folder catatan-tugas-kuliah ke C:\laragon\www\
3. Buka Laragon dan klik Start All.
4. Buka http://localhost/phpmyadmin
5. Pilih menu SQL, buka database.sql, salin seluruh isi, tempel, lalu klik Go.
6. Buka http://localhost/catatan-tugas-kuliah/
7. Halaman daftar tugas akan menampilkan tiga contoh data.

LOGIN ADMIN:
Username: admin
Password: admin123

FITUR:
- Melihat daftar tugas.
- Mencari tugas berdasarkan judul atau mata kuliah.
- Filter status Belum/Selesai.
- Login admin.
- Menambah tugas.
- Mengedit tugas.
- Menghapus tugas.
- Menyimpan data ke MySQL.

CATATAN:
- Tambah, edit, dan hapus hanya dapat dilakukan setelah login.
- Pengaturan koneksi default: host localhost, username root, password kosong.
- Jika pengaturan MySQL berbeda, ubah di koneksi.php.
- Halaman utama diubah menjadi index.php agar daftar tugas dapat diambil dari database.
- Potongan tambah.html yang dikirim belum lengkap; form dilengkapi mengikuti tiga kolom yang terlihat (judul, mata kuliah, tenggat), lalu ditambahkan pilihan status dan tombol simpan.
- Akun login di atas adalah akun demo untuk tugas lokal, bukan sistem autentikasi untuk website publik.
