<?php
session_start();
if(empty($_SESSION["admin"])){header("Location: login.php?pesan=Silakan login terlebih dahulu");exit;}
require_once "koneksi.php";
$id=(int)($_GET["id"] ?? 0);
$stmt=$conn->prepare("SELECT * FROM tugas WHERE id=?");$stmt->bind_param("i",$id);$stmt->execute();$data=$stmt->get_result()->fetch_assoc();
if(!$data){header("Location: index.php?pesan=Tugas tidak ditemukan");exit;}
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Edit Tugas</title><link rel="stylesheet" href="css/style.css"></head><body>
<header><h1>Catatan Tugas Kuliah</h1><p>Website pencatatan tugas, tenggat, dan status pengerjaan mahasiswa</p><nav><a href="index.php">Daftar Tugas</a><a href="tambah.php">Tambah Tugas</a><a href="logout.php">Logout</a></nav></header>
<main><h2>Edit Tugas</h2>
<form action="update.php" method="POST">
<input type="hidden" name="id" value="<?= (int)$data["id"] ?>">
<label for="judul">Judul tugas</label><br><input id="judul" name="judul" maxlength="150" required value="<?= htmlspecialchars($data["judul"],ENT_QUOTES,"UTF-8") ?>"><br><br>
<label for="mata_kuliah">Mata kuliah</label><br><input id="mata_kuliah" name="mata_kuliah" maxlength="120" required value="<?= htmlspecialchars($data["mata_kuliah"],ENT_QUOTES,"UTF-8") ?>"><br><br>
<label for="tenggat">Tenggat</label><br><input type="date" id="tenggat" name="tenggat" required value="<?= htmlspecialchars($data["tenggat"],ENT_QUOTES,"UTF-8") ?>"><br><br>
<label for="status">Status</label><br><select id="status" name="status"><option value="Belum" <?= $data["status"]==="Belum"?"selected":"" ?>>Belum</option><option value="Selesai" <?= $data["status"]==="Selesai"?"selected":"" ?>>Selesai</option></select><br><br>
<button type="submit">Simpan Perubahan</button></form></main>
<footer><p>&copy; 2026 Catatan Tugas Kuliah - Tugas Akhir Komputer dan Pemrograman</p></footer></body></html>
<?php $stmt->close();$conn->close(); ?>
