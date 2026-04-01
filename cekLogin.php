<?php
require_once 'user.php';

if (isset($_POST['Login'])) {
    $validUser = new Auth ($_POST['name'],$_POST['email'],"erpan","erp4n");
    $inputUser = $_POST['username'];
    $inputPass = $_POST['password'];

    if($validUser->validate($inputUser,$inputPass)){
        header("Location:profil.php");
    } else {
        header("Location:form.php?pesan=gagal");
    }
}
?>

