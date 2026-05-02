<?php
session_start();
include 'db.connection.php';

if(!isset($_SESSION['patient_id'])){
    echo "<div style='max-width:600px;margin:50px auto;padding:20px;text-align:center;
    border-radius:10px;background-color:#ffcccc;color:#900;font-weight:bold;
    font-family:Arial, sans-serif;'>You must be logged in to book an appointment!</div>";
    exit;
}

$patient_id = $_SESSION['patient_id'];

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    
    if(!isset($_POST['doctor_id'], $_POST['appointment_date'], $_POST['appointment_time'], $_POST['priority'])){
        echo "<div style='max-width:600px;margin:50px auto;padding:20px;text-align:center;
        border-radius:10px;background-color:#ffebcc;color:#996600;font-weight:bold;
        font-family:Arial, sans-serif;'>Please fill all fields!</div>";
        exit;
    }

    $doctor_id = intval($_POST['doctor_id']);
    $appointment_date = $_POST['appointment_date'];
    $appointment_time = $_POST['appointment_time'];
    $priority = $_POST['priority'];  // NEW

    // =============================
    // 🔥 PRIORITY-BASED TOKEN SYSTEM
    // =============================

    // Critical = highest priority
    // Follow-up = medium
    // Normal = last

    $priority_order = [
        "Critical" => 1,
        "Follow-up" => 2,
        "Normal" => 3
    ];

    // Fetch last token for same doctor & date
    $sql = "SELECT token_number FROM appoint 
            WHERE doctor_id = ? AND appointment_date = ?
            ORDER BY 
                CASE priority
                    WHEN 'Critical' THEN 1
                    WHEN 'Follow-up' THEN 2
                    WHEN 'Normal' THEN 3
                END,
                token_number DESC
            LIMIT 1";

    $stmt2 = $conn->prepare($sql);
    $stmt2->bind_param("is", $doctor_id, $appointment_date);
    $stmt2->execute();
    $result = $stmt2->get_result();

    if($result->num_rows > 0){
        $last = $result->fetch_assoc();
        $token_number = $last['token_number'] + 1;
    } else {
        $token_number = 1;
    }

    // =============================
    // INSERT APPOINTMENT
    // =============================
    $stmt = $conn->prepare(
        "INSERT INTO appoint (patient_id, doctor_id, appointment_date, appointment_time, status, priority, token_number) 
        VALUES (?, ?, ?, ?, 'Booked', ?, ?)"
    );

    $stmt->bind_param("iisssi", 
        $patient_id, 
        $doctor_id, 
        $appointment_date, 
        $appointment_time, 
        $priority,
        $token_number
    );

    if($stmt->execute()){
        echo "<div style='max-width:600px;margin:50px auto;padding:20px;text-align:center;
        border-radius:10px;background-color:#d4edda;color:#155724;font-weight:bold;
        font-family:Arial, sans-serif;'>
        Appointment booked successfully!<br>
        <b>Priority:</b> $priority <br>
        <b>Your Token Number:</b> $token_number
        </div>";
    } else {
        echo "<div style='max-width:600px;margin:50px auto;padding:20px;text-align:center;
        border-radius:10px;background-color:#f8d7da;color:#721c24;font-weight:bold;
        font-family:Arial, sans-serif;'>Error booking appointment: " . 
        htmlspecialchars($stmt->error) . "</div>";
    }

} else {
    echo "<div style='max-width:600px;margin:50px auto;padding:20px;text-align:center;
    border-radius:10px;background-color:#cce5ff;color:#004085;font-weight:bold;
    font-family:Arial, sans-serif;'>Invalid request!</div>";
}
?>
