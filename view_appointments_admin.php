<?php
$conn = new mysqli("localhost","root","","hospital_db");
if($conn->connect_error) die("Connection failed: ".$conn->connect_error);

$res = $conn->query("
    SELECT a.id, p.name AS patient, d.name AS doctor, 
           a.appointment_date, a.appointment_time, 
           a.status, a.token_number
    FROM appoint a
    LEFT JOIN patient p ON a.patient_id = p.id
    LEFT JOIN doctor d ON a.doctor_id = d.doctor_id
    ORDER BY a.appointment_date DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>All Appointments</title>
<style>
body { font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif; margin:0; background:url('images/hospital-bg.jpg') no-repeat center center fixed; background-size:cover; }
header { background-color:rgba(0,102,204,0.9); color:white; text-align:center; padding:20px; }
table { width:90%; margin:30px auto; border-collapse:collapse; background-color:rgba(255,255,255,0.95); box-shadow:0 4px 10px rgba(0,0,0,0.3); border-radius:10px; }
th, td { padding:12px; text-align:left; border-bottom:1px solid #ccc; }
th { background-color:#004d99; color:white; }
tr:hover { background-color:rgba(0,102,204,0.1); }
a.back { display:inline-block; margin:20px auto; background-color:#004d99; color:white; padding:10px 15px; border-radius:8px; text-decoration:none; font-weight:bold; }
a.back:hover { background-color:#003366; }
</style>
</head>
<body>
<header><h1>All Appointments</h1></header>

<table>
<tr>
    <th>ID</th>
    <th>Patient</th>
    <th>Doctor</th>
    <th>Date</th>
    <th>Time</th>
    <th>Status</th>
    <th>Token</th>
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
              </tr>";
    }
} else {
    echo "<tr><td colspan='7' style='text-align:center;'>No appointments found.</td></tr>";
}
?>
</table>

<div style="text-align:center;">
    <a href="admin_dashboard.php" class="back">⬅ Back to Dashboard</a>
</div>
</body>
</html>
