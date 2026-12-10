<?php
session_start();
if (!empty($_SESSION["admin"])) { header("Location: tambah.php"); exit; }
$pesan = $_GET["pesan"] ?? "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";
    // Akun demo untuk tugas kuliah. Ganti sebelum website dipublikasikan.
    if ($username === "admin" && $password === "admin123") {
        session_regenerate_id(true);
        $_SESSION["admin"] = true;
        header("Location: tambah.php"); exit;
    } else { $pesan = "Username atau password salah."; }
}
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login - Catatan Tugas Kuliah</title><link rel="stylesheet" href="css/style.css"></head><body>
<header><h1>Catatan Tugas Kuliah</h1><p>Website pencatatan tugas, tenggat, dan status pengerjaan mahasiswa</p>
<nav><a href="index.php">Daftar Tugas</a><a href="tambah.php">Tambah Tugas</a><a href="login.php">Login</a></nav></header>
<main><h2>Login Admin</h2>
<?php if($pesan): ?><p class="error"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p><?php endif; ?>
<form id="form-login" method="POST" action="login.php">
<label for="username">Username</label><br><input type="text" id="username" name="username" required><br><br>
<label for="password">Password</label><br><input type="password" id="password" name="password" required><br><br>
<button type="submit">Masuk</button>
</form><p class="muted">Akun demo: username <strong>admin</strong>, password <strong>admin123</strong>.</p>
</main><footer><p>&copy; 2026 Catatan Tugas Kuliah - Tugas Akhir Komputer dan Pemrograman</p></footer>
<script src="js/script.js"></script></body></html>
