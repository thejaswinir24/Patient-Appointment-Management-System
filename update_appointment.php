<?php
session_start();
include("db.connection.php");

// Check if patient is logged in
if (!isset($_SESSION['patient_id'])) {
    header("Location: patient_login.php");
    exit;
}

$patient_id = $_SESSION['patient_id'];
$msg = "";

// If the form is submitted to update an appointment
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = intval($_POST['id']);
    $appointment_date = $_POST['appointment_date'];
    $appointment_time = $_POST['appointment_time'];

    $update = "UPDATE appoint SET appointment_date='$appointment_date', appointment_time='$appointment_time' 
               WHERE id=$id AND patient_id=$patient_id";
    if ($conn->query($update)) {
        $msg = "<p style='color:green;text-align:center;'>Appointment updated successfully!</p>";
    } else {
        $msg = "<p style='color:red;text-align:center;'>Error updating appointment: " . $conn->error . "</p>";
    }
}

// Fetch all appointments for this patient
$sql = "SELECT a.id, a.appointment_date, a.appointment_time, a.status,
               d.name AS doctor_name, d.specialization
        FROM appoint a
        JOIN doctor d ON a.doctor_id = d.doctor_id
        WHERE a.patient_id = $patient_id
        ORDER BY a.appointment_date DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Update Appointment</title>
<style>
body {
    font-family: 'Segoe UI', sans-serif;
    background: url('images/hospital-bg.jpg') no-repeat center center fixed;
    background-size: cover;
    margin: 0;
    color: #333;
}
.container {
    width: 80%;
    margin: 40px auto;
    background: rgba(255,255,255,0.95);
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.3);
}
h2 { text-align:center; color:#004d99; }
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}
th, td {
    padding: 12px;
    border: 1px solid #ccc;
    text-align: center;
}
th {
    background-color: #004d99;
    color: white;
}
button, input[type="submit"] {
    background-color: #004d99;
    color: white;
    padding: 8px 15px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
}
button:hover, input[type="submit"]:hover {
    background-color: #003366;
}
input[type="date"], input[type="time"] {
    padding: 5px;
    border-radius: 5px;
    border: 1px solid #ccc;
}
.back {
    display:block;
    width: fit-content;
    margin: 20px auto;
    padding:10px 20px;
    background-color:#999;
    color:#fff;
    text-decoration:none;
    border-radius:8px;
}
.back:hover{ background-color:#666; }
</style>
</head>
<body>
<div class="container">
    <h2>Update Your Appointments</h2>
    <?php echo $msg; ?>

    <table>
        <tr>
            <th>ID</th>
            <th>Doctor</th>
            <th>Specialization</th>
            <th>Date</th>
            <th>Time</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <form method='POST'>
                        <td>{$row['id']}<input type='hidden' name='id' value='{$row['id']}'></td>
                        <td>{$row['doctor_name']}</td>
                        <td>{$row['specialization']}</td>
                        <td><input type='date' name='appointment_date' value='{$row['appointment_date']}' required></td>
                        <td><input type='time' name='appointment_time' value='{$row['appointment_time']}' required></td>
                        <td>{$row['status']}</td>
                        <td><input type='submit' value='Update'></td>
                        </form>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='7'>No appointments found.</td></tr>";
        }
        ?>
    </table>

    <a href="patient_dashboard.php" class="back">← Back to Dashboard</a>
</div>
</body>
</html>
