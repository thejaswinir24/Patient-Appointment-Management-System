<?php
session_start();
include 'db_connection.php';

if(!isset($_SESSION['doctor_id'])){
    header("Location: doctor_login.php");
    exit;
}

if(isset($_POST['submit_prescription'])){
    $doctor_id = $_SESSION['doctor_id'];
    $patient_id = $_POST['patient_id'];
    $prescription = mysqli_real_escape_string($conn, $_POST['prescription']);

    $sql = "INSERT INTO prescriptions (doctor_id, patient_id, prescription) VALUES ('$doctor_id','$patient_id','$prescription')";
    if(mysqli_query($conn, $sql)){
        echo "<script>alert('Prescription sent successfully!'); window.location='doctor_dashboard.php';</script>";
    } else {
        echo "Error: ".mysqli_error($conn);
    }
}

// Fetch questions for this doctor
$questions = $conn->query("SELECT q.id, q.patient_id, q.question, p.name AS patient_name 
                            FROM questions q 
                            JOIN patient p ON q.patient_id = p.id
                            WHERE q.doctor_id = ".$_SESSION['doctor_id']." 
                            ORDER BY q.created_at DESC");
?>

<h2>Questions from Patients</h2>
<?php
if($questions->num_rows > 0){
    while($q = $questions->fetch_assoc()){
        echo "<div style='border:1px solid #ccc; padding:10px; margin:10px 0;'>";
        echo "<p><strong>Patient:</strong> {$q['patient_name']}</p>";
        echo "<p><strong>Question:</strong> {$q['question']}</p>";
        echo "<form method='post' action=''>
                <input type='hidden' name='patient_id' value='{$q['patient_id']}'>
                <textarea name='prescription' rows='4' placeholder='Write prescription...' required></textarea>
                <button type='submit' name='submit_prescription'>Send Prescription</button>
              </form>";
        echo "</div>";
    }
} else {
    echo "<p>No questions yet.</p>";
}
?>
