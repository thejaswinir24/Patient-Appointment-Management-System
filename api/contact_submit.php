<?php
include '../db_connection.php'; // ensure $conn is correct

$success_msg = '';
$error_msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    $sql = "INSERT INTO general_feedback (name, email, phone, message, created_at) 
            VALUES ('$name', '$email', '$phone', '$message', NOW())";

    if(mysqli_query($conn, $sql)){
        $success_msg = "Thank you! Your feedback has been submitted successfully.";
    } else {
        $error_msg = "Error submitting feedback: " . mysqli_error($conn);
    }

} else {
    $error_msg = "Invalid request method.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Feedback Submission - Patient Appointment System</title>
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
<style>
body {
    font-family: 'Roboto', Arial, sans-serif;
    margin: 0;
    padding: 0;
    background: url('../images/hospital-bg.jpg') no-repeat center center fixed;
    background-size: cover;
    color: #333;
}

.container {
    max-width: 600px;
    margin: 100px auto;
    background-color: rgba(255,255,255,0.95);
    padding: 40px;
    border-radius: 12px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.15);
    text-align: center;
}

h1 {
    color: #004080;
    font-size: 28px;
    margin-bottom: 20px;
}

.success-msg {
    color: green;
    font-weight: 600;
    margin-bottom: 20px;
}

.error-msg {
    color: red;
    font-weight: 600;
    margin-bottom: 20px;
}

a {
    display: inline-block;
    margin-top: 20px;
    text-decoration: none;
    background-color: #004080;
    color: #fff;
    padding: 12px 25px;
    border-radius: 6px;
    font-weight: 600;
    transition: background 0.3s;
}

a:hover {
    background-color: #00264d;
}
</style>
</head>
<body>

<div class="container">
    <h1>Feedback Submission</h1>

    <?php if($success_msg) echo "<p class='success-msg'>$success_msg</p>"; ?>
    <?php if($error_msg) echo "<p class='error-msg'>$error_msg</p>"; ?>

    <a href="../contact.html">Back to Contact Page</a>
</div>

</body>
</html>
