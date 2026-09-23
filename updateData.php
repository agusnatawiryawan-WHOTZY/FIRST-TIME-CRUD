<?php
session_start();
require 'functions/fetchData.php';
if(isset($_POST['submitSiswaUpdate'])){
    $updateData=  updateData('siswa',$_POST,$_SESSION['id_update'],$_FILES['updateFoto'],NULL);
    echo $updateData;
}
if(isset($_POST['hapusFoto'])){
    $updateData=  updateData('siswa',$_POST,$_SESSION['id_update'],$_FILES['updateFoto'],$_POST['hapusFoto']);
    echo $updateData;
}
$dataToUpdate = fetchAll('siswa', $_SESSION['id_update']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/update.css">
    <link rel="stylesheet" href="css/navbar.css">
</head>

<body>
    <section id="formUpdateDataCont">
        
        <form action="updateData.php" enctype="multipart/form-data" method="POST">
<?php include 'includes/navbar.php'; ?>
            
            <?php if(isset($dataToUpdate['foto_siswa']) && !empty($dataToUpdate['foto_siswa'])): ?>
                <img src="uploads/<?= $dataToUpdate['foto_siswa']; ?>" alt="Foto Siswa" style="width:5rem;">
            <button id="hapusFoto" name="hapusFoto">
                Hapus Foto
            </button>
            <label for="updateFoto">
                Update Foto
                <input type="file" name="updateFoto" id="updateFoto" style="display: none;">
            </label>
            <?php else: ?>
                <img src="assets/pp__illustrasi-register-removebg-preview.png" alt="Foto Siswa" style="width:5rem;">
            <label for="updateFoto">
                Tambah Foto
                <input type="file" name="updateFoto" id="updateFoto" style="display: none;">
            </label>
            <?php endif;?>
            <label for="nisSiswaUpdate">
                Nis:
            </label>
            <input type="text" name="nisSiswaUpdate" id="nisSiswaUpdate" minlength="4" maxlength="5" class="inputTextToNumber" value="<?= $dataToUpdate['nis']; ?>">
            <label for="nisnUpdate">
                Nisn:
            </label>
            <input type="text" name="nisnUpdate" id="nisnUpdate" minlength="11" maxlength="12" class="inputTextToNumber" value="<?= $dataToUpdate['nisn']; ?>">
            <label for="namaSiswaUpdate">
                Nama:
            </label>
            <input type="text" name="namaSiswaUpdate" id="namaSiswaUpdate" value="<?= $dataToUpdate['nama_siswa'] ?>">
            <label for="jenisKelaminUpdate">
                Jenis Kelamin
            </label>
            <select name="jenisKelaminUpdate" id="jenisKelaminUpdate" value="<?= $dataToUpdate['jenis_kelamin'] ?>">
                <option value="" selected disabled> === Jenis Kelamin ===</option>
                <option value="Laki-laki">Laki-laki</option>
                <option value="Perempuan">Perempuan</option>
            </select>
            <label for="jurusanSiswaUpdate">
                Jurusan
            </label>
            <select name="jurusanSiswaUpdate" id="jurusanSiswaUpdate" value="<?= $dataToUpdate['jurusan'] ?>">
                <option value="" selected disabled> === Pilih Jurusan ===</option>
                <option value="RPL">RPL</option>
                <option value="ULW">ULW</option>
                <option value="Perhotelan">Perhotelan</option>
                <option value="Kuliner">Kuliner</option>
                <option value="DKV">DKV</option>
            </select>
            <label for="alamatSiswaUpdate">
                Alamat:
            </label>
            <textarea name="alamatSiswaUpdate" id="alamatSiswaUpdate" value="<?= $dataToUpdate['alamat'] ?>"></textarea>
            <label for="tanggalLahirUpdate">
                Tanggal Lahir
            </label>
            <input type="date" name="tanggalLahirUpdate" id="tanggalLahirUpdate" value="<?= $dataToUpdate['tanggal_lahir'] ?>">

            <button type="submit" name="submitSiswaUpdate" id="submitSiswaUpdate" value="<?= $dataToUpdate['id_siswa'] ?>">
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