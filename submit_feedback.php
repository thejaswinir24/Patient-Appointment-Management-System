<?php
include("db.connection.php");
session_start();

// Check if the patient is logged in
if (!isset($_SESSION['patient_id'])) {
    echo "<h3 style='color:red; text-align:center;'>Please log in as a patient first.</h3>";
    exit;
}

// Get form data safely
$patient_id = $_SESSION['patient_id'];
$doctor_id = !empty($_POST['doctor_id']) ? intval($_POST['doctor_id']) : NULL;
$feedback_text = trim($_POST['feedback_text']);
$feedback_type = $_POST['feedback_type'];

// Validate input
if (empty($feedback_text) || empty($feedback_type)) {
    echo "<h3 style='color:red; text-align:center;'>Please fill in all required fields.</h3>";
    exit;
}

// Use prepared statement for security
$stmt = $conn->prepare("
    INSERT INTO feedback (patient_id, doctor_id, feedback_text, feedback_type, created_at)
    VALUES (?, ?, ?, ?, NOW())
");

$stmt->bind_param("iiss", $patient_id, $doctor_id, $feedback_text, $feedback_type);

if ($stmt->execute()) {
    echo "
    <div style='
        background-color:#e6ffee;
        border:2px solid #00b300;
        color:#004d00;
        font-family:Segoe UI, sans-serif;
        text-align:center;
        padding:20px;
        margin:100px auto;
        width:50%;
        border-radius:10px;
        box-shadow:0 3px 10px rgba(0,0,0,0.1);
    '>
        <h2>✅ Feedback Submitted Successfully!</h2>
        <p>Thank you for sharing your feedback with us.</p>
        <a href='patient_dashboard.php' style='
            text-decoration:none;
            background:#004080;
            color:white;
            padding:10px 20px;
            border-radius:6px;
            display:inline-block;
            margin-top:10px;
        '>Return to Dashboard</a>
    </div>";
} else {
    echo "<h3 style='color:red; text-align:center;'>⚠️ Error submitting feedback: " . htmlspecialchars($stmt->error) . "</h3>";
}

$stmt->close();
$conn->close();
?>
