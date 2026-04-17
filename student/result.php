<?php
session_start();

if(!isset($_SESSION['student_id']))
{
    header("Location: login.php");
    exit();
}

if(!isset($_SESSION['score']) || !isset($_SESSION['total']))
{
    header("Location: dashboard.php");
    exit();
}

$score = $_SESSION['score'];
$total = $_SESSION['total'];

$percentage = 0;

if($total > 0)
{
    $percentage = ($score / $total) * 100;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Exam Result</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background: linear-gradient(135deg,#667eea,#764ba2);
    color:#fff;
    padding:20px;
}

.result-box{
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(15px);
    padding:30px;
    border-radius:20px;
    width:350px;
    text-align:center;
    box-shadow:0 10px 40px rgba(0,0,0,0.4);
    animation: fadeIn 1s ease-in-out;
}

/* Animation */
@keyframes fadeIn{
    from{opacity:0; transform:translateY(20px);}
    to{opacity:1; transform:translateY(0);}
}

h2{
    margin-bottom:25px;
    font-weight:600;
}

p{
    margin:10px 0;
    font-size:16px;
}

.status-pass{
    color:#00ff9d;
    font-weight:600;
    font-size:18px;
}

.status-fail{
    color:#ff4b5c;
    font-weight:600;
    font-size:18px;
}

/* Buttons */
a, button{
    display:inline-block;
    margin:10px 5px 0 5px;
    padding:12px 25px;
    border-radius:10px;
    font-weight:600;
    text-decoration:none;
    cursor:pointer;
    border:none;
    transition:0.3s;
}

a{
    background: linear-gradient(45deg,#36d1dc,#5b86e5);
    color:#fff;
}

a:hover{
    transform:scale(1.05);
    box-shadow:0 5px 20px rgba(0,0,0,0.3);
}

button{
    background: linear-gradient(45deg,#ff7e5f,#feb47b);
    color:#fff;
}

button:hover{
    transform:scale(1.05);
    box-shadow:0 5px 20px rgba(0,0,0,0.3);
}

</style>

</head>
<body>

<div class="result-box">

<h2>🎯 Exam Result</h2>

<p><b>Total Questions:</b> <?php echo $total; ?></p>
<p><b>Correct Answers:</b> <?php echo $score; ?></p>
<p><b>Wrong Answers:</b> <?php echo $total - $score; ?></p>
<p><b>Percentage:</b> <?php echo number_format($percentage, 2); ?>%</p>

<?php
if($percentage >= 50)
{
    echo "<p class='status-pass'>✅ Status: PASS</p>";
}
else
{
    echo "<p class='status-fail'>❌ Status: FAIL</p>";
}
?>

<a href="dashboard.php">⬅ Back to Dashboard</a>

<br>

<button onclick="downloadResult()">📥 Download Result</button>

</div>

<script>
function downloadResult() {
    var printContents = document.querySelector(".result-box").innerHTML;
    var originalContents = document.body.innerHTML;

    document.body.innerHTML = printContents;
    window.print();
    document.body.innerHTML = originalContents;
}
</script>

</body>
</html>