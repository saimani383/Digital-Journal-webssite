<?php
session_start();
include "config.php";

$id = $_POST['id'];
$title = mysqli_real_escape_string($conn, $_POST['title']);
$content = mysqli_real_escape_string($conn, $_POST['content']);
$mood = mysqli_real_escape_string($conn, $_POST['mood']);
$entry_date = $_POST['entry_date'];

$user_id = $_SESSION['user_id'];

$sql="UPDATE journal SET

title='$title',

content='$content',

mood='$mood',

entry_date='$entry_date'

WHERE id='$id'

AND user_id='$user_id'";

if(mysqli_query($conn, $sql)){
    echo "success";
}else{
    echo "Error: " . mysqli_error($conn);
}

?>