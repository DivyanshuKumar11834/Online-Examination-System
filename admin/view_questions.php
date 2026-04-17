<?php
session_start();
include("../includes/db.php");
if(!isset($_SESSION['admin_id'])){ header("Location: login.php"); exit; }

$questions = mysqli_query($conn, "SELECT * FROM questions ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Questions</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background:#f2f2f2;
            margin:0;
            padding:0;
        }
        .navbar {
            background:#333;
            overflow:hidden;
        }
        .navbar a {
            float:left;
            display:block;
            color:white;
            text-align:center;
            padding:14px 20px;
            text-decoration:none;
        }
        .navbar a:hover {
            background:#ddd;
            color:black;
        }
        .container {
            width: 95%;
            max-width:1200px;
            margin:auto;
            padding:40px 20px;
        }
        h2 {
            text-align:center;
            margin-bottom:30px;
            color:#333;
        }
        table {
            width:100%;
            border-collapse:collapse;
            background:#fff;
            box-shadow:0 0 15px rgba(0,0,0,0.1);
            border-radius:8px;
            overflow:hidden;
        }
        th, td {
            padding:12px 15px;
            text-align:center;
            border-bottom:1px solid #ddd;
        }
        th {
            background-color:#4CAF50;
            color:white;
        }
        tr:hover {
            background-color:#f1f1f1;
        }
        button {
            padding:6px 14px;
            margin:2px;
            border:none;
            border-radius:5px;
            background-color:#4CAF50;
            color:white;
            cursor:pointer;
            font-size:14px;
        }
        button:hover {
            background-color:#45a049;
        }
        @media screen and (max-width:768px){
            table, thead, tbody, th, td, tr{
                display:block;
            }
            th{
                text-align:left;
            }
            td{
                text-align:left;
                padding:10px;
                border:none;
                border-bottom:1px solid #ddd;
                position:relative;
                padding-left:50%;
            }
            td:before{
                position:absolute;
                top:10px;
                left:10px;
                width:45%;
                white-space:nowrap;
                font-weight:bold;
            }
            td:nth-of-type(1):before { content:"#"; }
            td:nth-of-type(2):before { content:"Question"; }
            td:nth-of-type(3):before { content:"Option1"; }
            td:nth-of-type(4):before { content:"Option2"; }
            td:nth-of-type(5):before { content:"Option3"; }
            td:nth-of-type(6):before { content:"Option4"; }
            td:nth-of-type(7):before { content:"Correct"; }
            td:nth-of-type(8):before { content:"Actions"; }
        }
    </style>
</head>
<body>

<!-- Navbar -->
<div class="navbar">
    <a href="dashboard.php">Dashboard</a>
    <a href="add_question.php">Add Question</a>
    <a href="view_results.php">View Results</a>
    <a href="logout.php">Logout</a>
</div>

<div class="container">
    <h2>Manage Questions</h2>
    <table>
        <thead>
        <tr>
            <th>#</th>
            <th>Question</th>
            <th>Option1</th>
            <th>Option2</th>
            <th>Option3</th>
            <th>Option4</th>
            <th>Correct</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        <?php $i=1; while($row=mysqli_fetch_assoc($questions)){ ?>
        <tr>
            <td><?php echo $i++; ?></td>
            <td><?php echo htmlspecialchars($row['question']); ?></td>
            <td><?php echo htmlspecialchars($row['option1']); ?></td>
            <td><?php echo htmlspecialchars($row['option2']); ?></td>
            <td><?php echo htmlspecialchars($row['option3']); ?></td>
            <td><?php echo htmlspecialchars($row['option4']); ?></td>
            <td><?php echo htmlspecialchars($row['correct_option']); ?></td>
            <td>
                <button onclick="window.location.href='edit_question.php?id=<?php echo $row['id']; ?>'">Edit</button>
                <button onclick="if(confirm('Are you sure?')){ window.location.href='delete_question.php?id=<?php echo $row['id']; ?>'; }">Delete</button>
            </td>
        </tr>
        <?php } ?>
        </tbody>
    </table>
</div>

</body>
</html>
