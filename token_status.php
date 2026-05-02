<?php
session_start();

// Database connection
$conn = new mysqli("localhost", "root", "", "hospital_db");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Check if patient is logged in
if (!isset($_SESSION['patient_id'])) {
    header("Location: login.html");
    exit;
}
$patient_id = $_SESSION['patient_id'];

$today = date('Y-m-d');

$appointment_sql = "
    SELECT * FROM appoint 
    WHERE patient_id = $patient_id 
      AND appointment_date >= '$today' 
      AND status = 'Booked'
    ORDER BY appointment_date ASC, appointment_time ASC 
    LIMIT 1";

$appointment_result = $conn->query($appointment_sql);
$appointment = $appointment_result->fetch_assoc();

// Initialize patients ahead
$patients_ahead = 0;
$token_number = 1;
$doctor_name = '';

if ($appointment) {
    $doctor_id = intval($appointment['doctor_id']);
    $token_number = intval($appointment['token_number']);
    $appointment_date = $conn->real_escape_string($appointment['appointment_date']);

    // Fetch doctor name
    $doctor_res = $conn->query("SELECT name FROM doctor WHERE doctor_id=$doctor_id");
    if($doctor_res && $doctor_res->num_rows > 0){
        $doctor_name = $doctor_res->fetch_assoc()['name'];
    }

    // Calculate patients ahead
    if($doctor_id && $token_number && $appointment_date){
        $ahead_sql = "SELECT COUNT(*) AS ahead_count 
                      FROM appoint 
                      WHERE doctor_id=$doctor_id 
                        AND appointment_date='$appointment_date' 
                        AND token_number < $token_number 
                        AND status='Booked'";
        $ahead_result = $conn->query($ahead_sql);
        if($ahead_result){
            $patients_ahead = $ahead_result->fetch_assoc()['ahead_count'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Smart Token Status</title>
<style>
body {
    font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin:0;
    padding:0;
    background:url('images/clinic-bg.jpg') no-repeat center center fixed;
    background-size:cover;
    color:#333;
}
header {
    background-color: rgba(0,102,204,0.9);
    color:#fff;
    padding:20px;
    text-align:center;
}
h2 {
    text-align:center;
    color:#004d99;
    margin-top:20px;
}
.container {
    max-width:600px;
    margin:40px auto;
    background-color: rgba(255,255,255,0.95);
    padding:30px;
    border-radius:12px;
    box-shadow:0 4px 15px rgba(0,0,0,0.3);
}
.info {
    font-size:18px;
    margin:15px 0;
}
.status {
    font-size:20px;
    font-weight:bold;
    color:#004d99;
    margin-top:20px;
    text-align:center;
}
</style>
</head>
<body>
<header>
    <h1>Smart Token Status</h1>
</header>
<div class="container">
    <?php if($appointment): ?>
        <h2>Your Appointment Details</h2>
        <p class="info"><strong>Doctor:</strong> <?php echo $doctor_name; ?></p>
        <p class="info"><strong>Date:</strong> <?php echo $appointment['appointment_date']; ?></p>
        <p class="info"><strong>Time:</strong> <?php echo $appointment['appointment_time']; ?></p>
        <p class="info"><strong>Your Token Number:</strong> <?php echo $token_number; ?></p>
        <p class="status">Patients Ahead: <?php echo $patients_ahead; ?></p>
    <?php else: ?>
        <h2>No Appointment Found Today</h2>
        <p class="info">You do not have any booked appointments for today.</p>
    <?php endif; ?>
</div>
</body>
</html>
