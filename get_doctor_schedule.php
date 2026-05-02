<?php
// get_doctor_schedule.php
include 'db.connection.php';

if (!isset($_GET['doctor_id'])) {
    exit("No doctor selected.");
}

$doctor_id = intval($_GET['doctor_id']);

// Fetch all schedules for this doctor, ordered by date
$schedules = $conn->query("
    SELECT * FROM doctor_schedule
    WHERE doctor_id='$doctor_id'
    ORDER BY schedule_date ASC
");

if ($schedules->num_rows == 0) {
    echo "<p style='color:red;'>No schedules available for this doctor.</p>";
    exit;
}

echo "<table style='width:100%; border-collapse: collapse;'>
        <tr>
            <th>Date</th>
            <th>Day</th>
            <th>Start - End</th>
            <th>Status</th>
        </tr>";

while ($sched = $schedules->fetch_assoc()) {
    $schedule_date = $sched['schedule_date'];
    $day_of_week = $sched['day_of_week'];
    $start_time = date("h:i A", strtotime($sched['start_time']));
    $end_time   = date("h:i A", strtotime($sched['end_time']));
    $status     = $sched['status'];

    echo "<tr>
            <td>$schedule_date</td>
            <td>$day_of_week</td>
            <td>$start_time - $end_time</td>
            <td style='color:".($status=='available'?'green':'red')."; font-weight:bold;'>$status</td>
          </tr>";
}

echo "</table>";
?>
