<?php
require 'functions/fetchData.php';
session_start();
$i = 0;
if(isset($_POST['hapus'])){
    $deleteQuery= hapus($_POST['hapus'],'siswa');
    echo $deleteQuery;
}
if(!isset($_SESSION['isLogin']) && empty($_SESSION['isLogin'])){
    echo "<script>
    alert('Login terlebih dahulu')
    window.location.href= 'login.php'
    </script>";
}
$dataS=[];
if(!empty(fetchAll('siswa',NULL))){
    $dataS=fetchAll('siswa',NULL);
}
else{
    echo "<script>
    alert('Data Kosong Silahkan melakukan input data')
    window.location.href='formInput.php'
    </script>";
}
if(isset($_POST['updateBtn'])){
    $_SESSION['id_update'] = $_POST['updateBtn'];
    header('location: updateData.php');
}
if(isset($_POST['searchDataBtn'])){
   if(!empty(search("siswa",$_POST))){
        $dataS=search("siswa",$_POST);
   }
   else{
    echo "
        <script>
        alert('Data tidak ada')
        </script>";
   }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/tabel.css">
    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="css/navbar.css">
</head>

<body>

    <section id="contTabelSiswa">
      
        <form action="index.php" method="POST" enctype="multipart/form-data">
             <?php include 'includes/navbar.php'; ?>
            <table id="tabelSiswaMain">
                <tr>
                <tr>
                    <td colspan="10" style="text-align: center;">
                        <h4>Data Siswa SMKS Wira Harapan</h4>
                    </td>
                </tr>
                <th>No</th>
                <th>Foto</th>
                <th>NIS</th>
                <th>NISN</th>
                <th>Nama</th>
                <th>Jenis Kelamin</th>
                <th>Jurusan</th>
                <th>Alamat</th>
                <th>Tanggal Lahir</th>
                <th>Aksi</th>
                </tr>
                <?php foreach ($dataS as $data): ?>
                    <?php $i++ ?>
                    <tr>
                        <td><?= $i ?></td>
                        <?php if(isset($data['foto_siswa']) && !empty($data['foto_siswa'])): ?>
                        <td><img src="uploads/<?= $data['foto_siswa']; ?>" alt="Foto Siswa"></td>
                        <?php else: ?>
                            <td><img src="assets/pp__illustrasi-register-removebg-preview.png" alt="Foto Siswa"></td>
                        <?php endif; ?>
                        <td><?= $data['nis']; ?></td>
                        <td><?= $data['nisn'] ?></td>
                        <td><?= $data['nama_siswa']; ?></td>
                        <td><?= $data['jenis_kelamin'] ?></td>
                        <td><?= $data['jurusan'] ?></td>
                        <td><?= $data['alamat'] ?></td>
                        <td><?= $data['tanggal_lahir'] ?> </td>
                        <td>
                            <button id="hapus" name="hapus" value="<?= $data['id_siswa'] ?>">
                                Hapus
                            </button>
                            <button id="updateBtn" name="updateBtn" value="<?= $data['id_siswa'] ?>">
                                Update
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </form>
    </section>
</body>

</html>