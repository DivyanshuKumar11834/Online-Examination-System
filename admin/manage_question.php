<?php
session_start();
include("../config.php");

if(!isset($_SESSION['admin_id']))
{
    header("Location: login.php");
    exit();
}

// DELETE QUESTION
if(isset($_GET['delete']))
{
    $delete_id = $_GET['delete'];

    $delete_query = mysqli_query($conn, "DELETE FROM questions WHERE id='$delete_id'");

    if($delete_query)
    {
        echo "<script>alert('Question Deleted Successfully');</script>";
        echo "<script>window.location='manage_question.php';</script>";
    }
}

// FETCH QUESTIONS WITH EXAM NAME
$query = mysqli_query($conn, "
SELECT questions.*, exam.exam_name 
FROM questions 
JOIN exam ON questions.exam_id = exam.id
ORDER BY questions.id DESC
");

?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Questions</title>

<style>

body{
    margin:0;
    padding:0;
    font-family: Arial;
    background: linear-gradient(135deg, #667eea, #764ba2);
}

.container{
    width: 95%;
    margin: 30px auto;
    background: #fff;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
}

h2{
    text-align:center;
    margin-bottom:20px;
}

table{
    width:100%;
    border-collapse: collapse;
    overflow:hidden;
    border-radius:10px;
}

th{
    background:#667eea;
    color:#fff;
}

th, td{
    padding:12px;
    text-align:center;
    border-bottom:1px solid #ddd;
}

tr:hover{
    background:#f5f5f5;
}

a{
    text-decoration:none;
    padding:6px 12px;
    border-radius:5px;
    font-size:14px;
}

.edit{
    background-color:#28a745;
    color:white;
}

.delete{
    background-color:#dc3545;
    color:white;
}

.edit:hover{
    background:#218838;
}

.delete:hover{
    background:#c82333;
}

.back-btn{
    display:inline-block;
    margin-top:20px;
    padding:10px 15px;
    background:#333;
    color:#fff;
    border-radius:5px;
}

.back-btn:hover{
    background:#000;
}

</style>

</head>
<body>

<div class="container">

<h2>Manage Questions</h2>

<table>

<tr>
<th>ID</th>
<th>Exam Name</th>
<th>Question</th>
<th>Option 1</th>
<th>Option 2</th>
<th>Option 3</th>
<th>Option 4</th>
<th>Correct</th>
<th>Action</th>
</tr>

<?php
while($row = mysqli_fetch_assoc($query))
{
?>

<tr>

<td><?php echo $row['id']; ?></td>
<td><?php echo $row['exam_name']; ?></td>
<td><?php echo $row['question']; ?></td>
<td><?php echo $row['option1']; ?></td>
<td><?php echo $row['option2']; ?></td>
<td><?php echo $row['option3']; ?></td>
<td><?php echo $row['option4']; ?></td>
<td><?php echo $row['correct_option']; ?></td>

<td>
<a class="edit" href="edit_question.php?id=<?php echo $row['id']; ?>">Edit</a>

<a class="delete" 
href="manage_question.php?delete=<?php echo $row['id']; ?>"
onclick="return confirm('Are you sure you want to delete this question?');">
Delete
</a>
</td>

</tr>

<?php
}
?>

</table>

<a class="back-btn" href="dashboard.php">← Back to Dashboard</a>

</div>

</body>
</html>