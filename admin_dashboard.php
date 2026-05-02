<?php
session_start();

// Check if admin is logged in
if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit();
}

$conn = new mysqli("localhost","root","","hospital_db");
if($conn->connect_error) die("Connection failed: ".$conn->connect_error);

// Dashboard counts
$total_patients = $conn->query("SELECT COUNT(*) AS c FROM patient")->fetch_assoc()['c'];
$total_doctors = $conn->query("SELECT COUNT(*) AS c FROM doctor")->fetch_assoc()['c'];
$total_appointments = $conn->query("SELECT COUNT(*) AS c FROM appoint")->fetch_assoc()['c'];
$total_feedbacks = $conn->query("SELECT COUNT(*) AS c FROM feedback")->fetch_assoc()['c'];

// Recent appointments
$res = $conn->query("
    SELECT 
        a.id, 
        p.name AS patient, 
        d.name AS doctor, 
        a.appointment_date, 
        a.appointment_time, 
        a.status, 
        a.token_number
    FROM appoint a
    LEFT JOIN patient p ON a.patient_id = p.id
    LEFT JOIN doctor d ON a.doctor_id = d.doctor_id
    ORDER BY a.appointment_date DESC, a.appointment_time DESC
    LIMIT 6
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard</title>
<style>
body { font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin:0; padding:0; background:#f4f4f4; color:#333; }
header { background: rgba(0,77,153,0.95); color:#fff; padding:20px; text-align:center; }
header h1 { margin:0; }
.dashboard-cards { display:flex; justify-content:space-around; flex-wrap:wrap; margin:20px; }
.card { background:#fff; padding:20px; margin:10px; border-radius:12px; box-shadow:0 4px 10px rgba(0,0,0,0.3); width:220px; text-align:center; }
.card h3 { color:#004d99; margin-bottom:10px; }
.card p { font-size:28px; font-weight:bold; margin:0; }
.card a { display:block; margin-top:12px; text-decoration:none; color:#fff; background:#004d99; padding:8px; border-radius:8px; font-weight:bold; transition:0.3s; }
.card a:hover { background:#003366; }

h2 { text-align:center; color:#004d99; margin-top:40px; }
table { width:95%; margin:20px auto; border-collapse:collapse; background:#fff; }
th, td { padding:12px; text-align:left; border-bottom:1px solid #ccc; }
tr:hover { background: rgba(0,77,153,0.1); }
th { background:#004d99; color:#fff; }
.btn { padding:5px 10px; border-radius:6px; text-decoration:none; color:#fff; margin-right:5px; font-size:0.9em; transition:0.3s; }
.btn.view { background:#004d99; } .btn.view:hover { background:#003366; }
.btn.update { background:#28a745; } .btn.update:hover { background:#1e7e34; }
.btn.cancel { background:#dc3545; } .btn.cancel:hover { background:#a71d2a; }
</style>
</head>
<body>

<header>
    <h1>Welcome, <?php echo $_SESSION['admin_name']; ?></h1>
</header>

<div class="dashboard-cards">
    <div class="card">
        <h3>Patients</h3>
        <p><?php echo $total_patients; ?></p>
        <a href="view_patients.php">View Patients</a>
    </div>
    <div class="card">
        <h3>Doctors</h3>
        <p><?php echo $total_doctors; ?></p>
        <a href="manage_doctors.php">Manage Doctors</a>
        <a href="add_doctor.php" style="background:#28a745;">Add Doctor</a>
    </div>
    <div class="card">
        <h3>Appointments</h3>
        <p><?php echo $total_appointments; ?></p>
        <a href="view_appointments_admin.php">View Appointments</a>
    </div>
    <div class="card">
        <h3>Feedback</h3>
        <p><?php echo $total_feedbacks; ?></p>
        <a href="view_general_feedback.php">View Feedback</a>
        <a href="view_doctor_feedback.php" style="background:#28a745;">Doctor Feedback</a>
    </div>
</div>

<h2>Recent Appointments</h2>
<table>
    <tr>
        <th>ID</th>
        <th>Patient</th>
        <th>Doctor</th>
        <th>Date</th>
        <th>Time</th>
        <th>Status</th>
        <th>Token</th>
        <th>Actions</th>
    </tr>
    <?php
    if($res->num_rows > 0){
        while($row = $res->fetch_assoc()){
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['patient']}</td>
                    <td>{$row['doctor']}</td>
                    <td>{$row['appointment_date']}</td>
                    <td>{$row['appointment_time']}</td>
                    <td>{$row['status']}</td>
                    <td>{$row['token_number']}</td>
                    <td>
                        <a href='view_appointment.php?id={$row['id']}' class='btn view'>View</a>
                        <a href='update_appointment.php?id={$row['id']}' class='btn update'>Update</a>
                        <a href='cancel_appointment.php?id={$row['id']}' class='btn cancel' onclick=\"return confirm('Are you sure to cancel this appointment?')\">Cancel</a>
                    </td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='8' style='text-align:center;'>No recent appointments</td></tr>";
    }
    ?>
</table>

</body>
</html>
