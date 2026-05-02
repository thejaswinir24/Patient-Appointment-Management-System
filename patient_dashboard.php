<?php
session_start();

// Redirect if patient not logged in
if(!isset($_SESSION['patient_id'])){
    header("Location: patient_login.php");
    exit;
}

$patient_id = $_SESSION['patient_id'];
$patient_name = $_SESSION['patient_name'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Patient Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin:0;
    padding:0;
    background: url('images/clinic_dashboard.jpg') no-repeat center center fixed;
    background-size: cover;
    color:#333;
}

header {
    background-color: #004d99;
    color:#fff;
    padding:20px;
    text-align:center;
    box-shadow: 0 4px 8px rgba(0,0,0,0.3);
}

header h1 { margin:0; font-size:1.8rem; }

.logout {
    position:fixed; top:20px; right:20px;
    background-color:#cc0000; color:#fff;
    padding:10px 20px; border-radius:8px;
    text-decoration:none; font-weight:bold;
    transition: 0.3s;
}
.logout:hover{ background-color:#990000;}

.container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 25px;
    padding: 40px;
    max-width: 1200px;
    margin: auto;
}

.card {
    background-color: rgba(255,255,255,0.95);
    padding: 30px;
    border-radius: 12px;
    text-align:center;
    box-shadow:0 6px 20px rgba(0,0,0,0.25);
    transition: transform 0.3s, box-shadow 0.3s;
}

.card:hover {
    transform: translateY(-8px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.35);
}

.card h2 {
    color:#004d99;
    margin-bottom: 20px;
    font-size: 1.4rem;
}

.card a {
    text-decoration:none;
    color:#fff;
    background-color:#004d99;
    padding: 12px 25px;
    border-radius: 8px;
    font-weight:bold;
    display:inline-flex;
    align-items:center;
    gap:8px;
    transition: 0.3s;
}

.card a:hover { background-color:#003366; }

.card a i {
    font-size:1.2rem;
}
</style>
</head>
<body>
<header>
    <h1>Welcome, <?php echo htmlspecialchars($patient_name); ?></h1>
</header>
<a class="logout" href="patient_logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>

<div class="container">

    <div class="card">
        <h2><i class="bi bi-calendar-plus"></i> Book Appointment</h2>
        <a href="book_aapointment.php"><i class="bi bi-arrow-right-circle"></i> Go</a>
    </div>

    <div class="card">
        <h2><i class="bi bi-calendar-x"></i> Cancel Appointment</h2>
        <a href="cancel_appointment.php"><i class="bi bi-arrow-right-circle"></i> Go</a>
    </div>

    <div class="card">
        <h2><i class="bi bi-calendar-check"></i> View Appointments</h2>
        <a href="view_appointment.php"><i class="bi bi-arrow-right-circle"></i> Go</a>
    </div>

    <div class="card">
        <h2><i class="bi bi-chat-dots"></i> Give Feedback</h2>
        <a href="patient_feedback.php"><i class="bi bi-arrow-right-circle"></i> Go</a>
    </div>

    <div class="card">
        <h2><i class="bi bi-question-circle"></i> Ask Doctor</h2>
        <a href="ask_question.php"><i class="bi bi-arrow-right-circle"></i> Go</a>
    </div>

    <div class="card">
        <h2><i class="bi bi-file-earmark-medical"></i> My Prescriptions</h2>
        <a href="view_priscription.php"><i class="bi bi-arrow-right-circle"></i> Go</a>
    </div>

</div>
</body>
</html>
