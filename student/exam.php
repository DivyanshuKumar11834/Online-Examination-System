<?php
session_start();
include("../config.php");

// Check student login
if(!isset($_SESSION['student_id']))
{
    header("Location: login.php");
    exit();
}

// Check exam session
if(!isset($_SESSION['exam_id']))
{
    header("Location: exam_code.php");
    exit();
}

$exam_id = $_SESSION['exam_id'];
$exam_name = $_SESSION['exam_name'];
$exam_time = $_SESSION['exam_time'];

// Fetch questions
$query = mysqli_query($conn, "SELECT * FROM questions WHERE exam_id='$exam_id'");
?>

<!DOCTYPE html>
<html>
<head>
<title>Exam</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<script>
// Convert minutes to seconds
var totalTime = <?php echo $exam_time; ?> * 60;

function startTimer()
{
    var timer = setInterval(function()
    {
        var minutes = Math.floor(totalTime / 60);
        var seconds = totalTime % 60;

        if(seconds < 10)
        {
            seconds = "0" + seconds;
        }

        document.getElementById("timer").innerHTML =
        "⏰ Time Left: " + minutes + ":" + seconds;

        totalTime--;

        if(totalTime < 0)
        {
            clearInterval(timer);

            alert("Time is up! Exam will be submitted automatically.");

            document.getElementById("examForm").submit();
        }

    }, 1000);
}

window.onload = startTimer;
</script>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    background: linear-gradient(135deg,#667eea,#764ba2);
    color:#fff;
    min-height:100vh;
    padding:20px;
}

/* Header */
h2{
    text-align:center;
    margin-bottom:20px;
    font-weight:600;
}

/* Timer */
.timer{
    text-align:center;
    font-size:22px;
    font-weight:700;
    color:#ff6b6b;
    margin-bottom:30px;
}

/* Question card */
.question-box{
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(10px);
    padding:20px;
    margin-bottom:20px;
    border-radius:15px;
    box-shadow:0 8px 25px rgba(0,0,0,0.3);
}

.question-box p{
    font-weight:500;
    margin-bottom:10px;
}

.question-box input[type="radio"]{
    margin-right:10px;
}

/* Submit button */
button{
    display:block;
    width:100%;
    padding:15px;
    font-size:16px;
    font-weight:600;
    border:none;
    border-radius:12px;
    background: linear-gradient(45deg,#ff7e5f,#feb47b);
    color:#fff;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    transform:scale(1.05);
    box-shadow:0 8px 30px rgba(0,0,0,0.4);
}

/* Form container */
#examForm{
    max-width:700px;
    margin:auto;
}

</style>

</head>
<body>

<h2>📝 Exam: <?php echo $exam_name; ?></h2>

<div class="timer" id="timer"></div>

<form action="submit_exam.php" method="POST" id="examForm">

<?php
$i = 1;
while($row = mysqli_fetch_assoc($query))
{
?>
<div class="question-box">
    <p><b>Q<?php echo $i; ?>. <?php echo $row['question']; ?></b></p>

    <label><input type="radio" name="answer[<?php echo $row['id']; ?>]" value="option1"> <?php echo $row['option1']; ?></label><br>
    <label><input type="radio" name="answer[<?php echo $row['id']; ?>]" value="option2"> <?php echo $row['option2']; ?></label><br>
    <label><input type="radio" name="answer[<?php echo $row['id']; ?>]" value="option3"> <?php echo $row['option3']; ?></label><br>
    <label><input type="radio" name="answer[<?php echo $row['id']; ?>]" value="option4"> <?php echo $row['option4']; ?></label>
</div>
<?php
$i++;
}
?>

<button type="submit">✅ Submit Exam</button>

</form>

</body>
</html>