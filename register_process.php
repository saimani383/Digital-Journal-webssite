<?php

include "config.php";

$fullname = trim($_POST['fullname']);
$email = trim($_POST['email']);
$password = $_POST['password'];
$confirm = $_POST['confirm_password'];

if($password != $confirm){

    die("Passwords do not match.");

}

$check = mysqli_query($conn,
"SELECT * FROM users WHERE email='$email'");

if(mysqli_num_rows($check) > 0){

    header("Location: register.php?error=1");
    exit();

}

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO users(fullname,email,password)

VALUES(

'$fullname',

'$email',

'$hashedPassword'

)";

if(mysqli_query($conn,$sql)){

    header("Location: login.php?success=1");

}else{

    echo "Registration Failed.";

}

?>