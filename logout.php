<?php
session_start();

unset($_SESSION["user"]);
$_SESSION["success"]= "YOU HAVE BEEN LOGGED OUT!";
header("Location: login.php");
exit;

?>