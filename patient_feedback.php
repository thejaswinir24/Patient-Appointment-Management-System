<?php
session_start();
include 'db.connection.php'; // fixed filename: should be db_connection.php not db.connection.php

if(!isset($_SESSION['patient_id'])){
    header("Location: patient_login.php");
    exit;
}

$patient_id = $_SESSION['patient_id'];
$patient_name = $_SESSION['patient_name'];

// Fetch all doctors for dropdown
$doctor_query = mysqli_query($conn, "SELECT doctor_id, name, specialization FROM doctor");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Patient Feedback</title>
<style>
body {
    font-family: 'Roboto', Arial, sans-serif;
    background: linear-gradient(rgba(255,255,255,0.9), rgba(255,255,255,0.9)), url('images/hospital_bg.jpg') no-repeat center center fixed;
    background-size: cover;
    margin:0; padding:0;
}

header {
    background-color: #004080;
    color: #fff;
    padding: 25px 0;
    text-align: center;
    font-size: 28px;
    font-weight: 700;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}

form {
    background-color: #fff;
    padding: 40px 30px;
    border-radius: 12px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.1);
    max-width: 550px;
    margin: 50px auto;
}

form label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #004080;
}

form select, form textarea, form input[type="submit"] {
    width: 100%;
    padding: 12px;
    margin-bottom: 20px;
    border-radius: 6px;
    border: 1px solid #ccc;
    font-size: 16px;
}

form textarea {
    resize: vertical;
    min-height: 120px;
}

form input[type="submit"] {
    background-color: #004080;
    color: #fff;
    border: none;
    cursor: pointer;
    font-weight: 600;
    transition: background 0.3s;
}

form input[type="submit"]:hover {
    background-color: #00264d;
}
</style>
</head>
<body>

<header>
    Welcome, <?php echo htmlspecialchars($patient_name); ?> – Give Feedback
</header>

<form action="submit_feedback.php" method="POST">
    <label for="feedback_text">Your Feedback:</label><br>
    <textarea name="feedback_text" id="feedback_text" rows="5" cols="40" required></textarea><br><br>

    <label for="feedback_type">Feedback Type:</label><br>
    <select name="feedback_type" id="feedback_type" required>
        <option value="">--Select Type--</option>
        <option value="general">General Feedback</option>
        <option value="doctor">Doctor Feedback</option>
    </select><br><br>

    <!-- ✅ Doctor Dropdown -->
    <label for="doctor_id">Select Doctor (optional):</label><br>
    <select name="doctor_id" id="doctor_id">
        <option value="">--Select Doctor--</option>
        <?php while($row = mysqli_fetch_assoc($doctor_query)): ?>
            <option value="<?php echo $row['doctor_id']; ?>">
                <?php echo htmlspecialchars($row['name']) . " (" . htmlspecialchars($row['specialization']) . ")"; ?>
            </option>
        <?php endwhile; ?>
    </select><br><br>

    <button type="submit">Submit Feedback</button>
</form>

</body>
</html>
