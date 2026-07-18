<?php
session_start();

if(isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login | Digital Journal</title>

<link rel="stylesheet" href="style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body class="login-body">

<div class="login-container">

<div class="login-card">

<h1><i class="fa-solid fa-book-open"></i></h1>

<h2>Digital Journal</h2>

<p>Welcome Back 👋</p>

<?php
if(isset($_GET['error'])){
    echo "<div class='error'>Invalid Email or Password</div>";
}

if(isset($_GET['success'])){
    echo "<div class='success'>Registration Successful. Please Login.</div>";
}
?>

<form action="login_process.php" method="POST">

<input
type="email"
name="email"
placeholder="Enter Email"
required>

<input
type="password"
name="password"
placeholder="Enter Password"
required>

<button type="submit">
<i class="fa-solid fa-right-to-bracket"></i>
Login
</button>

</form>

<p class="register-link">

Don't have an account?

<a href="register.php">
Register
</a>

</p>

</div>

</div>

</body>

</html>