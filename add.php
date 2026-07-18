<?php
session_start();
include "config.php";

$title = mysqli_real_escape_string($conn, $_POST['title']);
$content = mysqli_real_escape_string($conn, $_POST['content']);
$mood = mysqli_real_escape_string($conn, $_POST['mood']);
$entry_date = $_POST['entry_date'];

$user_id = $_SESSION['user_id'];

$sql = "INSERT INTO journal
(title, content, mood, entry_date, user_id)
VALUES
('$title','$content','$mood','$entry_date','$user_id')";

if(mysqli_query($conn,$sql)){
    echo "success";
}else{
    echo mysqli_error($conn);
}
?>