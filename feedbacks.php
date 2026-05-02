<?php
session_start();

// Restrict access to doctors only
if (!isset($_SESSION['doctor_id'])) {
    header("Location: doctor_login.php");
    exit;
}

$doctor_id = $_SESSION['doctor_id'];
$doctor_name = $_SESSION['doctor_name'];

// Database connection
$conn = new mysqli("localhost", "root", "", "hospital_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch feedbacks for this doctor
$sql = "
    SELECT f.id, p.name AS patient_name, f.feedback_text, f.created_at
    FROM feedback f
    LEFT JOIN patient p ON f.patient_id = p.id
    WHERE f.doctor_id = ? AND f.feedback_type = 'doctor'
    ORDER BY f.created_at DESC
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
<title>Doctor Dashboard - Patient Feedbacks</title>
<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin:0; padding:0;
    background: linear-gradient(to right, #e6f2ff, #f0f8ff);
    color:#333;
}
header {
    background-color: #004d99;
    color: #fff;
    text-align: center;
    padding: 20px;
    font-size: 24px;
    font-weight: bold;
}
.container {
    background-color: rgba(255,255,255,0.98);
    max-width: 950px;
    margin: 40px auto;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}
h2 {
    color: #004d99;
    margin-bottom: 20px;
    border-bottom: 2px solid #004d99;
    padding-bottom: 8px;
}
table {
    width: 100%;
    border-collapse: collapse;
}
th, td {
    padding: 12px 14px;
    border-bottom: 1px solid #ccc;
    text-align: left;
}
th {
    background-color: #004d99;
    color: #fff;
}
tr:hover {
    background-color: #f0f8ff;
}
.no-feedback {
    text-align: center;
    color: #555;
    font-size: 18px;
    margin-top: 30px;
}
</style>
</head>
<body>

<header>Welcome, Dr. <?php echo htmlspecialchars($doctor_name); ?> – Patient Feedbacks</header>

<div class="container">
<h2>Feedback from Your Patients</h2>

<?php
if ($result && $result->num_rows > 0) {
    echo "<table>
            <tr>
                <th>ID</th>
                <th>Patient Name</th>
                <th>Feedback</th>
                <th>Date Submitted</th>
            </tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['id']}</td>
                <td>".htmlspecialchars($row['patient_name'])."</td>
                <td>".htmlspecialchars($row['feedback_text'])."</td>
                <td>{$row['created_at']}</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "<p class='no-feedback'>No feedbacks submitted yet.</p>";
}
?>

</div>
</body>
</html>
