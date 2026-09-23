<?php
require 'functions/fetchData.php';
session_start();

if( $_SESSION['email_user'] !== 'admin@gmail.com' &&  $_SESSION['passwordUser']!=='admin123'){
    echo "<script>
    alert('Hanya admin yang bisa masuk')
    window.location.href ='index.php' 
    </script>";
}
if (isset($_POST['submitSiswa'])) {
    $insertData = insertData("siswa",$_POST,$_FILES['fotoProfil']);
    echo $insertData;
}
if(isset($_POST['searchDataBtn'])){
    echo 
    "<script>
    alert('Cari data di index')
    window.location.href='./index.php'
    </script>";
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Siswa</title>
    <link rel="stylesheet" href="css/formInput.css">
    <link rel="stylesheet" href="css/navbar.css">
</head>

<body>
    <section id="formInputCont">
    <form action="formInput.php" enctype="multipart/form-data" method="POST">
        <?php include 'includes/navbar.php'; ?>
            <label for="fotoProfil">
                Masukkan Foto Profil
            </label>
            <input type="file" name="fotoProfil" id="fotoProfil">
            <label for="nisSiswa">
                Nis:
            </label>
            <input type="text" name="nisSiswa" id="nisSiswa" minlength="4" maxlength="5" class="inputTextToNumber">
            <label for="nisn">
                Nisn:
            </label>
            <input type="text" name="nisn" id="nisn" minlength="11" maxlength="12" class="inputTextToNumber">
            <label for="namaSiswa">
                Nama:
            </label>
            <input type="text" name="namaSiswa" id="namaSiswa">
            <label for="jenisKelamin">
                Jenis Kelamin
            </label>
            <select name="jenisKelamin" id="jenisKelamin">
                <option value="" selected disabled>
                    === Jenis Kelamin ===
                </option>
                <option value="Laki-laki">Laki-laki</option>
                <option value="Perempuan">Perempuan</option>
            </select>
            <label for="jurusanSiswa">
                Jurusan
            </label>
            <select name="jurusanSiswa" id="jurusanSiswa">
                <option value="" selected disabled>
                    === Pilih Jurusan ===
                </option>
                <option value="RPL">RPL</option>
                <option value="ULW">ULW</option>
                <option value="Perhotelan">Perhotelan</option>
                <option value="Kuliner">Kuliner</option>
                <option value="DKV">DKV</option>
            </select>
            <label for="alamatSiswa">
                Alamat:
            </label>
            <textarea name="alamatSiswa" id="alamatSiswa"></textarea>
            <label for="tanggalLahir">
                Tanggal Lahir
            </label>
            <input type="date" name="tanggalLahir" id="tanggalLahir" min="2010-01-01" max="2011-12-12">
            <button type="submit" name="submitSiswa" id="submitSiswa">
                Submit
            </button>
        </form>
    </section>
    <script>
        const inputNIS = document.querySelectorAll('.inputTextToNumber')

        inputNIS.forEach((input, i) => {
            input.addEventListener('input', () => {
                input.value = input.value.replace(/[^0-9]/g, "");
            })
        })
    </script>
</body>

</html>