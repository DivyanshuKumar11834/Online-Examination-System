<?php
session_start();
include("../config.php");

if(!isset($_SESSION['admin_id']))
{
    header("Location: login.php");   
    exit();
}

// ================= MANUAL ADD =================
if(isset($_POST['add_question']))
{
    $exam_id = $_POST['exam_id'];

    $question = mysqli_real_escape_string($conn, $_POST['question']);
    $option1 = mysqli_real_escape_string($conn, $_POST['option1']);
    $option2 = mysqli_real_escape_string($conn, $_POST['option2']);
    $option3 = mysqli_real_escape_string($conn, $_POST['option3']);
    $option4 = mysqli_real_escape_string($conn, $_POST['option4']);
    $correct_option = mysqli_real_escape_string($conn, $_POST['correct_option']);

    mysqli_query($conn, "INSERT INTO questions 
    (exam_id, question, option1, option2, option3, option4, correct_option)
    VALUES
    ('$exam_id','$question','$option1','$option2','$option3','$option4','$correct_option')");

    echo "<script>alert('Question Added Successfully');</script>";
}

// ================= FILE UPLOAD (TXT + CSV) =================
if(isset($_POST['upload_file']))
{
    $exam_id = $_POST['exam_id'];

    $fileName = $_FILES['file']['name'];
    $fileTmp  = $_FILES['file']['tmp_name'];
    $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    $count = 0;

    // ================= TXT =================
    if($ext == "txt")
    {
        $lines = file($fileTmp);

        foreach($lines as $line)
        {
            $line = trim($line);
            if(empty($line)) continue;

            $data = explode("|", $line);

            if(count($data) < 6) continue;

            $question = mysqli_real_escape_string($conn, trim($data[0]));
            $option1  = mysqli_real_escape_string($conn, trim($data[1]));
            $option2  = mysqli_real_escape_string($conn, trim($data[2]));
            $option3  = mysqli_real_escape_string($conn, trim($data[3]));
            $option4  = mysqli_real_escape_string($conn, trim($data[4]));
            $correct  = mysqli_real_escape_string($conn, trim($data[5]));

            mysqli_query($conn, "INSERT INTO questions 
            (exam_id, question, option1, option2, option3, option4, correct_option)
            VALUES
            ('$exam_id','$question','$option1','$option2','$option3','$option4','$correct')");

            $count++;
        }
    }

    // ================= CSV =================
    elseif($ext == "csv")
    {
        $file = fopen($fileTmp, "r");

        while(($data = fgetcsv($file, 1000, ",")) !== FALSE)
        {
            // Skip header row
            if(strtolower($data[0]) == "question") continue;

            $question = mysqli_real_escape_string($conn, trim($data[0]));
            $option1  = mysqli_real_escape_string($conn, trim($data[1]));
            $option2  = mysqli_real_escape_string($conn, trim($data[2]));
            $option3  = mysqli_real_escape_string($conn, trim($data[3]));
            $option4  = mysqli_real_escape_string($conn, trim($data[4]));
            $correct  = mysqli_real_escape_string($conn, trim($data[5]));

            if($question == "") continue;

            mysqli_query($conn, "INSERT INTO questions 
            (exam_id, question, option1, option2, option3, option4, correct_option)
            VALUES
            ('$exam_id','$question','$option1','$option2','$option3','$option4','$correct')");

            $count++;
        }

        fclose($file);
    }

    else
    {
        echo "<script>alert('Only TXT and CSV files allowed');</script>";
        exit();
    }

    echo "<script>alert('$count Questions Uploaded Successfully');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Question</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    background: linear-gradient(135deg,#36d1dc,#5b86e5);
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:flex-start;
    padding:40px 20px;
    color: #ffffff; /* Default text color */
}

/* Card */
.container{
    width:100%;
    max-width:600px;
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(15px);
    padding:30px;
    border-radius:20px;
    box-shadow:0 15px 40px rgba(0,0,0,0.4);
    color:#fff; /* Text color inside card */
    animation: fadeIn 1s ease-in-out;
}

/* Animation */
@keyframes fadeIn{
    from{opacity:0; transform:translateY(20px);}
    to{opacity:1; transform:translateY(0);}
}

h2{
    text-align:center;
    margin-bottom:25px;
    font-weight:600;
    color:#ffffff; /* Heading color */
}

/* Form inputs */
input, textarea, select{
    width:100%;
    padding:12px;
    margin:10px 0;
    border:none;
    border-radius:12px;
    outline:none;
    background: rgba(255,255,255,0.2);
    color:#ffffff; /* Input text color */
    font-size:15px;
    transition:0.3s;
}

input::placeholder, textarea::placeholder{
    color: rgba(255,255,255,0.7); /* Placeholder text color */
}

select option{
    color: #000000; /* Dropdown options text color */
}

/* Buttons */
button{
    width:100%;
    padding:15px;
    margin-top:10px;
    border:none;
    border-radius:12px;
    background: linear-gradient(45deg,#ff7e5f,#feb47b);
    color:#ffffff; /* Button text color */
    font-size:16px;
    font-weight:600;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    transform:scale(1.03);
    box-shadow:0 10px 30px rgba(0,0,0,0.4);
}

hr{
    border:none;
    border-top:1px solid rgba(255,255,255,0.3);
    margin:25px 0;
}
</style>

</head>
<body>

<div class="container">

<h2>➕ Add Question</h2>

<!-- MANUAL -->
<form method="POST">

<select name="exam_id" required>
<option value="">Select Exam</option>
<?php
$res1 = mysqli_query($conn, "SELECT * FROM exam");
while($row = mysqli_fetch_assoc($res1)){
?>
<option value="<?php echo $row['id']; ?>">
<?php echo $row['exam_name']; ?>
</option>
<?php } ?>
</select>

<textarea name="question" placeholder="Enter Question" required></textarea>

<input type="text" name="option1" placeholder="Option 1" required>
<input type="text" name="option2" placeholder="Option 2" required>
<input type="text" name="option3" placeholder="Option 3" required>
<input type="text" name="option4" placeholder="Option 4" required>

<select name="correct_option" required>
<option value="">Select Correct Option</option>
<option value="option1">Option 1</option>
<option value="option2">Option 2</option>
<option value="option3">Option 3</option>
<option value="option4">Option 4</option>
</select>

<button name="add_question">Add Question</button>

</form>

<hr>

<!-- BULK UPLOAD -->
<form method="POST" enctype="multipart/form-data">

<select name="exam_id" required>
<option value="">Select Exam</option>
<?php
$res2 = mysqli_query($conn, "SELECT * FROM exam");
while($row = mysqli_fetch_assoc($res2)){
?>
<option value="<?php echo $row['id']; ?>">
<?php echo $row['exam_name']; ?>
</option>
<?php } ?>
</select>

<input type="file" name="file" required>

<button name="upload_file">Upload File (TXT / CSV)</button>

</form>

</div>

</body>
</html>