<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Student Registration | Campus Portal</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {margin:0; padding:0; box-sizing:border-box;}
        body {
            font-family:'Inter',sans-serif;
            background: linear-gradient(135deg,#667eea,#764ba2);
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            padding:1.5rem;
        }
        .register-container {
            max-width:480px;
            width:100%;
            background:#fff;
            border-radius:2rem;
            box-shadow:0 25px 45px -12px rgba(0,0,0,0.35),0 4px 12px rgba(0,0,0,0.1);
            overflow:hidden;
            transition:transform 0.2s ease;
            animation: fadeSlideUp 0.4s ease-out;
        }
        .register-container:hover {transform:translateY(-4px);}
        .form-header {
            background: linear-gradient(112deg,#4f46e5,#7c3aed);
            padding:2rem 1.8rem 1.8rem;
            text-align:center;
            color:white;
        }
        .form-header h2 {font-size:1.9rem;font-weight:700;display:flex;align-items:center;justify-content:center;gap:12px;}
        .form-header h2 i {font-size:2rem;filter:drop-shadow(0 2px 4px rgba(0,0,0,0.2));}
        .form-header p {font-size:0.95rem;opacity:0.88;margin-top:0.5rem;}
        .form-body {padding:2rem 1.8rem;}
        .input-group {margin-bottom:1.5rem;display:flex;flex-direction:column;}
        .input-group label {font-size:0.85rem;font-weight:600;text-transform:uppercase;color:#4b5563;margin-bottom:0.5rem;display:flex;align-items:center;gap:8px;}
        .input-group label i {font-size:0.9rem;color:#7c3aed;width:20px;}
        .input-group input {
            width:100%;padding:0.9rem 1rem;font-size:1rem;border:1.5px solid #e2e8f0;border-radius:1rem;background:#fefefe;outline:none;font-weight:500;color:#1f2937;
            transition: all 0.25s ease;
        }
        .input-group input:focus {border-color:#7c3aed;box-shadow:0 0 0 3px rgba(124,58,237,0.15);background:#fff;}
        .input-group input::placeholder {color:#cbd5e1;font-weight:400;font-size:0.9rem;}
        .hint-text {font-size:0.7rem;color:#6c757d;margin-top:0.4rem;margin-left:0.2rem;}
        .register-btn {
            width:100%;background: linear-gradient(95deg,#4f46e5,#7c3aed);border:none;padding:0.9rem;font-size:1rem;font-weight:700;border-radius:2rem;color:white;cursor:pointer;
            display:flex;justify-content:center;align-items:center;gap:10px;letter-spacing:0.3px;box-shadow:0 8px 14px -6px rgba(79,70,229,0.35);
        }
        .register-btn:hover {background: linear-gradient(95deg,#4338ca,#6d28d9);transform:scale(0.98);box-shadow:0 4px 10px -3px rgba(79,70,229,0.4);}
        .register-btn:active {transform:scale(0.97);}
        .login-redirect {text-align:center;border-top:1px solid #edf2f7;padding-top:1.2rem;margin-top:0.6rem;font-size:0.9rem;}
        .login-redirect a {color:#4f46e5;text-decoration:none;font-weight:600;display:inline-flex;align-items:center;gap:6px;transition: color 0.2s;}
        .login-redirect a:hover {color:#7c3aed;text-decoration:underline;}
        @media(max-width:520px){.form-body{padding:1.5rem;}.form-header{padding:1.5rem 1rem;}.form-header h2{font-size:1.6rem;}.input-group input{padding:0.8rem 0.9rem;}}
        @keyframes fadeSlideUp {from{opacity:0;transform:translateY(30px);}to{opacity:1;transform:translateY(0);}}
    </style>
</head>
<body>

<?php
include("../config.php");

if(isset($_POST['register'])){
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Backend validation: Full Name only letters & spaces
    if(!preg_match("/^[A-Za-z\s]{2,50}$/", $name)){
        echo "<script>alert('Full name should contain only letters and spaces (2-50 chars).');</script>";
    } else {
        // Check if email exists
        $check = mysqli_query($conn,"SELECT * FROM students WHERE email='$email'");
        if(mysqli_num_rows($check) > 0){
            echo "<script>alert('Email already exists');</script>";
        } else {
            $insert = mysqli_query($conn,"INSERT INTO students (name,email,password) VALUES ('$name','$email','$password')");
            if($insert){echo "<script>alert('Registration Successful');</script>";}
            else{echo "<script>alert('Registration Failed');</script>";}
        }
    }
}
?>

<div class="register-container">
    <div class="form-header">
        <h2><i class="fas fa-user-graduate"></i> Student Portal</h2>
        <p>Join our academic community & unlock resources</p>
    </div>
    <div class="form-body">
        <form method="POST" action="">
            <!-- Full Name -->
            <div class="input-group">
                <label for="reg_name"><i class="fas fa-user-circle"></i> FULL NAME</label>
                <input type="text" id="reg_name" name="name" placeholder="e.g., Priya Sharma" required
                    pattern="[A-Za-z\s]{2,50}"
                    title="Full name should only contain letters and spaces, 2-50 characters">
            </div>
            <!-- Email -->
            <div class="input-group">
                <label for="reg_email"><i class="fas fa-envelope"></i> EMAIL ADDRESS</label>
                <input type="email" id="reg_email" name="email" placeholder="student@example.com" required>
            </div>
            <!-- Password -->
            <div class="input-group">
                <label for="reg_password"><i class="fas fa-lock"></i> PASSWORD</label>
                <input type="password" id="reg_password" name="password" placeholder="••••••••" required>
                <div class="hint-text"><i class="fas fa-shield-alt"></i> Use a strong password</div>
            </div>
            <!-- Register Button -->
            <button type="submit" name="register" class="register-btn"><i class="fas fa-arrow-right-to-bracket"></i> Create Account</button>
            <!-- Login link -->
            <div class="login-redirect"><a href="login.php"><i class="fas fa-sign-in-alt"></i> Already have an account? Login</a></div>
        </form>
    </div>
</div>

<script>
document.querySelector('form').addEventListener('submit', function(e){
    const nameInput = document.getElementById('reg_name').value.trim();
    const regex = /^[A-Za-z\s]{2,50}$/;
    if(!regex.test(nameInput)){
        alert('Full name should contain only letters and spaces (2-50 chars).');
        e.preventDefault();
    }
});
</script>

</body>
</html>