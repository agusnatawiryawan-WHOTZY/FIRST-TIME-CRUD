<?php 
if(isset($_POST['logOut'])){
    echo "<script>
    alert('Log Out berhasil')
    window.location.href='login.php'
    </script>";
    session_unset();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../css/navbar.css">
</head>

<body>
    <nav>
        <ul>
            <li>
                <a href="index.php">
                    Halaman Utama
                </a>
            </li>
            <li>
                <a href="formInput.php">
                    Input Siswa
                </a>
            </li>
            <?php if(isset($_SESSION['isLogin']) && !empty($_SESSION['isLogin'])): ?>
                <?php if($_SESSION['isLogin']): ?>
                <li>
                    <a href="profil">
                        Profil
                    </a>
                </li>
                <li>
                    <button type="submit" name="logOut" id="logOut">
                        Log Out
                    </button>
                </li>
                <?php endif; ?>

                <?php else: ?>
            <li>
                <a href="login.php">
                    Login
                </a>
            </li>
            <li>
                <a href="register.php">
                    Register
                </a>
            </li>
            <?php endif; ?>
        </ul>
        <div class="container__search">
            <input type="search" name="searchData" id="searchData">
            <button type="submit" name="searchDataBtn" id="searchDataBtn">
                Cari
            </button>
        </div>
    </nav>
</body>

</html>