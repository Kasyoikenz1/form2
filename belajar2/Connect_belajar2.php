<?php

$host = "localhost";
$user = "root";
$pass = "";
$database = "kenbelajar2";

$connect = mysqli_connect ($host,$user,$pass,$database);

if(!$connect) {
    die("Belum bisa terkoneksi" . mysqli_connect_error());
}

echo "Data base berhasil terkoneksi";

?>
