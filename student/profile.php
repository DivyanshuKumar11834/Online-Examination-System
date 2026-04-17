<?php
session_start();
include("../config.php");

if(!isset($_SESSION['student_id'])){
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];

// Fetch student info
$student_query = mysqli_query($conn, "SELECT * FROM students WHERE id='$student_id'");
$student = mysqli_fetch_assoc($student_query);

// Fetch attempted exams with exam name
$results_query = mysqli_query($conn, "
    SELECT r.*, e.exam_name 
    FROM results r 
    JOIN exam e ON r.exam_id = e.id 
    WHERE r.student_id='$student_id'
    ORDER BY r.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Student Profile</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    background: linear-gradient(135deg,#667eea,#764ba2);
    min-height:100vh;
    padding:30px;
    color:#fff;
}

/* Container */
.container{
    max-width:1000px;
    margin:auto;
}

/* Profile Card */
.profile-card{
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(15px);
    padding:25px;
    border-radius:15px;
    box-shadow:0 10px 40px rgba(0,0,0,0.3);
    margin-bottom:30px;
}

.profile-card h2{
    margin-bottom:10px;
}

.profile-card p{
    font-size:15px;
}

/* Table Card */
.table-card{
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(15px);
    padding:20px;
    border-radius:15px;
    box-shadow:0 10px 40px rgba(0,0,0,0.3);
}

/* Table Styling */
table{
    width:100%;
    border-collapse: collapse;
    margin-top:15px;
    overflow:hidden;
    border-radius:10px;
}

th{
    background: rgba(0,0,0,0.6);
    padding:12px;
}

td{
    background: rgba(255,255,255,0.1);
    padding:10px;
}

tr:hover td{
    background: rgba(255,255,255,0.2);
}

/* Pass/Fail Colors */
.pass{
    color:#00ff9d;
    font-weight:600;
}

.fail{
    color:#ff4b5c;
    font-weight:600;
}

/* Button */
.back-btn{
    display:inline-block;
    margin-top:25px;
    padding:10px 20px;
    border-radius:8px;
    background: linear-gradient(45deg,#ff7e5f,#feb47b);
    color:#fff;
    text-decoration:none;
    transition:0.3s;
}

.back-btn:hover{
    transform:scale(1.05);
    box-shadow:0 5px 20px rgba(0,0,0,0.3);
}

</style>
</head>

<body>

<div class="container">

    <!-- Profile -->
    <div class="profile-card">
        <h2>👋 Welcome, <?php echo $student['name']; ?></h2>
        <p><b>Email:</b> <?php echo $student['email']; ?></p>
    </div>

    <!-- Results -->
    <div class="table-card">

        <h3>📊 Attempted Exams</h3>

        <?php if(mysqli_num_rows($results_query) > 0){ ?>

        <table>
        <tr>
            <th>Exam Name</th>
            <th>Score</th>
            <th>Total</th>
            <th>Percentage</th>
            <th>Result</th>
            <th>Date</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($results_query)){ 
            $percentage = 0;
            if($row['total'] > 0){
                $percentage = ($row['score'] / $row['total']) * 100;
            }
        ?>
        <tr>
            <td><?php echo $row['exam_name']; ?></td>
            <td><?php echo $row['score']; ?></td>
            <td><?php echo $row['total']; ?></td>
            <td><?php echo number_format($percentage,2); ?>%</td>
            <td class="<?php echo ($percentage >= 50) ? 'pass' : 'fail'; ?>">
                <?php echo ($percentage >= 50) ? "Pass" : "Fail"; ?>
            </td>
            <td><?php echo isset($row['created_at']) ? $row['created_at'] : '-'; ?></td>
        </tr>
        <?php } ?>

        </table>

        <?php } else { ?>

        <p style="margin-top:15px;">No exams attempted yet.</p>

        <?php } ?>

    </div>

    <a href="dashboard.php" class="back-btn">⬅ Back to Dashboard</a>

</div>

</body>
</html>