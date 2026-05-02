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

/*
 PRIORITY ORDER:
 Critical = 1
 Normal   = 2
 Follow-up = 3
*/

// Fetch all appointments sorted by priority first
// Use COALESCE so rows without priority still return 'Normal'
$sql = "
    SELECT a.id,
           p.name AS patient_name,
           p.email AS patient_email,
           p.phone AS patient_phone,
           a.appointment_date,
           a.appointment_time,
           a.status,
           a.token_number,
           COALESCE(a.priority, 'Normal') AS priority
    FROM appoint a
    JOIN patient p ON a.patient_id = p.id
    WHERE a.doctor_id = ?
    ORDER BY 
        CASE 
            WHEN COALESCE(a.priority,'Normal')='Critical' THEN 1
            WHEN COALESCE(a.priority,'Normal')='Normal' THEN 2
            WHEN COALESCE(a.priority,'Normal')='Follow-up' THEN 3
        END,
        a.appointment_date,
        a.appointment_time
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $doctor_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>View Appointments</title>
<style>
body { font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin:0; padding:0; 
       background:url('images/clinic-bg.jpg') no-repeat center center fixed; background-size:cover; color:#333; }
header { background-color: rgba(0,102,204,0.9); color:#fff; padding:20px; text-align:center; }
h2 { text-align:center; color:#004d99; margin-top:20px; }
table { width:95%; margin:20px auto; border-collapse:collapse; background-color: rgba(255,255,255,0.95); 
        border-radius:10px; overflow:hidden; }
th, td { padding:12px; text-align:left; border-bottom:1px solid #ccc; }
th { background-color:#004d99; color:#fff; }
tr:hover { background-color: rgba(0,102,204,0.1); }

/* Status colors */
.status-booked { color: #28a745; font-weight:bold; }
.status-cancelled { color: #dc3545; font-weight:bold; }
.status-completed { color: #ffc107; font-weight:bold; }

/* Priority badges */
.badge {
    padding: 5px 10px;
    color: white;
    border-radius: 6px;
    font-weight: bold;
    display:inline-block;
}
.badge-critical { background: #d9534f; }   /* Red */
.badge-normal { background: #0275d8; }     /* Blue */
.badge-followup { background: #5cb85c; }   /* Green */

</style>
</head>
<body>
<header>
<h1>Appointments for <?php echo htmlspecialchars($doctor_name); ?></h1>
</header>

<table>
    <tr>
        <th>Priority</th>
        <th>Token</th>
        <th>Patient Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Date</th>
        <th>Time</th>
        <th>Status</th>
    </tr>

    <?php
    if($result && $result->num_rows > 0){
        while($row = $result->fetch_assoc()){
            // Defensive read (works even if column missing)
            $priority = isset($row['priority']) && $row['priority'] !== '' ? $row['priority'] : 'Normal';

            // Normalize class name (critical, normal, followup)
            $priorityKey = strtolower(str_replace([' ', '_'], ['', ''], $priority));
            if ($priorityKey === 'followup' || $priorityKey === 'follow-up') $priorityKey = 'followup';
            // ensure one of: critical, normal, followup
            if (!in_array($priorityKey, ['critical','normal','followup'])) $priorityKey = 'normal';

            // safe token (in case null)
            $token = isset($row['token_number']) && $row['token_number'] !== null ? $row['token_number'] : '-';

            echo "<tr>
                    <td><span class='badge badge-{$priorityKey}'>".htmlspecialchars($priority)."</span></td>
                    <td>".htmlspecialchars($token)."</td>
                    <td>".htmlspecialchars($row['patient_name'])."</td>
                    <td>".htmlspecialchars($row['patient_email'])."</td>
                    <td>".htmlspecialchars($row['patient_phone'])."</td>
                    <td>".htmlspecialchars($row['appointment_date'])."</td>
                    <td>".htmlspecialchars($row['appointment_time'])."</td>
                    <td class='status-".strtolower($row['status'])."'>".htmlspecialchars($row['status'])."</td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='8' style='text-align:center;'>No appointments scheduled</td></tr>";
    }
    ?>
</table>
</body>
</html>
