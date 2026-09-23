<?php
$conn = mysqli_connect('localhost', 'root', NULL, 'smks_wira_harapan');
function fetchAll($table, $id_data)
{
    global $conn;
    if ($id_data) {
        $result = mysqli_query($conn, "SELECT * FROM $table WHERE id_siswa = {$id_data}");
        $dataUpdate = mysqli_fetch_assoc($result);
        return $dataUpdate;
    } else {
        $result = mysqli_query($conn, "SELECT * FROM $table");
        $dataArr = [];
        if ($result) {
            while ($dataS = mysqli_fetch_assoc($result)) {
                $dataArr[] = $dataS;
            };
        }
        return $dataArr;
    }
}

function insertData($table, $data, $files)
{
    $maxUkuran = 3 * 1024 * 1024;
    $message = '';
    global $conn;
    if ($files['size'] > $maxUkuran) {
        $message =
            "<script>  
        alert('File Foto kebesaran');
        </script>";
    } elseif ($files['type'] !== 'image/jpg' && $files['type'] !== 'image/png' && $files['type'] !== 'image/jpeg') {
        $message = "
        <script> 
        alert('File Harus berupa jpg,png atau jpeg ')
        </script>
        ";
    } else {
        $nis = htmlspecialchars($data['nisSiswa']);
        $nisn = htmlspecialchars($data['nisn']);
        $nama = htmlspecialchars($data['namaSiswa']);
        $jenisKelamin = htmlspecialchars($data['jenisKelamin']);
        $jurusanSiswa = htmlspecialchars($data['jurusanSiswa']);
        $alamatSiswa = htmlspecialchars($data['alamatSiswa']);
        $tanggalLahir = htmlspecialchars($data['tanggalLahir']);
        $queryCheck = "SELECT * FROM {$table} WHERE nis = '$nis' OR nisn = '$nisn'";
        $resultCheck = mysqli_query($conn, $queryCheck);
        $dataCheck = mysqli_fetch_assoc($resultCheck);

        if ($dataCheck) {
            $message = "<script>
            alert('Data siswa sudah ada')
            </script>";
        } else {
            $nameAsliFile = basename($files['name']);
            $directoryTarget = 'uploads/' . $nameAsliFile;
            $dirAkhir = move_uploaded_file($files['tmp_name'], $directoryTarget);
            $query = "INSERT INTO {$table} VALUES (NULL,'$nameAsliFile','$nis','$nisn','$nama','$jenisKelamin','$jurusanSiswa','$alamatSiswa','$tanggalLahir')";
            $insertHasil = mysqli_query($conn, $query);
            if (mysqli_affected_rows($conn) >= 0) {
                $message = "<script> 
            alert('Input Data berhasil')
            </script>";
            } else {
                $message = "<script>
            alert('Input Data Gagal')
            </script>";
            }
        }
    }
    return $message;
}

function hapus($id_data, $table)
{
    global $conn;
    $message = '';
    $queryDelete = mysqli_query($conn, "DELETE FROM {$table} WHERE id_siswa = {$id_data}");
    if (mysqli_affected_rows($conn) >= 0) {
        $message = '<script>
        alert("Data Berhasil Di hapus")
        </script>';
    } else {
        $message = '<script>
        alert("Data Error")
        </script>';
    }
    return $message;
}

function updateData($table, $data, $id_data, $files, $delete)
{
    global $conn;
    $message = "";
    if (isset($delete)) {
        $query = "UPDATE {$table} SET foto_siswa = NULL WHERE id_siswa = {$id_data}";
        $resultDelete = mysqli_query($conn, $query);
        $message = "<script>alert('Foto Berhasil dihapus')</script>";
    } else {
        $maxUkuran = 3 * 1024 * 1024;
        $filesOriName =  NULL;
        if ($files['size'] > $maxUkuran) {
            $message = "<script>
        alert('Foto Max 3mb')
        </script>";
        } elseif ($files['type'] !== 'image/jpg'  && $files['type'] !== 'image/jpeg' && $files['type'] !== 'image/png') {
            $message = "<script>
        alert('Foto harus jpg,png/jpeg')
        </script>";
        } else {
            $filesOriName = basename($files['name']);
            $dirTarget = 'uploads/' . $filesOriName;
            $dirMove = move_uploaded_file($files['tmp_name'], $dirTarget);
            $nisUpdate = htmlspecialchars($data['nisSiswaUpdate']);
            $nisnUpdate = htmlspecialchars($data['nisnUpdate']);
            $namaUpdate = htmlspecialchars($data['namaSiswaUpdate']);
            $jenisKelaminUpdate = htmlspecialchars($data['jenisKelaminUpdate']);
            $jurusanUpdate = htmlspecialchars($data['jurusanSiswaUpdate']);
            $alamatUpdate = htmlspecialchars($data['alamatSiswaUpdate']);

            $queryUpdate =
                mysqli_query(
                    $conn,
                    "UPDATE {$table} SET 
    foto_siswa =  '{$filesOriName}',
    nis = '{$nisUpdate}',
    nisn = '{$nisnUpdate}',
    nama_siswa = '{$namaUpdate}',
    jenis_kelamin = '{$jenisKelaminUpdate}',
    jurusan = '{$jurusanUpdate}',
    alamat = '{$alamatUpdate}',
    tanggal_lahir = '{$data['tanggalLahirUpdate']}'
    WHERE id_siswa = {$id_data}
     "
                );
            if (mysqli_affected_rows($conn) >= 0) {
                $message = "<script>
        alert('Data berhasil di update')
        </script>";
            } else {
                $message = "<script>
        alert('Data Gagal di update')
        </script>";
            }
        }
    }

    return $message;
}

function search($table, $data)
{
    global $conn;
    $dataSearch = $data['searchData'];
    $btnSearch = $data['searchDataBtn'];
    $result = mysqli_query($conn, " SELECT * FROM $table WHERE nama_siswa LIKE '%$dataSearch%'OR jurusan LIKE '%$dataSearch%' OR nis LIKE '%$dataSearch%' ");
    if ($result) {
        $dataSearchs = [];
        while ($dataSearch = mysqli_fetch_assoc($result)) {
            $dataSearchs[] = $dataSearch;
        }
        return $dataSearchs;
    }
}

function login($table, $data)
{
    global $conn;
    $dataEmail = $data['emailLog'];
    $dataLogPw = $data['passwordLog'];
    $dataCek = mysqli_query($conn, "SELECT * FROM {$table} WHERE email = '$dataEmail' AND password = '$dataLogPw'");
    $resultCek = mysqli_fetch_assoc($dataCek);
    $message = "";
    if ($resultCek) {
        $_SESSION['email_user'] = $dataEmail;
        $_SESSION['passwordUser'] = $dataLogPw;
        $_SESSION['isLogin'] = true;
        $message =
            "<script>
        alert('login berhasil')
        window.location.href='index.php'
        </script>";
    } else {
        $message = "<script>
        alert('Akun belum terdaftar')
        </script>";
    }
    return $message;
}
function register($table, $data)
{
    global $conn;
    $message = "";
    $username = htmlspecialchars($data['username']);
    $emailReg = htmlspecialchars($data['emailReg']);
    $passwordReg = htmlspecialchars($data['passwordReg']);
    $passwordConfirm = htmlspecialchars($data['passwordKonfirmasi']);

    if ($passwordReg == $passwordConfirm) {
        $queryCheck = "SELECT * FROM {$table} WHERE username= '$username' OR email = '$emailReg' OR password = '$passwordReg' ";
        $resultCheck = mysqli_query($conn, $queryCheck);
        $dataReg = mysqli_fetch_assoc($resultCheck);
        if ($dataReg) {
            $message =
                "<script>
        alert('Akun anda sudah ada');
        </script>";
        } else {
            $queryBuatAkun = "INSERT INTO {$table} VALUES (NULL,'$username','$emailReg','$passwordReg',NULL)";
            $resultBuat = mysqli_query($conn, $queryBuatAkun);
            $message =
                "<script>
        alert('Akun Berhasil dibuat silahkan login');
        window.location.href ='login.php'
        </script>";
        }
    }
    else{
        $message ="
        <script>
        alert('Password yang di konfirmasi harus sama')
        </script>";
    }

    return $message;
}
