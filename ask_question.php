<?php
session_start();
if(!isset($_SESSION['patient_id'])){
    header("Location: patient_login.php");
    exit;
}

include 'db.connection.php';

$patient_id = $_SESSION['patient_id'];

// Fetch doctors list (you can also fetch only doctors patient has appointments with)
$doctor_res = mysqli_query($conn, "SELECT doctor_id, name, specialization FROM doctor ORDER BY name ASC");

$msg = "";

// Handle form submission
if(isset($_POST['submit_question'])){
    $doctor_id = $_POST['doctor_id'];
    $question = mysqli_real_escape_string($conn, $_POST['question']);

    $sql = "INSERT INTO patient_questions (patient_id, doctor_id, question) VALUES ('$patient_id', '$doctor_id', '$question')";
    if(mysqli_query($conn, $sql)){
        $msg = "Your question has been sent to the doctor!";
    } else {
        $msg = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Ask a Question</title>
<style>
body { font-family: Arial; padding: 40px; background: #f2f2f2; }
form { background: #fff; padding: 20px; border-radius: 10px; max-width: 500px; margin:auto; box-shadow:0 3px 8px rgba(0,0,0,0.2);}
label { font-weight: bold; display:block; margin-top:15px; }
select, textarea { width:100%; padding:10px; margin-top:5px; border-radius:5px; border:1px solid #ccc; }
button { margin-top:15px; padding:10px 20px; background:#007bff; color:#fff; border:none; border-radius:5px; cursor:pointer;}
button:hover { background:#0056b3;}
.message { margin-top:10px; color:green; font-weight:bold;}
</style>
</head>
<body>

<h2>Ask a Question to Your Doctor</h2>

<form method="post">
    <?php if($msg) echo "<div class='message'>$msg</div>"; ?>
    
    <label for="doctor_id">Select Doctor</label>
    <select name="doctor_id" required>
        <option value="">-- Select Doctor --</option>
        <?php
        while($doctor = mysqli_fetch_assoc($doctor_res)){
            echo "<option value='".$doctor['doctor_id']."'>".$doctor['name']." (".$doctor['specialization'].")</option>";
        }
        ?>
    </select>

    <label for="question">Your Question</label>
    <textarea name="question" rows="5" placeholder="Type your question..." required></textarea>

    <button type="submit" name="submit_question">Send Question</button>
</form>

</body>
</html>
