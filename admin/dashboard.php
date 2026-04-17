<?php
session_start();

if(!isset($_SESSION['admin_id']))
{
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>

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
}

/* Header */
.header{
    background: rgba(0,0,0,0.6);
    color: #fff;
    padding: 20px;
    text-align: center;
    font-size: 24px;
    font-weight:600;
    letter-spacing:1px;
    box-shadow:0 5px 15px rgba(0,0,0,0.3);
}

/* Container */
.container{
    width: 90%;
    max-width:900px;
    margin: 40px auto;
    text-align: center;
}

/* Card */
.card{
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(15px);
    padding: 30px;
    border-radius: 20px;
    box-shadow:0 15px 40px rgba(0,0,0,0.4);
    animation: fadeIn 1s ease-in-out;
}

/* Animation */
@keyframes fadeIn{
    from{opacity:0; transform:translateY(20px);}
    to{opacity:1; transform:translateY(0);}
}

h2{
    margin-bottom: 30px;
    color:#fff;
}

/* Menu buttons */
.menu a{
    display:inline-block;
    margin: 10px 15px;
    padding:15px 30px;
    text-decoration:none;
    color:#fff;
    font-weight:600;
    border-radius:12px;
    transition:0.3s;
    box-shadow:0 5px 20px rgba(0,0,0,0.3);
}

/* Button colors */
.create{ background: linear-gradient(45deg,#3498db,#5dade2);}
.add{ background: linear-gradient(45deg,#27ae60,#2ecc71);}
.manage{ background: linear-gradient(45deg,#f39c12,#f1c40f);}
.result{ background: linear-gradient(45deg,#8e44ad,#9b59b6);}
.logout{ background: linear-gradient(45deg,#e74c3c,#ff6b6b);}

/* Hover effects */
.menu a:hover{
    transform:scale(1.05);
    box-shadow:0 8px 30px rgba(0,0,0,0.5);
}

</style>
</head>
<body>

<div class="header">
    Admin Panel
</div>

<div class="container">
    <div class="card">
        <h2>Welcome Admin: <?php echo $_SESSION['admin_username']; ?></h2>

        <div class="menu">
            <a href="create_exam.php" class="create">Create Exam</a>
            <a href="add_question.php" class="add">Add Question</a>
            <a href="manage_question.php" class="manage">Manage Questions</a>
            <a href="view_results.php" class="result">View Results</a>
            <a href="logout.php" class="logout">Logout</a>
        </div>
    </div>
</div>

</body>
</html>