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

<style>
body {
    margin:0;
    font-family: 'Segoe UI', sans-serif;
    background: #f4f6f9;
}

/* NAVBAR */
.navbar {
    background: linear-gradient(90deg, #4e73df, #224abe);
    padding: 10px 20px;
    display:flex;
    justify-content: space-between;
}

.navbar a {
    color:white;
    text-decoration:none;
    margin-right:15px;
    font-size:15px;
    padding:8px 12px;
    border-radius:5px;
    transition:0.3s;
}

.navbar a:hover {
    background: rgba(255,255,255,0.2);
}

/* CONTAINER */
.container {
    width:95%;
    max-width:1200px;
    margin:30px auto;
}

/* CARD */
.card {
    background:#fff;
    padding:20px;
    border-radius:10px;
    box-shadow:0 8px 20px rgba(0,0,0,0.1);
}

h2 {
    text-align:center;
    margin-bottom:20px;
}

/* TABLE */
table {
    width:100%;
    border-collapse: collapse;
}

th {
    background:#4e73df;
    color:white;
    padding:12px;
}

td {
    padding:12px;
    border-bottom:1px solid #ddd;
    text-align:center;
}

tr:hover {
    background:#f1f5ff;
}

/* BUTTONS */
.btn {
    padding:6px 12px;
    border:none;
    border-radius:5px;
    color:white;
    cursor:pointer;
    font-size:13px;
}

.edit-btn {
    background:#1cc88a;
}

.edit-btn:hover {
    background:#17a673;
}

.delete-btn {
    background:#e74a3b;
}

.delete-btn:hover {
    background:#c0392b;
}

/* RESPONSIVE */
@media(max-width:768px){
    table, thead, tbody, th, td, tr{
        display:block;
    }

    thead{
        display:none;
    }

    tr{
        margin-bottom:15px;
        background:#fff;
        padding:10px;
        border-radius:8px;
        box-shadow:0 5px 10px rgba(0,0,0,0.1);
    }

    td{
        text-align:left;
        padding-left:50%;
        position:relative;
    }

    td:before{
        position:absolute;
        left:10px;
        top:10px;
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
    <div>
        <a href="dashboard.php">Dashboard</a>
        <a href="add_question.php">Add Question</a>
        <a href="view_results.php">View Results</a>
    </div>
    <div>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container">
    <div class="card">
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
                    <button class="btn edit-btn"
                    onclick="window.location.href='edit_question.php?id=<?php echo $row['id']; ?>'">
                    Edit
                    </button>

                    <button class="btn delete-btn"
                    onclick="if(confirm('Are you sure?')){ window.location.href='delete_question.php?id=<?php echo $row['id']; ?>'; }">
                    Delete
                    </button>
                </td>
            </tr>
            <?php } ?>
            </tbody>
        </table>

    </div>
</div>

</body>
</html>