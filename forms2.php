<?php 

include 'templates/header.php'; 

if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    die("You have not submitted the form correctly.");
}

// print_r($_POST);

// echo "<br/>";
// echo $_POST['name']."<br/>";
// $name = $_POST['name'];
// echo $name."<br/>";


//Array ( [name] => Matthew [surname] => Cumbo [age] => 35 [gender] => male [heard] => 2 [news] => yes )


$name = $_POST['name'];
$surname = $_POST['surname'];
$age = $_POST['age'];
$gender = $_POST['gender'];
$heard = $_POST['heard'];
$news = $_POST['news'];

$image = "";
if($_POST["gender"] == "male"){
    $image = "https://static.vecteezy.com/system/resources/previews/024/983/914/non_2x/simple-user-default-icon-free-png.png";
}
else if ($_POST["gender"] == "female"){
    $image = "https://i.pinimg.com/736x/dc/5e/e3/dc5ee37c397800f27eca1b1529169a3c.jpg";
}

if($heard == 1){
    $heard = "User heard about us from Social Media.";
}
else if($heard == 2){
    $heard = "User heard about us from TV/Radio Ads.";
}
else{
    $heard = "User heard about us by word of mouth.";
}

if ($news == "yes"){
    $news = "This user wants to recieve news from us.<img src='https://media.istockphoto.com/id/1416145560/vector/green-circle-with-green-tick-flat-ok-sticker-icon-green-check-mark-icon-tick-symbol-in-green.jpg?s=612x612&w=0&k=20&c=Uh3KS7c_o5QmrfisyV-aRzDUNqtAM7QUVJrc8bniVsQ=' style='width:25px;height:25px;'/>";
}
else{
    $news = "This user does not want to recieve news from us. <img src='https://www.shutterstock.com/image-vector/red-x-symbol-circle-cross-260nw-1644255466.jpg' style='width:25px;height:25px;'/>";
}

include 'templates/formsCard.php';
include 'templates/footer.php'; 
?>