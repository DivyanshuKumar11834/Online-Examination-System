<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
<title>Online Examination System</title>

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins', sans-serif;
}

/* BODY */
body{
    background: linear-gradient(120deg,#667eea,#764ba2);
    min-height:100vh;
    color:#fff;
}

/* NAVBAR */
.navbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:18px 60px;
    background:rgba(0,0,0,0.3);
}
.navbar .logo{
    font-size:22px;
    font-weight:700;
}
.navbar a{
    color:#fff;
    text-decoration:none;
    margin-left:25px;
    font-weight:500;
    transition:0.3s;
}
.navbar a:hover{
    color:#ffd369;
}

/* HERO SECTION */
.hero{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:80px 60px;
    flex-wrap:wrap;
}
.hero-text{
    max-width:600px;
    animation:slideLeft 1.2s ease;
}
.hero-text h1{
    font-size:48px;
    margin-bottom:20px;
}
.hero-text p{
    font-size:18px;
    opacity:0.9;
    margin-bottom:30px;
}
.hero-text button{
    padding:14px 30px;
    border:none;
    border-radius:30px;
    background:#ffd369;
    color:#000;
    font-size:16px;
    font-weight:600;
    cursor:pointer;
    transition:0.3s;
}
.hero-text button:hover{
    background:#fff;
}

/* HERO IMAGE */
.hero-img{
    animation:float 3s ease-in-out infinite;
}
.hero-img img{
    width:420px;
    max-width:100%;
}

/* CARDS SECTION */
.cards{
    display:flex;
    justify-content:center;
    gap:30px;
    padding:40px 60px 80px;
    flex-wrap:wrap;
}
.card{
    background:rgba(255,255,255,0.15);
    backdrop-filter:blur(10px);
    border-radius:20px;
    width:280px;
    padding:30px;
    text-align:center;
    box-shadow:0 10px 30px rgba(0,0,0,0.3);
    transition:0.4s;
}
.card:hover{
    transform:translateY(-12px) scale(1.03);
}
.card img{
    width:70px;
    margin-bottom:15px;
}
.card h3{
    margin-bottom:10px;
}
.card p{
    font-size:14px;
    opacity:0.9;
    margin-bottom:20px;
}
.card button{
    padding:10px 22px;
    border:none;
    border-radius:20px;
    background:#4CAF50;
    color:#fff;
    cursor:pointer;
    transition:0.3s;
}
.card button:hover{
    background:#43a047;
}

/* ANIMATIONS */
@keyframes float{
    0%{transform:translateY(0);}
    50%{transform:translateY(-15px);}
    100%{transform:translateY(0);}
}
@keyframes slideLeft{
    from{opacity:0; transform:translateX(-50px);}
    to{opacity:1; transform:translateX(0);}
}

/* RESPONSIVE */
@media(max-width:900px){
    .hero{
        text-align:center;
        justify-content:center;
    }
    .hero-text{
        margin-bottom:40px;
    }
    .navbar{
        flex-direction:column;
        gap:10px;
    }
}
</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="logo">📘 Online Exam</div>
    <div>
        <a href="index.php">Home</a>
        <?php if(isset($_SESSION['student_id'])){ ?>
            <a href="student/profile.php">Profile</a>
            <a href="student/logout.php">Logout</a>
        <?php }else{ ?>
            <a href="student/register.php">Student Register</a>
            <a href="student/login.php">Student Login</a>
        <?php } ?>
        <a href="admin/login.php">Admin</a>
    </div>
</div>

<!-- HERO -->
<div class="hero">
    <div class="hero-text">
        <h1>Online Examination System</h1>
        <p>
            A smart platform where students can take exams online
            and admins can manage questions & results easily.
        </p>
        <button onclick="window.location.href='student/register.php'">
            Get Started 🚀
        </button>
    </div>

    <div class="hero-img">
        <!-- image optional -->
        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png">
    </div>
</div>

<!-- CARDS -->
<div class="cards">

    <div class="card">
        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135810.png">
        <h3>Student Panel</h3>
        <p>Register, login, take exams and view your results easily.</p>
        <button onclick="window.location.href='student/login.php'">Student Login</button>
    </div>

    <div class="card">
        <img src="https://cdn-icons-png.flaticon.com/512/942/942799.png">
        <h3>Online Exam</h3>
        <p>MCQ based exam with automatic score calculation.</p>
        <button onclick="alert('Login first to take exam')">Take Exam</button>
    </div>

    <div class="card">
        <img src="https://cdn-icons-png.flaticon.com/512/1828/1828673.png">
        <h3>Admin Panel</h3>
        <p>Add, edit questions and view student exam results.</p>
        <button onclick="window.location.href='admin/login.php'">Admin Login</button>
    </div>

</div>

</body>
</html>
