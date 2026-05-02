<?php
session_start();
if (!isset($_SESSION['doctor_id'])) {
    header("Location: doctor_login.php");
    exit;
}

// Doctor details (from session)
$doctor_name = $_SESSION['doctor_name'];
$doctor_email = $_SESSION['doctor_email'];
$doctor_specialization=$_SESSION['doctor_specialization'];

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Doctor Dashboard</title>
<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin: 0;
    background: url('images/hospital-bg.jpg') no-repeat center center fixed;
    background-size: cover;
    color: #333;
}
header {
    background-color: rgba(0, 102, 204, 0.9);
    color: white;
    padding: 20px;
    text-align: center;
    font-size: 26px;
    font-weight: bold;
    letter-spacing: 1px;
}
.container {
    display: flex;
    height: calc(100vh - 80px);
}
.sidebar {
    width: 250px;
    background-color: rgba(255, 255, 255, 0.95);
    box-shadow: 2px 0 10px rgba(0,0,0,0.1);
    padding: 20px;
}
.sidebar h3 {
    color: #004d99;
    margin-bottom: 15px;
    text-align: center;
}
.sidebar a {
    display: block;
    text-decoration: none;
    color: white;
    background-color: #007BFF;
    padding: 12px;
    margin: 10px 0;
    border-radius: 8px;
    font-weight: bold;
    text-align: center;
    transition: 0.3s;
}
.sidebar a:hover {
    background-color: #0056b3;
}
.main {
    flex: 1;
    padding: 40px;
    background-color: rgba(255, 255, 255, 0.9);
    border-radius: 12px;
    margin: 20px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
}
.main h2 {
    color: #004d99;
    margin-bottom: 20px;
}
.main p {
    font-size: 18px;
    line-height: 1.6;
}
.card {
    background-color: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 3px 8px rgba(0,0,0,0.2);
    margin-top: 20px;
}
</style>
</head>
<body>

<header>
    Doctor Dashboard
</header>

<div class="container">
    <div class="sidebar">
        <h3>Navigation</h3>
        <a href="view_appointments.php">View Appointments</a>
        <a href="update_status.php">Update Appointment Status</a>
        <a href="doctor_token_status.php">Token Queue</a>
        <a href="feedbacks.php">Patient Feedback</a>
         <a href="patient_questions.php">Prescription</a>
         <a href="doctor_schedule.php">Manage Your Schedule</a>
        <a href="logout.php" style="background-color:#dc3545;">Logout</a>
    </div>
    

    <div class="main">
        <h2>Welcome,  <?php echo htmlspecialchars($doctor_name); ?> 👋</h2>
        <p>Here you can manage your appointments, track token status, and respond to patient feedback efficiently.</p>

        <div class="card">
            <h3>Doctor Information</h3>
            <p><strong>Name:</strong> <?php echo htmlspecialchars($doctor_name); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($doctor_email); ?></p>
           <p><strong>Role / Specialization:</strong> <?php echo htmlspecialchars($doctor_specialization); ?></p>
        

        </div>
    </div>
</div>

</body>
</html>
