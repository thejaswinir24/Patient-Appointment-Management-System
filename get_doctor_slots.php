<?php
include 'db.connection.php';

if (!isset($_GET['doctor_id']) || !isset($_GET['date'])) exit;

$doctor_id = intval($_GET['doctor_id']);
$date = $_GET['date']; // selected date by patient

// Fetch available slots for the selected doctor on this date
$slots_query = $conn->query("
    SELECT * 
    FROM doctor_slots
    WHERE doctor_id='$doctor_id' 
      AND schedule_date='$date'
    ORDER BY slot_start
");

if ($slots_query->num_rows > 0) {
    echo "<label for='appointment_time'>Select Slot:</label>";
    echo "<select name='appointment_time' id='appointment_time' required>";
    echo "<option value=''>-- Select Slot --</option>";
    while ($slot = $slots_query->fetch_assoc()) {
        $start = date("h:i A", strtotime($slot['slot_start']));
        $end   = date("h:i A", strtotime($slot['slot_end']));
        echo "<option value='{$slot['slot_start']}'>{$start} - {$end}</option>";
    }
    echo "</select>";
} else {
    echo "<p style='color:red;'>No available slots on this date.</p>";
}
?>
