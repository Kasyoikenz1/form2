<?php

$Nama = $errornama = "";
$Email = $erroremail = "";
$Deskripsi = $errordeskripsi = "";
$Gambar = $errorgambar = "";

if($_SERVER["REQUEST_METHOD"] == "POST") {
    
    if (empty($_POST['Nama'])) {
        $errornama = "Nama belum di isi!";
    } else {
        $Nama = ($_POST['Nama']);
    }

    if(empty($_POST['Email'])) {
        $erroremail = "Email belum diisi!";
    } else {
        $Email = ($_POST['Email']);
    }

    if (empty($_POST['Deskripsi'])) {
        $errordeskripsi = "Masukkan Deskripsi Anda!";
    } else {
        $Deskripsi = ($_POST['Deskripsi']);
    }

    if (!isset($_FILES['Gambar']) ||
        $_FILES['Gambar']['error'] != UPLOAD_ERR_OK) {

        $errorgambar = "Gambar belum di pilih atau gagal diuload!";
      
        }else {
            $uploads_dir = "UploadG/";

            if (!is_dir($uploads_dir)) {
                mkdir($uploads_dir, 0755, true);
            }

            $tmp_name = $_FILES['Gambar']['tmp_name'];
            $Gambar = basename($_FILES['Gambar']['name']);

            if ($Nama != "" && $Email != "" && $Deskripsi != ""){

                if (move_uploaded_file($tmp_name,$uploads_dir . $Gambar)) {

                    echo "File berhasil diupload!";

                    include "Insert_belajar2.php";

                } else {
                    $errorgambar = "File masih gagal diupload!";
                }
            }
        }
    }

    ?>

    
    
    <head>
       <style>
        
* {
    box-sizing: border-box;
    font-family: 'Segoe UI', sans-serif;
}

body {
    background: #f1f1f1;
    padding: 40px 15px;
}

form {
    max-width: 550px;
    margin: auto;
    padding: 35px;
    background: white;
    border-radius: 12px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.07);
}

form h2 {
    color: #222;
    margin-bottom: 25px;
}

input[type="text"] {
    width: 100%;
    padding: 12px;
    margin-top: 8px;
    border: 1px solid #ddd;
    border-radius: 7px;
    outline: none;
    background: #fafafa;
    font-size: 14px;
}

input[type="text"]:focus {
    border-color: #222;
    background: white;
}

input[type="file"] {
    width: 100%;
    margin-top: 8px;
    padding: 10px;
    border: 1px dashed #aaa;
    border-radius: 7px;
    background: #fafafa;
}

input[type="submit"] {
    width: 100%;
    padding: 13px;
    margin-top: 15px;
    border: none;
    border-radius: 7px;
    background: #222;
    color: white;
    font-size: 15px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

input[type="submit"]:hover {
    background: #444;
}

.error {
    color: #dc2626;
    font-size: 12px;
}

       </style>
    </head>
    <body>
        <form method="POST" action="?" enctype="multipart/form-data">
        Nama : <input type="text" name="Nama"> <?php echo $errornama ?>
        <span class="error"></span>
        <br><br>

        Email : <input type="text" name="Email"> <?php echo $erroremail ?>
        <span class="error"></span>
        <br><br>

        Deskripsi : <input type="text" name="Deskripsi"> <?php echo $errordeskripsi ?>
        <span class="error"></span>
        <br><br>

        Gambar : 
        <input type="file" name="Gambar"> <?php echo $errorgambar ?>
         <span class="error"></span>
         <br><br>

         <input type="submit" name="SUBMIT" value="submit">
         <br><br>

</form>
    </body>


    
<?php
echo "<h2>Your Input:</h2>";
echo "<br>";
echo $Nama;
echo "<br>";
echo $Email;
echo "<br>";
echo $Deskripsi;
echo "<br>";
echo $Gambar;
echo "<br>";

?>
   