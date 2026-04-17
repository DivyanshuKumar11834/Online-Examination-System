<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "online_exam";

$conn = mysqli_connect($host, $user, $pass, $db);

if(!$conn){
    die("Database Connection Failed");
}
?>
