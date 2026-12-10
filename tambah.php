<?php
session_start();
if (empty($_SESSION["admin"])) { header("Location: login.php?pesan=Silakan login terlebih dahulu"); exit; }
?>
<!DOCTYPE html><html lang="id"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Tambah Tugas - Catatan Tugas Kuliah</title><link rel="stylesheet" href="css/style.css"></head><body>
<header><h1>Catatan Tugas Kuliah</h1><p>Website pencatatan tugas, tenggat, dan status pengerjaan mahasiswa</p>
<nav><a href="index.php">Daftar Tugas</a><a href="tambah.php">Tambah Tugas</a><a href="logout.php">Logout</a></nav></header>
<main><h2>Tambah Tugas</h2>
<?php if(isset($_GET["error"])): ?><p class="error"><?= htmlspecialchars($_GET["error"], ENT_QUOTES, "UTF-8") ?></p><?php endif; ?>
<form id="form-tambah" action="simpan.php" method="POST">
<label for="judul">Judul tugas</label><br><input type="text" id="judul" name="judul" maxlength="150" required><br><br>
<label for="mata_kuliah">Mata kuliah</label><br><input type="text" id="mata_kuliah" name="mata_kuliah" maxlength="120" required><br><br>
<label for="tenggat">Tenggat</label><br><input type="date" id="tenggat" name="tenggat" required><br><br>
<label for="status">Status</label><br><select id="status" name="status"><option value="Belum">Belum</option><option value="Selesai">Selesai</option></select><br><br>
<button type="submit">Simpan Tugas</button>
</form></main>
<footer><p>&copy; 2026 Catatan Tugas Kuliah - Tugas Akhir Komputer dan Pemrograman</p></footer>
<script src="js/script.js"></script></body></html>
