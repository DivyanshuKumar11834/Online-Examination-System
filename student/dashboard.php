<?php
session_start();

if(!isset($_SESSION['student_id']))
{
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Student Dashboard</title>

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
    background: linear-gradient(135deg,#667eea,#764ba2);
    display:flex;
    justify-content:center;
    align-items:center;
}

/* Card Container */
.dashboard{
    width:380px;
    padding:35px;
    border-radius:20px;
    background: rgba(255,255,255,0.12);
    backdrop-filter: blur(20px);
    box-shadow: 0 15px 50px rgba(0,0,0,0.4);
    text-align:center;
    color:#fff;
    animation: fadeIn 1s ease-in-out;
}

/* Animation */
@keyframes fadeIn{
    from{
        opacity:0;
        transform: translateY(20px);
    }
    to{
        opacity:1;
        transform: translateY(0);
    }
}

h2{
    margin-bottom:25px;
    font-weight:600;
    letter-spacing:1px;
}

/* Buttons */
.btn{
    display:flex;
    align-items:center;
    justify-content:center;
    gap:10px;
    width:100%;
    padding:12px;
    margin:12px 0;
    border-radius:12px;
    text-decoration:none;
    font-weight:500;
    transition:0.3s;
}

/* Individual Styles */
.profile{
    background: linear-gradient(45deg,#36d1dc,#5b86e5);
}

.exam{
    background: linear-gradient(45deg,#00ff87,#60efff);
    color:#000;
}

.logout{
    background: linear-gradient(45deg,#ff416c,#ff4b2b);
}

/* Hover Effect */
.btn:hover{
    transform: scale(1.08);
    box-shadow:0 10px 30px rgba(0,0,0,0.3);
}

/* Glow Effect */
.dashboard:hover{
    box-shadow:0 0 40px rgba(255,255,255,0.3);
}

/* Footer */
.footer{
    margin-top:20px;
    font-size:12px;
    opacity:0.8;
}

</style>
</head>

<body>

<div class="dashboard">

    <h2>Welcome, <?php echo $_SESSION['student_name']; ?> 👋</h2>

    <a href="profile.php" class="btn profile">👤 My Profile</a>

    <a href="exam_code.php" class="btn exam">📝 Start Exam</a>

    <a href="logout.php" class="btn logout">🚪 Logout</a>

    <div class="footer">
        Online Exam System
    </div>

</div>

</body>
</html>