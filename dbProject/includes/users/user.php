<?php 
    require_once $serverRoot."includes/dbh.php";
    require_once $serverRoot."includes/functions.php";

    $user = loadUser($conn, $userId);
    // print_r($user);
?>