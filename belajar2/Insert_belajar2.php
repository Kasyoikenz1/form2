<?php
ini_set('display_errors',1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$host = "localhost";
$user = "root";
$pass = "";
$database = "kenbelajar2";

$connect = mysqli_connect($host,$user,$pass,$database);

if (!$connect) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
$Nama = $Nama ?? ($_POST['Nama'] ?? '');
$Email = $Email ?? ($_POST['Email'] ?? '');
$Deskripsi = $Deskripsi ?? ($_POST['Deskripsi'] ?? '');
$Gambar = $Gambar ?? '';

$stmt = mysqli_prepare (
    $connect, "INSERT INTO belajar2 (Nama, Email, Deskripsi, Gambar) VALUES (?, ?, ? ,?)"
);

if(!$stmt) {
    die("Query belum berhasil di siapkan". mysqli_error($connect));
}

mysqli_stmt_bind_param($stmt, "ssss", $Nama, $Email, $Deskripsi, $Gambar);

if (mysqli_stmt_execute($stmt)) {
    echo "<br> Data sudah berhasil di simpan!!";
} else {
    echo "Data gagal disimpan". mysqli_stmt_error($stnt);
}

mysqli_stmt_close($stmt);
mysqli_close($connect);

?>