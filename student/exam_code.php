<?php
session_start();
include("../config.php");

if(!isset($_SESSION['student_id']))
{
    header("Location: login.php");
    exit();
}

if(isset($_POST['start_exam']))
{
    $exam_code = $_POST['exam_code'];

    $query = mysqli_query($conn, "SELECT * FROM exam WHERE exam_code='$exam_code'");

    if(mysqli_num_rows($query) > 0)
    {
        $exam = mysqli_fetch_assoc($query);

        $_SESSION['exam_id'] = $exam['id'];
        $_SESSION['exam_time'] = $exam['exam_time'];
        $_SESSION['exam_name'] = $exam['exam_name'];

        header("Location: exam.php");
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
<title>Enter Exam Code</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    height:100vh;
    background: linear-gradient(135deg,#4facfe,#00f2fe);
    display:flex;
    justify-content:center;
    align-items:center;
}

/* Card */
.container{
    width:350px;
    padding:35px;
    border-radius:20px;
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(15px);
    box-shadow:0 10px 40px rgba(0,0,0,0.3);
    text-align:center;
    color:#fff;
    animation: fadeIn 1s ease-in-out;
}

/* Animation */
@keyframes fadeIn{
    from{opacity:0; transform:translateY(20px);}
    to{opacity:1; transform:translateY(0);}
}

h2{
    margin-bottom:25px;
}

/* Input */
.input-box input{
    width:100%;
    padding:12px;
    border:none;
    border-radius:10px;
    outline:none;
    background: rgba(255,255,255,0.2);
    color:#fff;
    font-size:15px;
    text-align:center;
}

.input-box input::placeholder{
    color:#eee;
}

/* Button */
button{
    margin-top:20px;
    width:100%;
    padding:12px;
    border:none;
    border-radius:10px;
    background: linear-gradient(45deg,#ff7e5f,#feb47b);
    color:#fff;
    font-weight:600;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    transform:scale(1.05);
    box-shadow:0 5px 20px rgba(0,0,0,0.3);
}

/* Back link */
.back{
    display:inline-block;
    margin-top:20px;
    text-decoration:none;
    color:#fff;
    font-size:14px;
}

.back:hover{
    text-decoration:underline;
}

/* Glow */
.container:hover{
    box-shadow:0 0 30px rgba(255,255,255,0.4);
}

</style>

</head>

<body>

<div class="container">

    <h2>🔐 Enter Exam Code</h2>

    <form method="POST">

        <div class="input-box">
            <input type="text" name="exam_code" placeholder="Enter Code" required>
        </div>

        <button type="submit" name="start_exam">🚀 Start Exam</button>

    </form>

    <a href="dashboard.php" class="back">⬅ Back to Dashboard</a>

</div>

</body>
</html>