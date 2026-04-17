<?php
session_start();
include("../config.php");

// Check login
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

$student_id = $_SESSION['student_id'];
$exam_id = $_SESSION['exam_id'];

// Check answers submitted
if(!isset($_POST['answer']))
{
    echo "<script>alert('No answers submitted');</script>";
    echo "<script>window.location='dashboard.php';</script>";
    exit();
}

$answers = $_POST['answer'];

$score = 0;

// Get total questions from database
$total_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM questions WHERE exam_id='$exam_id'");
$total_row = mysqli_fetch_assoc($total_query);
$total = $total_row['total'];

// Check each answer
foreach($answers as $question_id => $selected_option)
{
    $query = mysqli_query($conn, "SELECT correct_option FROM questions WHERE id='$question_id' AND exam_id='$exam_id'");
    
    if(mysqli_num_rows($query) > 0)
    {
        $row = mysqli_fetch_assoc($query);

        if($row['correct_option'] == $selected_option)
        {
            $score++;
        }
    }
}

// Save result in database
$insert = mysqli_query($conn, "
INSERT INTO results (student_id, exam_id, score, total)
VALUES ('$student_id', '$exam_id', '$score', '$total')
");

// Store in session
$_SESSION['score'] = $score;
$_SESSION['total'] = $total;

// Clear exam session
unset($_SESSION['exam_id']);

// Redirect to result page
header("Location: result.php");
exit();
?>
