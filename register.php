<?php
include 'db.php';

if(isset($_POST['register'])){

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "INSERT INTO users(username,password)
VALUES('$username','$password')";

$conn->query($sql);

header("Location:index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<h2>Register</h2>

<form method="POST">

<input type="text" name="username" placeholder="Username" required>

<input type="password" name="password" placeholder="Password" required>

<button type="submit" name="register">Register</button>

</form>

</div>

</body>
</html>