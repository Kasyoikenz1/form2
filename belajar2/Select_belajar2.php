<table border="4">
    <tr>
        <th>No</th>
         <th>Nama</th>
          <th>Email</th>
           <th>Deskripsi</th>
            <th>Gambar</th>
            <th>Res</th>
</tr>
<?php

$host = "localhost";
$user = "root";
$pass = "";
$database = "kenbelajar2";

$connect = mysqli_connect($host, $user, $pass, $database);

if (!$connect) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

$tabel = "SELECT * FROM belajar2";

$datares = mysqli_query($connect,$tabel);

if ($datares) {

    while ($tabel = mysqli_fetch_array($datares)) {

    $Gambar = basename($tabel['Gambar']);

    $lokasi = __DIR__ . "/UploadG/" . $Gambar;

      echo "<tr>";

        echo "<td>" . $tabel[0] . "</td>";
        echo "<td>" . $tabel[1] . "</td>";
        echo "<td>" . $tabel[2] . "</td>";
        echo "<td>" . $tabel[3] . "</td>";


        echo "<td>";
        if (!empty($Gambar) && file_exists($lokasi)) {

            echo "<img src='UploadG/".
            rawurlencode($Gambar) .
            "' width='100' height='100' style='object-fit:cover;'>";

        
        }else{
             echo "Tidak ada gambar";
        }
        
        echo "</td>";

        // Tombol hapus
        echo "<td>
        <a href='Delete_belajar2.php?pilno=" .
        $tabel[0] . "'>HAPUS</a>
        </td>";

        echo "</tr>";

    }
}

?>

</table>
