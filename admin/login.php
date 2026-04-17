<?php
session_start();
include("../config.php");

if(isset($_POST['login']))
{
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM admin WHERE username='$username' AND password='$password'");

    if(mysqli_num_rows($query) > 0)
    {
        $row = mysqli_fetch_assoc($query);

        $_SESSION['admin_id'] = $row['id'];
        $_SESSION['admin_username'] = $row['username'];

        header("Location: dashboard.php");
    }
    else
    {
        echo "<script>alert('Invalid Username or Password');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>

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
    display:flex;
    justify-content:center;
    align-items:center;
    background: linear-gradient(135deg,#667eea,#764ba2);
}

/* Login Card */
.login-box{
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(15px);
    padding:40px 30px;
    border-radius:20px;
    width:350px;
    box-shadow:0 15px 50px rgba(0,0,0,0.4);
    text-align:center;
    color:#fff;
    animation: fadeIn 1s ease-in-out;
}

/* Animation */
@keyframes fadeIn{
    from{opacity:0; transform:translateY(20px);}
    to{opacity:1; transform:translateY(0);}
}

.login-box h2{
    margin-bottom:25px;
    font-weight:600;
    letter-spacing:1px;
}

/* Input */
.input-box{
    margin-bottom:20px;
    text-align:left;
}

.input-box label{
    font-size:14px;
    color:#e0e0e0;
}

.input-box input{
    width:100%;
    padding:12px;
    margin-top:5px;
    border:none;
    border-radius:10px;
    outline:none;
    background: rgba(255,255,255,0.2);
    color:#fff;
    font-size:15px;
    transition:0.3s;
}

.input-box input:focus{
    background: rgba(255,255,255,0.3);
}

/* Button */
button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:10px;
    background: linear-gradient(45deg,#ff7e5f,#feb47b);
    color:#fff;
    font-size:16px;
    font-weight:600;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    transform:scale(1.05);
    box-shadow:0 10px 30px rgba(0,0,0,0.4);
}

</style>
</head>
<body>

<div class="login-box">
    <h2>🔑 Admin Login</h2>

    <form method="POST">
        <div class="input-box">
            <label>Username</label>
            <input type="text" name="username" placeholder="Enter your username" required>
        </div>

        <div class="input-box">
            <label>Password</label>
            <input type="password" name="password" placeholder="Enter your password" required>
        </div>

        <button type="submit" name="login">Login</button>
    </form>
</div>

</body>
</html>