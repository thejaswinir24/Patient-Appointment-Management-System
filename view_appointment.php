<?php
session_start();

// Redirect if patient not logged in
if(!isset($_SESSION['patient_id'])){
    header("Location: patient_login.php");
    exit;
}

$patient_id = $_SESSION['patient_id'];

// Database connection
$conn = new mysqli("localhost", "root", "", "hospital_db");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Fetch all appointments for this patient
$sql = "SELECT a.id, a.appointment_date, a.appointment_time, a.status, a.token_number,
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
<title>View My Appointments</title>
<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: url('images/hospital-bg.jpg') no-repeat center center fixed;
    background-size: cover;
    margin: 0;
    padding: 0;
    color: #333;
}
.container {
    background-color: rgba(255, 255, 255, 0.95);
    width: 90%;
    max-width: 900px;
    margin: 50px auto;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.3);
}
h2 {
    text-align: center;
    color: #004d99;
}
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}
th, td {
    padding: 12px;
    text-align: center;
    border-bottom: 1px solid #ccc;
}
th {
    background-color: #004d99;
    color: white;
}
tr:nth-child(even) {
    background-color: #f9f9f9;
}
a.btn {
    text-decoration: none;
    color: white;
    padding: 8px 12px;
    border-radius: 6px;
    font-weight: bold;
}
a.update {
    background-color: #007bff;
}
a.update:hover {
    background-color: #0056b3;
}
a.cancel {
    background-color: #cc0000;
}
a.cancel:hover {
    background-color: #990000;
}
a.back {
    display: inline-block;
    margin-top: 20px;
    text-decoration: none;
    background-color: #666;
    color: white;
    padding: 10px 20px;
    border-radius: 6px;
}
a.back:hover {
    background-color: #333;
}
td.actions {
    display: flex;
    justify-content: center;  /* center buttons horizontally */
    gap: 8px;                 /* space between buttons */
}
a.btn {
    text-decoration: none;
    color: white;
    padding: 6px 10px;
    border-radius: 6px;
    font-weight: bold;
    white-space: nowrap;      /* prevent text wrapping */
    font-size: 0.9rem;
}
a.btn.token {
    background-color: #ff9900;  /* orange */
}
a.btn.token:hover {
    background-color: #cc7a00;
}


</style>
</head>
<body>
<div class="container">
    <h2>My Appointments</h2>

    <?php if ($result->num_rows > 0): ?>
        <table>
            <tr>
                <th>ID</th>
                <th>Doctor</th>
                <th>Specialization</th>
                <th>Date</th>
                <th>Time</th>
                <th>Status</th>
                <th>Token</th>
                <th>Actions</th>
            </tr>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['doctor_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['specialization']); ?></td>
                    <td><?php echo $row['appointment_date']; ?></td>
                    <td><?php echo $row['appointment_time']; ?></td>
                    <td><?php echo $row['status']; ?></td>
                    <td><?php echo $row['token_number']; ?></td>
                   <td class="actions">
   
    <a class="btn update" href="update_appointment.php?id=<?php echo $row['id']; ?>">Update</a>
    <a class="btn token" href="token_status.php?id=<?php echo $row['id']; ?>">SmartTokenSystem</a>

</td>

                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p style="text-align:center; color:#555;">No appointments found.</p>
    <?php endif; ?>

    <a href="patient_dashboard.php" class="back">← Back to Dashboard</a>
</div>
</body>
</html>
