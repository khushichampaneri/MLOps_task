<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<h1>Welcome</h1>

<h2>
<?php
echo $_SESSION['username'];
?>
</h2>

</div>

</body>
</html>