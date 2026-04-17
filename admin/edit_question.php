<?php
session_start();
include("../config.php");

if(!isset($_SESSION['admin_id']))
{
    header("Location: login.php");
}

// Get question ID
$id = $_GET['id'];

// Fetch question data
$query = mysqli_query($conn, "SELECT * FROM questions WHERE id='$id'");
$row = mysqli_fetch_assoc($query);

// Update Question
if(isset($_POST['update']))
{
    $question = $_POST['question'];
    $option1 = $_POST['option1'];
    $option2 = $_POST['option2'];
    $option3 = $_POST['option3'];
    $option4 = $_POST['option4'];
    $correct_option = $_POST['correct_option'];

    mysqli_query($conn, "UPDATE questions SET
        question='$question',
        option1='$option1',
        option2='$option2',
        option3='$option3',
        option4='$option4',
        correct_option='$correct_option'
        WHERE id='$id'
    ");

    echo "<script>alert('Question Updated Successfully');</script>";
    echo "<script>window.location='manage_question.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Question</title>
</head>
<body>

<h2>Edit Question</h2>

<form method="POST">

Question:<br>
<textarea name="question" required><?php echo $row['question']; ?></textarea>

<br><br>

Option 1:<br>
<input type="text" name="option1" value="<?php echo $row['option1']; ?>" required>

<br><br>

Option 2:<br>
<input type="text" name="option2" value="<?php echo $row['option2']; ?>" required>

<br><br>

Option 3:<br>
<input type="text" name="option3" value="<?php echo $row['option3']; ?>" required>

<br><br>

Option 4:<br>
<input type="text" name="option4" value="<?php echo $row['option4']; ?>" required>

<br><br>

Correct Option:<br>
<select name="correct_option">

<option value="option1" <?php if($row['correct_option']=="option1") echo "selected"; ?>>Option 1</option>

<option value="option2" <?php if($row['correct_option']=="option2") echo "selected"; ?>>Option 2</option>

<option value="option3" <?php if($row['correct_option']=="option3") echo "selected"; ?>>Option 3</option>

<option value="option4" <?php if($row['correct_option']=="option4") echo "selected"; ?>>Option 4</option>

</select>

<br><br>

<button type="submit" name="update">Update Question</button>

</form>

<br>

<a href="manage_question.php">Back</a>

</body>
</html>
