<?php
    $serverRoot = $_SERVER['DOCUMENT_ROOT']."/2026-1stPhpProject/dbProject/";

    require_once $serverRoot."includes/dbh.php";
    require_once $serverRoot."includes/functions.php";

    /*
        Same idea as register.php: we check that the form was actually submitted.
        If someone opens this file directly, we send them back to the Users page.
    */
    if(!isset($_POST["submit"])){
        header("location: ../../users.php");
        exit();
    }
    else{
        //print_r($_POST);
        // The userId comes from the hidden input in the form, so we know WHICH user to update
        $userId = $_POST["userId"];
        $firstName = $_POST["firstName"];
        $lastName = $_POST["lastName"];
        $dob = $_POST["dob"];
        $password = $_POST["password"];
        $confirmPassword = $_POST["confirmPassword"];

        // Data validation (username and email cannot be changed, so we do not check them here)
        $error = "";
        if(emptyEditUserInput($firstName,$lastName,$dob,$password,$confirmPassword)){
            $error = $error."emptyinput=true&";
        }
        if(!passwordsMatch($password,$confirmPassword)){
            $error = $error."passwordsdonotmatch=true&";
        }

        // If we have at least one error, go back to the User page (with the same id) and show the errors
        if($error != ""){
            header("location: ../../user.php?id={$userId}&success=false&{$error}");
            exit();
        }

        // If all validation has passed, we call our 'editUser' function (in functions.php) to run the UPDATE
        editUser($conn,$userId,$firstName,$lastName,$dob,$password);

        // Once done, we redirect back to the User page, with a querystring so we can show a success message in our UI.
        header("location: ../../user.php?id={$userId}&success=true");
        exit();
    }
?>
