<?php
session_start();
include("../config.php");

if(!isset($_SESSION['admin_id']))
{
    header("Location: login.php");
}

// Generate random exam code
function generateCode($length = 6)
{
    return substr(str_shuffle("ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789"), 0, $length);
}

if(isset($_POST['create_exam']))
{
    $exam_name = $_POST['exam_name'];
    $exam_time = $_POST['exam_time'];
    $exam_code = generateCode();

    $insert = mysqli_query($conn, "INSERT INTO exam (exam_name, exam_time, exam_code)
    VALUES ('$exam_name', '$exam_time', '$exam_code')");

    if($insert)
    {
        echo "<script>alert('Exam Created Successfully. Exam Code: $exam_code');</script>";
    }
    else
    {
        echo "<script>alert('Failed to create exam');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Create Exam</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
* {
    margin:0; padding:0; box-sizing:border-box; font-family:'Poppins',sans-serif;
}
body {
    background: linear-gradient(135deg,#667eea,#764ba2);
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    padding:20px;
    color:#fff;
}

/* Card */
.container {
    width:100%; max-width:450px;
}
.card {
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(15px);
    padding:30px;
    border-radius:20px;
    box-shadow:0 15px 40px rgba(0,0,0,0.4);
    text-align:center;
    animation: fadeIn 1s ease-in-out;
}
@keyframes fadeIn {
    from{opacity:0; transform:translateY(20px);}
    to{opacity:1; transform:translateY(0);}
}
h2 {
    margin-bottom:25px;
    font-weight:600;
}

/* Inputs */
input {
    width:100%; padding:12px; margin:10px 0 20px 0;
    border:none; border-radius:12px; outline:none;
    background: rgba(255,255,255,0.2); color:#fff; font-size:15px;
    transition:0.3s;
}
input:focus { background: rgba(255,255,255,0.3); }

/* Button */
button {
    width:100%; padding:15px; border:none; border-radius:12px;
    background: linear-gradient(45deg,#ff7e5f,#feb47b);
    color:#fff; font-size:16px; font-weight:600; cursor:pointer;
    transition:0.3s;
}
button:hover {
    transform:scale(1.05);
    box-shadow:0 10px 30px rgba(0,0,0,0.4);
}

/* Back Link */
.back {
    display:block; margin-top:20px; color:#fff; font-weight:600; text-decoration:none;
    transition:0.3s;
}
.back:hover { color:#ffeb3b; }
</style>

</head>
<body>

<div class="container">
    <div class="card">
        <h2>📝 Create Exam</h2>
        <form method="POST">
            <label>Exam Name:</label>
            <input type="text" name="exam_name" placeholder="Enter exam name" required>

            <label>Exam Time (in minutes):</label>
            <input type="number" name="exam_time" placeholder="Enter time in minutes" required>

            <button type="submit" name="create_exam">Create Exam</button>
        </form>

        <a href="dashboard.php" class="back">← Back to Dashboard</a>
    </div>
</div>

</body>
</html>