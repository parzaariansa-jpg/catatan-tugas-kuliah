<?php
session_start();
require_once "koneksi.php";
$result = $conn->query("SELECT * FROM tugas ORDER BY tenggat ASC, id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Catatan Tugas Kuliah</title><link rel="stylesheet" href="css/style.css">
</head>
<body>
<header>
  <h1>Catatan Tugas Kuliah</h1>
  <p>Website pencatatan tugas, tenggat, dan status pengerjaan mahasiswa</p>
  <nav>
    <a href="index.php">Daftar Tugas</a>
    <a href="tambah.php">Tambah Tugas</a>
    <?php if (!empty($_SESSION["admin"])): ?>
      <a href="logout.php">Logout (Admin)</a>
    <?php else: ?>
      <a href="login.php">Login</a>
    <?php endif; ?>
  </nav>
</header>
<main>
  <h2>Daftar Tugas</h2>
  <?php if (isset($_GET["pesan"])): ?>
    <p class="info"><?= htmlspecialchars($_GET["pesan"], ENT_QUOTES, "UTF-8") ?></p>
  <?php endif; ?>
  <form id="form-cari" class="filter-form">
    <input type="text" id="cari" placeholder="Cari judul atau mata kuliah">
    <select id="filter-status">
      <option value="">Semua status</option>
      <option value="belum">Belum selesai</option>
      <option value="selesai">Selesai</option>
    </select>
    <button type="submit">Cari</button>
  </form>
  <div class="table-wrap">
  <table id="tabel-tugas">
    <thead><tr><th>No</th><th>Judul</th><th>Mata Kuliah</th><th>Tenggat</th><th>Status</th><th>Aksi</th></tr></thead>
    <tbody>
    <?php if ($result && $result->num_rows > 0): $no=1; while($row=$result->fetch_assoc()): ?>
      <tr>
        <td><?= $no++ ?></td>
        <td><?= htmlspecialchars($row["judul"], ENT_QUOTES, "UTF-8") ?></td>
        <td><?= htmlspecialchars($row["mata_kuliah"], ENT_QUOTES, "UTF-8") ?></td>
        <td><?= date("d-m-Y", strtotime($row["tenggat"])) ?></td>
        <td><?= htmlspecialchars($row["status"], ENT_QUOTES, "UTF-8") ?></td>
        <td>
          <a href="edit.php?id=<?= (int)$row["id"] ?>">Edit</a> |
          <a href="hapus.php?id=<?= (int)$row["id"] ?>" class="hapus">Hapus</a>
        </td>
      </tr>
    <?php endwhile; else: ?>
      <tr><td colspan="6">Belum ada tugas. Silakan tambah tugas baru.</td></tr>
    <?php endif; ?>
    </tbody>
  </table>
  </div>
</main>
<footer><p>&copy; 2026 Catatan Tugas Kuliah - Tugas Akhir Komputer dan Pemrograman</p></footer>
<script src="js/script.js"></script>
</body></html>
