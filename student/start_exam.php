<?php
session_start();
include("../config.php");

// Check student login
if(!isset($_SESSION['student_id']))
{
    header("Location: login.php");
    exit();
}

// Start Exam
if(isset($_POST['start_exam']))
{
    $exam_code = mysqli_real_escape_string($conn, $_POST['exam_code']);

    // Check exam code in DB
    $query = mysqli_query($conn, "SELECT * FROM exam WHERE exam_code='$exam_code'");

    if(mysqli_num_rows($query) > 0)
    {
        $exam = mysqli_fetch_assoc($query);

        // ✅ SESSION SET (MOST IMPORTANT)
        $_SESSION['exam_id']   = $exam['id'];
        $_SESSION['exam_name'] = $exam['exam_name'];
        $_SESSION['exam_time'] = $exam['exam_time'];

        // ✅ FORCE SAVE SESSION
        session_write_close();

        // Redirect to exam page
        header("Location: exam.php");
        exit();
    }
    else
    {
        echo "<script>alert('Invalid Exam Code');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Start Exam</title>

<style>
body {
    font-family: Arial;
    background: linear-gradient(135deg, #36d1dc, #5b86e5);
}

.container {
    width: 350px;
    margin: 100px auto;
    background: white;
    padding: 25px;
    border-radius: 10px;
    text-align: center;
}

input {
    width: 100%;
    padding: 10px;
    margin: 15px 0;
}

button {
    width: 100%;
    padding: 10px;
    background: #5b86e5;
    color: white;
    border: none;
}
</style>

</head>

<body>

<div class="container">

<h2>Enter Exam Code</h2>

<form method="POST">

<input type="text" name="exam_code" placeholder="Enter Exam Code" required>

<button type="submit" name="start_exam">Start Exam</button>

</form>

</div>

</body>
</html>