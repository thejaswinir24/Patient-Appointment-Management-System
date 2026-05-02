<?php
session_start();
if (!isset($_SESSION['doctor_id'])) {
    header("Location: doctor_login.php");
    exit;
}

$doctor_id = $_SESSION['doctor_id'];
$doctor_name = $_SESSION['doctor_name'];

// Connect to DB
$conn = new mysqli("localhost", "root", "", "hospital_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// When doctor submits an answer
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['question_id'])) {
    $question_id = $_POST['question_id'];
    $answer = trim($_POST['answer']);

    if (!empty($answer)) {
        $update = $conn->prepare("UPDATE patient_questions SET answer = ? WHERE id = ?");
        $update->bind_param("si", $answer, $question_id);
        $update->execute();
        echo "<script>alert('Answer submitted successfully!');</script>";
    }
}

// Fetch patient questions assigned to this doctor
$sql = "
    SELECT q.id, p.name AS patient_name, q.question, q.answer, q.created_at
    FROM patient_questions q
    JOIN patient p ON q.patient_id = p.id
    WHERE q.doctor_id = ?
    ORDER BY q.created_at DESC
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
<title>Doctor Prescription - Patient Questions</title>
<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(to right, #e3f2fd, #f1f8e9);
    margin: 0;
    padding: 0;
}
header {
    background-color: #0277bd;
    color: white;
    text-align: center;
    padding: 20px;
    font-size: 24px;
    font-weight: bold;
}
.container {
    max-width: 900px;
    margin: 40px auto;
    background: white;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}
h2 {
    color: #01579b;
    border-bottom: 2px solid #81d4fa;
    padding-bottom: 8px;
}
.question-box {
    border: 1px solid #ccc;
    border-radius: 8px;
    padding: 15px;
    margin-bottom: 20px;
    background-color: #fafafa;
}
.question-header {
    font-weight: bold;
    color: #0277bd;
}
textarea {
    width: 100%;
    height: 80px;
    border-radius: 8px;
    padding: 8px;
    border: 1px solid #ccc;
    resize: none;
    margin-top: 8px;
}
button {
    background-color: #0277bd;
    color: white;
    border: none;
    border-radius: 8px;
    padding: 10px 20px;
    cursor: pointer;
    margin-top: 8px;
}
button:hover {
    background-color: #01579b;
}
.answer {
    background: #e1f5fe;
    border-radius: 6px;
    padding: 10px;
    margin-top: 8px;
}
</style>
</head>
<body>

<header>Welcome, <?php echo htmlspecialchars($doctor_name); ?> – Prescription Questions</header>

<div class="container">
<h2>Patient Questions</h2>

<?php
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<div class='question-box'>
                <div class='question-header'>Patient: " . htmlspecialchars($row['patient_name']) . "</div>
                <p><strong>Question:</strong> " . htmlspecialchars($row['question']) . "</p>";

        if (!empty($row['answer'])) {
            echo "<div class='answer'><strong>Your Answer:</strong> " . htmlspecialchars($row['answer']) . "</div>";
        } else {
            echo "<form method='POST' style='margin-top:10px;'>
                    <input type='hidden' name='question_id' value='{$row['id']}'>
                    <textarea name='answer' placeholder='Type your answer here...' required></textarea>
                    <button type='submit'>Submit Answer</button>
                  </form>";
        }

        echo "<small><i>Asked on: {$row['created_at']}</i></small>
              </div>";
    }
} else {
    echo "<p>No questions from patients yet.</p>";
}
?>

</div>
</body>
</html>
