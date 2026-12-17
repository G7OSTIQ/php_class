<?php 

require_once $serverRoot."includes/dbh.php";
require_once $serverRoot."includes/functions.php";

$users = loadUsers($conn);

while($row = mysqli_fetch_assoc($users)){
    
    // print_r($row);
    $userId = $row["id"];
    $username = $row["username"];
    $firstName = $row["firstName"];
    $lastName = $row["lastName"];
    $dob = $row["dob"];
    $email = $row["email"];
    $password = $row["password"];
    $profilePicture = $row["profilePicture"];
    $userType = $row["userTypeId"];

    echo "<div class='col'>";
    include $serverRoot.'templates/userCard.php';
    echo "</div>";
}


?>