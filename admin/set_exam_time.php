<?php
session_start();
include("../includes/db.php");
if(!isset($_SESSION['admin_id'])){ header("Location: login.php"); exit; }

$row = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM settings WHERE id=1"));

if(isset($_POST['save'])){
    $time = $_POST['exam_time'];
    mysqli_query($conn,"UPDATE settings SET exam_time='$time' WHERE id=1");
    $msg = "Exam time updated successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Set Exam Time</title>
<style>
body{font-family:Arial;background:#f4f6f9}
form{width:350px;margin:100px auto;background:#fff;padding:30px;border-radius:8px}
input,button{width:100%;padding:10px;margin:10px 0}
button{background:#007bff;color:white;border:none}
</style>
</head>
<body>

<form method="post">
<h2>Set Exam Time</h2>

<?php if(isset($msg)) echo "<p style='color:green'>$msg</p>"; ?>

<input type="number" name="exam_time"
value="<?php echo $row['exam_time']; ?>" required>

<button name="save">Save Time (Minutes)</button>
</form>

</body>
</html>
