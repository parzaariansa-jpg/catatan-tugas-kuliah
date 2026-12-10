<?php
session_start();$_SESSION=[];session_destroy();header("Location: index.php?pesan=Kamu berhasil logout");exit;
?>
