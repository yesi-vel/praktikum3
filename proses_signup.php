<?php

$nama = $_POST['nama'];
$username = $_POST['username'];
$password = $_POST['password'];

// karena belum pakai database, kita hanya tampilkan data

echo "<h2>Akun berhasil dibuat</h2>";
echo "Nama: " . $nama . "<br>";
echo "Username: " . $username . "<br><br>";

echo "<a href='login.php'>Lanjut ke Login</a>";

?>