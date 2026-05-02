<?php
session_start();
include 'db.connection.php';

// Check if patient is logged in
if (!isset($_SESSION['patient_id'])) {
    header("Location: patient_login.php");
    exit;
}

$patient_id = $_SESSION['patient_id'];

// Fetch doctor responses (answers) for this patient
$sql = "SELECT q.id, d.name AS doctor_name, q.question, q.answer, q.created_at
        FROM patient_questions q
        JOIN doctor d ON q.doctor_id = d.doctor_id
        WHERE q.patient_id = ?
        AND q.answer IS NOT NULL
        ORDER BY q.created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $patient_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Prescriptions</title>
<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin: 0;
    padding: 0;
    background: linear-gradient(to right, #e3f2fd, #f1f8e9);
    color: #333;
}
header {
    background: #004080;
    color: #fff;
    text-align: center;
    padding: 25px 0;
    font-size: 28px;
    font-weight: 600;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}
.container {
    max-width: 900px;
    margin: 40px auto;
    padding: 0 20px;
}
.card {
    background: #fff;
    padding: 25px;
    border-radius: 12px;
    margin-bottom: 25px;
    box-shadow: 0 6px 15px rgba(0,0,0,0.1);
    transition: transform 0.2s ease;
}
.card:hover {
    transform: translateY(-5px);
}
.card h3 {
    margin: 0 0 10px 0;
    color: #004080;
}
.card p {
    margin: 8px 0;
    line-height: 1.6;
}
.question {
    background-color: #f1f8e9;
    border-left: 4px solid #4caf50;
    padding: 10px;
    border-radius: 6px;
}
.answer {
    background-color: #e3f2fd;
    border-left: 4px solid #2196f3;
    padding: 10px;
    border-radius: 6px;
    margin-top: 8px;
}
.date {
    font-size: 0.85em;
    color: #555;
    text-align: right;
}
</style>
</head>
<body>

<header>
    My Prescriptions / Doctor Replies
</header>

<div class="container">
<?php
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<div class='card'>";
        echo "<h3>Doctor: " . htmlspecialchars($row['doctor_name']) . "</h3>";
        echo "<div class='question'><strong>Your Question:</strong><br>" . nl2br(htmlspecialchars($row['question'])) . "</div>";
        echo "<div class='answer'><strong>Doctor's Answer:</strong><br>" . nl2br(htmlspecialchars($row['answer'])) . "</div>";
        echo "<p class='date'>Answered on: " . date('d M Y, H:i', strtotime($row['created_at'])) . "</p>";
        echo "</div>";
    }
} else {
    echo "<p style='text-align:center; font-size:1.1em; color:#555;'>No prescriptions or doctor replies yet.</p>";
}
?>
</div>

</body>
</html>
