<?php 
// SQL related functions

function loadUsers($conn){
    /*
        This function sets up an SQL statment, and tests if it will work (based on its structure).
        If there's a problem with SQL statement, it will return back to the originating page.
        Otherwise, the SQL statement is executed, and the result is returned to wherever the function was called from.
        IMPORTANT: the database connection must always be closed!
     */
    $sql = "SELECT * FROM user;";
    $stmt = mysqli_stmt_init($conn);

    if(!mysqli_stmt_prepare($stmt, $sql)){
        header("location: ../users.php");
        exit();
    }

    mysqli_stmt_execute($stmt);
    
    $result = mysqli_stmt_get_result($stmt);
    mysqli_stmt_close($stmt);

    return $result;
}

function loadUser($conn,$userId){
    $sql = "SELECT * FROM user WHERE id = ?;";
    $stmt = mysqli_stmt_init($conn);

    if(!mysqli_stmt_prepare($stmt, $sql)){
        header("location: ../user.php");
        exit();
    }

    mysqli_stmt_bind_param($stmt, "s", $userId);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    mysqli_stmt_close($stmt);

    if($row = mysqli_fetch_assoc($result)){
        return $row;
    }
    else{
        return false;
    }

}

function register($conn,$username,$firstName,$lastName,$dob,$email,$password){

    $sql = "INSERT INTO user (username,firstName,lastName,dob,email,password,userTypeId) VALUES(?,?,?,?,?,?,?);";

    $stmt = mysqli_stmt_init($conn);

    if(!mysqli_stmt_prepare($stmt,$sql)){
        header("location: ../../register.php");
        exit();
    }

    $userTypeId = 2;
    mysqli_stmt_bind_param($stmt,"ssssssi",$username,$firstName,$lastName,$dob,$email,$password,$userTypeId);

    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

function editUser($conn,$userId,$firstName,$lastName,$dob,$password){
    $sql = "UPDATE user SET firstName = ?, lastName = ?, dob = ?, password = ? WHERE id = ?;";

    $stmt = mysqli_stmt_init($conn);

    if(!mysqli_stmt_prepare($stmt,$sql)){
        header("location: ../../user.php?id={$userId}");
        exit();
    }

    mysqli_stmt_bind_param($stmt,"ssssi",$firstName,$lastName,$dob,$password,$userId);

    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}


function showMessages($successMessage){
    // The success box
    if(isset($_GET['success']) && $_GET['success'] == "true"){
        echo '<div class="container"><div class="row">';
        echo '<div class="col-6 mx-auto border border-success rounded-5 mt-8 px-8 pt-5 fg-success bg-subtle-success">';
        echo '<h5>Success</h5>';
        echo "<p>{$successMessage}</p>";
        echo '</div></div></div>';
    }

    // The error box
    if(isset($_GET['success']) && $_GET['success'] == "false"){
        $errors = [
            "emptyinput"          => "Please fill in all fields",
            "passwordsdonotmatch" => "Passwords must match",
            "invalidusername"     => "Username must not contain symbols",
            "invalidemail"        => "Email not in correct format"
        ];

        echo '<div class="container"><div class="row">';
        echo '<div class="col-6 mx-auto border border-danger rounded-5 mt-8 px-8 pt-5 fg-danger bg-subtle-danger">';
        echo '<h5>Errors:</h5><ul>';
        foreach($errors as $key => $message){
            if(isset($_GET[$key])){
                echo "<li>{$message}</li>";
            }
        }
        echo '</ul></div></div></div>';
    }
}




// Validation functions
function emptyRegistrationInput($username,$firstName,$lastName,$dob,$email,$password,$confirmPassword){
    if(empty($username) || empty($firstName) || empty($lastName) || empty($dob) || empty($email) || empty($password) || empty($confirmPassword)){
        return true;
    }
}

function passwordsMatch($password,$confirmPassword){
    if($password == $confirmPassword){
        return true;
    }
}

function invalidUsername($username){
    // allow letters and numbers, but nothing else
    if(!preg_match("/^[a-zA-Z0-9]*$/",$username)){
        return true;
    }
}

function invalidEmail($email){
    if(!filter_var($email,FILTER_VALIDATE_EMAIL)){
        return true;
    }
}

function emptyEditUserInput($firstName,$lastName,$dob,$password,$confirmPassword){
    if(empty($firstName) || empty($lastName) || empty($dob) || empty($password) || empty($confirmPassword)){
        return true;
    }
}

?>