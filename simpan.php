<?php
session_start();
if (empty($_SESSION["admin"])) { header("Location: login.php?pesan=Silakan login terlebih dahulu"); exit; }
require_once "koneksi.php";
$judul=trim($_POST["judul"] ?? "");
$mata=trim($_POST["mata_kuliah"] ?? "");
$tenggat=$_POST["tenggat"] ?? "";
$status=$_POST["status"] ?? "Belum";
if ($judul==="" || $mata==="" || !$tenggat || !in_array($status,["Belum","Selesai"],true)) {
    header("Location: tambah.php?error=Semua data harus diisi dengan benar"); exit;
}
$stmt=$conn->prepare("INSERT INTO tugas (judul,mata_kuliah,tenggat,status) VALUES (?,?,?,?)");
$stmt->bind_param("ssss",$judul,$mata,$tenggat,$status);
if($stmt->execute()){ header("Location: index.php?pesan=Tugas berhasil ditambahkan"); }
else { header("Location: tambah.php?error=Gagal menyimpan tugas"); }
$stmt->close(); $conn->close(); exit;
?>
