<?php
session_start();
require 'functions/fetchData.php';
if (isset($_POST['submitReg'])) {
    $resultReg = register('user', $_POST);
    echo $resultReg;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/navbar.css">
</head>

<body style="display: flex; flex-direction:column; justify-content:center; align-items:center; height:100svh;">
    <?php include 'includes/navbar.php'; ?>
    <form action="register.php" method="POST" style="display: flex; flex-direction:column; width:50%;">
        <h3>Register Menu</h3>
        <label for="username">
            Username:
        </label>
        <input type="text" name="username" id="username">
        <label for="emailLog">
            Email:
        </label>
        <input type="email" name="emailReg" id="emailReg" pattern="[a-zA-Z0-9._%+-]+@gmail\.com$"
            title="Harus menggunakan alamat email @gmail.com">
        <label for="passwordLog">
            Password:
        </label>
        <input type="password" name="passwordReg" id="passwordReg">
        <label for="passwordKonfirmasi">
            Konfirmasi Password:
        </label>
        <input type="password" name="passwordKonfirmasi" id="passwordKonfirmasi">
        <button type="submit" name="submitReg" id="submitReg">
            Register
        </button>
    </form>
</body>

</html>