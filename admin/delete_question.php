<?php
session_start();
include("../includes/db.php");
if(!isset($_SESSION['admin_id'])){ header("Location: login.php"); exit; }
if(!isset($_GET['id'])){ header("Location: view_questions.php"); exit; }

$id=$_GET['id'];
mysqli_query($conn,"DELETE FROM questions WHERE id=$id");
header("Location: view_questions.php");
