<?php
session_start();
if(empty($_SESSION["admin"])){header("Location: login.php?pesan=Login untuk menghapus tugas");exit;}
require_once "koneksi.php";
$id=(int)($_GET["id"] ?? 0);
$stmt=$conn->prepare("DELETE FROM tugas WHERE id=?");$stmt->bind_param("i",$id);$stmt->execute();$stmt->close();$conn->close();
header("Location: index.php?pesan=Tugas berhasil dihapus");exit;
?>
