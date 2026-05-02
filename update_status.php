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

// Handle status update
if (isset($_POST['update_status'])) {
    $appointment_id = intval($_POST['appointment_id']);
    $status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE appoint SET status=? WHERE id=? AND doctor_id=?");
    $stmt->bind_param("sii", $status, $appointment_id, $doctor_id);
    $stmt->execute();
    $stmt->close();
}

// Fetch all appointments for this doctor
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
    WHERE a.doctor_id = $doctor_id
    ORDER BY 
        CASE 
            WHEN COALESCE(a.priority,'Normal')='Critical' THEN 1
            WHEN COALESCE(a.priority,'Normal')='Normal' THEN 2
            WHEN COALESCE(a.priority,'Normal')='Follow-up' THEN 3
        END,
        a.appointment_date,
        a.appointment_time
";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Update Appointment Status</title>
<style>
body { font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin:0; padding:0; background:url('images/clinic-bg.jpg') no-repeat center center fixed; background-size:cover; color:#333; }
header { background-color: rgba(0,102,204,0.9); color:#fff; padding:20px; text-align:center; }
h2 { text-align:center; color:#004d99; margin-top:20px; }
table { width:95%; margin:20px auto; border-collapse:collapse; background-color: rgba(255,255,255,0.95); border-radius:10px; overflow:hidden; }
th, td { padding:12px; text-align:left; border-bottom:1px solid #ccc; }
th { background-color:#004d99; color:#fff; }
tr:hover { background-color: rgba(0,102,204,0.1); }
form { margin:0; }
select, button { padding:6px 10px; border-radius:5px; border:1px solid #ccc; margin-top:4px; }
button { background-color:#004d99; color:#fff; font-weight:bold; cursor:pointer; transition:0.3s; }
button:hover { background-color:#003366; }
.badge {
    padding: 5px 10px;
    color: white;
    border-radius: 6px;
    font-weight: bold;
}
.badge-critical { background: #d9534f; }   /* Red */
.badge-normal { background: #0275d8; }     /* Blue */
.badge-followup { background:tomato; }   /* Green */

.status-booked { color: #28a745; font-weight:bold; }
.status-cancelled { color: #dc3545; font-weight:bold; }
.status-completed { color: #ffc107; font-weight:bold; }
</style>
</head>
<body>
<header>
<h1>Update Appointment Status -  <?php echo htmlspecialchars($doctor_name); ?></h1>
</header>

<table>
    <tr>
        <th>Token</th>
        <th>Patient Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Date</th>
        <th>Time</th>
        <th>Status</th>
        <th>Action</th>
        <th>Priority</th>

    </tr>
    <?php
    if($result->num_rows > 0){
        while($row = $result->fetch_assoc()){
            $priority = $row['priority'] ?? 'Normal';

            echo "<tr>
                    <td>{$row['token_number']}</td>
                    <td>".htmlspecialchars($row['patient_name'])."</td>
                    <td>".htmlspecialchars($row['patient_email'])."</td>
                    <td>".htmlspecialchars($row['patient_phone'])."</td>
                    <td>{$row['appointment_date']}</td>
                    <td>{$row['appointment_time']}</td>
                    <td class='status-".strtolower($row['status'])."'>".htmlspecialchars($row['status'])."</td>
                    <!-- NEW PRIORITY COLUMN -->
            <td>
                <span class='badge badge-".strtolower(str_replace([' ', '_'], '', $priority))."'>
                    ".$priority."
                </span>
            </td>
                    <td>
                        <form method='post' action=''>
                            <input type='hidden' name='appointment_id' value='{$row['id']}'>
                            <select name='status'>
                                <option value='Booked' ".($row['status']=='Booked'?'selected':'').">Booked</option>
                                <option value='Completed' ".($row['status']=='Completed'?'selected':'').">Completed</option>
                                <option value='Cancelled' ".($row['status']=='Cancelled'?'selected':'').">Cancelled</option>
                            </select>
                            <button type='submit' name='update_status'>Update</button>
                        </form>
                    </td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='8' style='text-align:center;'>No appointments scheduled</td></tr>";
    }
    ?>
</table>
</body>
</html>
