<?php

$host = "localhost";
$user = "root";
$pass = "";
$database = "kenbelajar2";

$delete = mysqli_connect($host, $user, $pass, $database);
$hapus ="DELETE FROM belajar2 WHERE no='$_GET[pilno]'";
if ($dataquery = mysqli_query($delete, $hapus)) {
echo "Data berhasil dihapus";

}

?>

<?! http://localhost/belajar2/Delete_belajar2.php?pilno=

