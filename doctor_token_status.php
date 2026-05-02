<?php
session_start();
if (!isset($_SESSION['doctor_id'])) {
    header("Location: doctor_login.php");
    exit;
}

$doctor_id = $_SESSION['doctor_id'];
$doctor_name = $_SESSION['doctor_name'];

// Database connection
$conn = new mysqli("localhost","root","","hospital_db");
if ($conn->connect_error) die("Connection failed: ".$conn->connect_error);

// Fetch today's appointments for this doctor ordered by token_number
$sql = "
    SELECT a.id, p.name AS patient_name, a.token_number, a.status
    FROM appoint a
    JOIN patient p ON a.patient_id = p.id
    WHERE a.doctor_id = $doctor_id AND a.appointment_date = CURDATE() AND a.status='Booked'
    ORDER BY a.token_number ASC
";
$result = $conn->query($sql);

// Determine current token (first booked appointment)
$current_token = null;
$tokens_ahead = 0;

if($result->num_rows > 0){
    $appointments = $result->fetch_all(MYSQLI_ASSOC);
    $current_token = $appointments[0]['token_number'];
    $tokens_ahead = count($appointments) - 1;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Doctor Token Queue</title>
<style>
body { font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin:0; padding:0; background:url('images/clinic-bg.jpg') no-repeat center center fixed; background-size:cover; color:#333; }
header { background-color: rgba(0,102,204,0.9); color:#fff; padding:20px; text-align:center; }
h2 { text-align:center; color:#004d99; margin-top:20px; }
.container { max-width: 800px; margin: 40px auto; background-color: rgba(255,255,255,0.95); padding:30px; border-radius:12px; box-shadow:0 4px 15px rgba(0,0,0,0.3); }
.card { background-color:white; padding:20px; border-radius:10px; box-shadow:0 3px 8px rgba(0,0,0,0.2); margin-top:20px; text-align:center; }
.card h3 { color:#004d99; margin-bottom:15px; }
.card p { font-size:18px; margin:5px 0; }
</style>
</head>
<body>
<header>
    <h1>Doctor Token Queue -  <?php echo htmlspecialchars($doctor_name); ?></h1>
</header>

<div class="container">
    <?php if($current_token !== null): ?>
        <div class="card">
            <h3>Current Token</h3>
            <p style="font-size:24px; font-weight:bold;"><?php echo $current_token; ?></p>
        </div>
        <div class="card">
            <h3>Patients Ahead</h3>
            <p style="font-size:20px;"><?php echo $tokens_ahead; ?></p>
        </div>

        <div class="card">
            <h3>Upcoming Patients</h3>
            <table style="width:100%; border-collapse: collapse;">
                <tr style="background-color:#004d99; color:white;">
                    <th>Token</th>
                    <th>Patient Name</th>
                </tr>
                <?php foreach($appointments as $appt): ?>
                    <tr style="border-bottom:1px solid #ccc;">
                        <td><?php echo $appt['token_number']; ?></td>
                        <td><?php echo htmlspecialchars($appt['patient_name']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>
    <?php else: ?>
        <div class="card">
            <h3>No Appointments Today</h3>
            <p>All tokens are free for today.</p>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
