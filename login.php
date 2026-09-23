<?php 
require 'functions/fetchData.php';
session_start();
if(isset($_POST['submitLog'])){
    echo login("user",$_POST);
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
<body style="display: flex; justify-content:center; align-items:center; height:100svh; flex-direction:column;">
    <?php include 'includes/navbar.php' ?>
    <form action="login.php" method="POST" style="display: flex; flex-direction:column; width:50%;">
        <h3>Login Menu</h3>
        <label for="emailLog">
            Email:
        </label>
        <input type="email" name="emailLog" id="emailLog">
        <label for="passwordLog">
            Password:
        </label>
        <input type="password" name="passwordLog" id="passwordLog">
        <button type="submit" name="submitLog" id="submitLog">
            Login
        </button>
    </form>
</body>
</html>