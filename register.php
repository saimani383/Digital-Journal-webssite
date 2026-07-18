<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Register | Digital Journal</title>

<link rel="stylesheet" href="style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body class="login-body">

<div class="login-container">

<div class="login-card">

<h1>
<i class="fa-solid fa-user-plus"></i>
</h1>

<h2>Create Account</h2>

<p>Join Digital Journal Today</p>

<?php

if(isset($_GET['error'])){
    echo "<div class='error'>Email already exists.</div>";
}

?>

<form action="register_process.php" method="POST">

<input
type="text"
name="fullname"
placeholder="Full Name"
required>

<input
type="email"
name="email"
placeholder="Email Address"
required>

<input
type="password"
name="password"
placeholder="Password"
required>

<input
type="password"
name="confirm_password"
placeholder="Confirm Password"
required>

<button type="submit">

<i class="fa-solid fa-user-plus"></i>

Create Account

</button>

</form>

<p class="register-link">

Already have an account?

<a href="login.php">

Login

</a>

</p>

</div>

</div>

</body>

</html>