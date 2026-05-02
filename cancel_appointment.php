<?php
session_start();

// ✅ Connect to Database
$conn = new mysqli("localhost", "root", "", "hospital_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ✅ Check login session
if (!isset($_SESSION['patient_id'])) {
    header("Location: login.html");
    exit();
}

$patient_id = $_SESSION['patient_id'];

// ✅ Cancel Appointment
if (isset($_GET['cancel_id'])) {
    $cancel_id = intval($_GET['cancel_id']);
    $query = "UPDATE appoint SET status='Cancelled' WHERE id=$cancel_id AND patient_id=$patient_id";
    if ($conn->query($query)) {
        $msg = "<div class='alert success'>Appointment cancelled successfully!</div>";
    } else {
        $msg = "<div class='alert error'>Error cancelling appointment.</div>";
    }
}

// ✅ Fetch Appointments
$sql = "SELECT a.id, a.appointment_date, a.appointment_time, a.status, 
               d.name AS doctor_name, d.specialization
        FROM appoint a 
        JOIN doctor d ON a.doctor_id = d.doctor_id 
        WHERE a.patient_id = $patient_id
        ORDER BY a.appointment_date DESC, a.appointment_time ASC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cancel Appointment</title>

<style>
body {
  font-family: "Poppins", sans-serif;
  background: linear-gradient(to right, #dbeafe, #eff6ff);
  margin: 0;
  padding: 0;
}
header {
  background-color: #0077b6;
  color: white;
  padding: 20px;
  text-align: center;
  font-size: 26px;
  font-weight: 600;
  letter-spacing: 1px;
}
.container {
  width: 90%;
  max-width: 1000px;
  margin: 40px auto;
  background-color: white;
  border-radius: 15px;
  box-shadow: 0 6px 15px rgba(0,0,0,0.2);
  overflow: hidden;
}
h2 {
  text-align: center;
  color: #00509e;
  margin-top: 20px;
}
table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 20px;
}
th, td {
  padding: 14px;
  text-align: center;
  border-bottom: 1px solid #ddd;
}
th {
  background-color: #0077b6;
  color: white;
}
tr:nth-child(even) {
  background-color: #f8f9fa;
}
tr:hover {
  background-color: #e9f5ff;
  transition: 0.3s;
}
.status {
  font-weight: 600;
  text-transform: capitalize;
}
.status.Booked { color: green; }
.status.Cancelled { color: red; }
.btn {
  text-decoration: none;
  padding: 8px 14px;
  border-radius: 6px;
  font-weight: 500;
  color: white;
  background-color: #dc3545;
  transition: 0.3s;
}
.btn:hover {
  background-color: #a71d2a;
}
.alert {
  text-align: center;
  padding: 12px;
  margin: 15px;
  border-radius: 8px;
  font-weight: bold;
}
.alert.success { color: green; background-color: #d1e7dd; }
.alert.error { color: red; background-color: #f8d7da; }
footer {
  text-align: center;
  margin: 20px;
  color: #555;
}
</style>
</head>

<body>

<header>Cancel Appointment</header>

<div class="container">
  <?php if (isset($msg)) echo $msg; ?>
  <h2>Your Booked Appointments</h2>

  <table>
    <tr>
      <th>ID</th>
      <th>Doctor Name</th>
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
                    <td>{$row['id']}</td>
                    <td>{$row['doctor_name']}</td>
                    <td>{$row['specialization']}</td>
                    <td>{$row['appointment_date']}</td>
                    <td>{$row['appointment_time']}</td>
                    <td class='status {$row['status']}'>{$row['status']}</td>
                    <td>";
            if ($row['status'] == 'Booked') {
                echo "<a class='btn' href='cancel_appointment.php?cancel_id={$row['id']}' onclick=\"return confirm('Are you sure you want to cancel this appointment?');\">Cancel</a>";
            } else {
                echo "<span style='color: gray;'>N/A</span>";
            }
            echo "</td></tr>";
        }
    } else {
        echo "<tr><td colspan='7'>No appointments found.</td></tr>";
    }
    ?>
  </table>
</div>

<footer>© 2025 Patient Appointment Management System</footer>

</body>
</html>
