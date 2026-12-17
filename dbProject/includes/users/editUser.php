<?php
    $serverRoot = $serverRoot = $_SERVER['DOCUMENT_ROOT']."/php_class/dbProject/";

    require_once $serverRoot."includes/dbh.php";
    require_once $serverRoot."includes/functions.php";

    if(!isset($_POST["submit"])){
        header("location: ../../users.php");
        exit();
    }
    else{
        $userId = $_POST["userId"];
        $firstName = $_POST["firstName"];
        $lastName = $_POST["lastName"];
        $dob = $_POST["dob"];
        $password = $_POST["password"];
        $confirmPassword = $_POST["confirmPassword"];

        $error = "";
        if(emptyEditUserInput($firstName,$lastName,$dob,$password,$confirmPassword)){
            $error = $error."emptyinput=true&";
        }
        if(!passwordsMatch($password,$confirmPassword)){
            $error = $error."passwordsdonotmatch=true&";
        }

        if($error != ""){
            header("location: ../../user.php?id={$userId}&success=false&{$error}");
            exit();
        }
        editUser($conn,$userId,$firstName,$lastName,$dob,$password);

        header("location: ../../user.php?id={$userId}&success=true");
        exit();
    }
?>
