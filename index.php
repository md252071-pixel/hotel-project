<?php

session_start();



if(isset($_POST['username'])){

$_SESSION['user']=$_POST['username'];

header("Location: rooms.php");

}

?>



<!DOCTYPE html>

<html>

<head>

<title>Hotel Login</title>

<link rel="stylesheet" href="style.css">

</head>



<body>



<div class="container">

<h2>Grand Hotel Login</h2>



<form method="post">



<input type="text" name="username" placeholder="Username" required>



<input type="password" placeholder="Password" required>



<button type="submit">Login</button>



</form>



</div>



</body>

</html>