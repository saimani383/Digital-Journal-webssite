<?php
$conn = mysqli_connect("localhost", "root", "", "journal_db");

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}
?>