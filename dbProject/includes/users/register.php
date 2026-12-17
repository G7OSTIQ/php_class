<?php 
    $serverRoot = $_SERVER['DOCUMENT_ROOT']."/2026-1stPhpProject/php_class/dbProject/";

    require_once $serverRoot."includes/dbh.php";
    require_once $serverRoot."includes/functions.php";

    /*
        The $_POST superglobal contains all the data submitted via a posted form.
        The value of each input will be added as a key-value-pair in an associative array, the key being the name of the input element. 
        Here, we are checking if $_POST contains something called submit (the name of the submit button).
    */
    if(!isset($_POST["submit"])){
        // If 'submit' does not exist in $_POST, then the form was not submitted correctly.
        // i.e. the user is trying to access this file without submitting the form (unauthorized access)
        header("location: ../../register.php");
        exit();
    }
    else{
        //print_r($_POST);
        $username = $_POST["username"];
        $firstName = $_POST["firstName"];
        $lastName = $_POST["lastName"];
        $dob = $_POST["dob"];
        $email = $_POST["email"];
        $password = $_POST["password"];
        $confirmPassword = $_POST["confirmPassword"];

        // Before trying to save data into the database, we should always run some data validation to check that everything is ok 
        $error = "";
        if(emptyRegistrationInput($username,$firstName,$lastName,$dob,$email,$password,$confirmPassword)){
            $error = $error."emptyinput=true&";
        }
        if(!passwordsMatch($password,$confirmPassword)){
            $error = $error."passwordsdonotmatch=true&";
        }
        if(invalidUsername($username)){
            $error = $error."invalidusername=true&";
        }
        if(invalidEmail($email)){
            $error = $error."invalidemail=true&";
        }
    
        // $error is not empty, then we have at least 1 error
        // If we have at least one error, then we redirect back to the Registration page, along with an error in the query string
        // This allows us to show the appropriate error in our UI 
        if($error != ""){
            header("location: ../../register.php?success=false&{$error}");
            exit();
        }

        // If all validation has passed, then the user has filled in the form correctly
        // In that case, we call our 'register' function (in function.php) to handle data insertion
        register($conn,$username,$firstName,$lastName,$dob,$email,$password);

        // Once done, we riderict back to the Register page, with a querstring so we can show a success message in our UI.
        header("location: ../../register.php?success=true");
        exit();

    }

?>