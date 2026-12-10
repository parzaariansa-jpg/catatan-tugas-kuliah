<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "catatan_tugas_kuliah";
$conn = new mysqli($host, $user, $password, $database);
if ($conn->connect_error) {
    die("Koneksi database gagal. Periksa pengaturan di koneksi.php.");
}
$conn->set_charset("utf8mb4");
?>
