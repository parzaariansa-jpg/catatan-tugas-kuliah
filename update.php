<?php
session_start();
if(empty($_SESSION["admin"])){header("Location: login.php");exit;}
require_once "koneksi.php";
$id=(int)($_POST["id"] ?? 0);$judul=trim($_POST["judul"] ?? "");$mata=trim($_POST["mata_kuliah"] ?? "");$tenggat=$_POST["tenggat"] ?? "";$status=$_POST["status"] ?? "";
if($id<1||$judul===""||$mata===""||!$tenggat||!in_array($status,["Belum","Selesai"],true)){header("Location: index.php?pesan=Data tidak valid");exit;}
$stmt=$conn->prepare("UPDATE tugas SET judul=?,mata_kuliah=?,tenggat=?,status=? WHERE id=?");$stmt->bind_param("ssssi",$judul,$mata,$tenggat,$status,$id);
$stmt->execute();$stmt->close();$conn->close();header("Location: index.php?pesan=Tugas berhasil diperbarui");exit;
?>
