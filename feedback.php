<?php
include("db.connection.php");

// Fetch all general feedbacks (website feedbacks)
$sql = "
    SELECT f.id, p.name AS patient_name, f.feedback_text, f.created_at
    FROM feedback f
    LEFT JOIN patient p ON f.patient_id = p.id
    WHERE f.feedback_type = 'general'
    ORDER BY f.created_at DESC
";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Website Feedback</title>
<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #f4f6f8;
    margin: 0;
    padding: 0;
}
header {
    background-color: #004080;
    color: white;
    text-align: center;
    padding: 25px;
    font-size: 28px;
    font-weight: bold;
}
.container {
    max-width: 900px;
    margin: 40px auto;
    background-color: #fff;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.1);
}
.feedback-box {
    border-left: 5px solid #004080;
    background: #f9fbfd;
    padding: 20px;
    margin-bottom: 20px;
    border-radius: 8px;
}
.feedback-box h3 {
    color: #004080;
    margin: 0 0 8px 0;
}
.feedback-box p {
    margin: 6px 0;
}
.date {
    text-align: right;
    font-size: 0.85em;
    color: #666;
}
</style>
</head>
<body>

<header>What Our Patients Say</header>

<div class="container">
<?php
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<div class='feedback-box'>";
        echo "<h3>" . htmlspecialchars($row['patient_name']) . "</h3>";
        echo "<p>" . nl2br(htmlspecialchars($row['feedback_text'])) . "</p>";
        echo "<p class='date'>Posted on " . date('d M Y, H:i', strtotime($row['created_at'])) . "</p>";
        echo "</div>";
    }
} else {
    echo "<p style='text-align:center; font-size:1.1em; color:#555;'>No feedback available yet.</p>";
}
?>
</div>

</body>
</html>
