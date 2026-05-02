<?php
session_start();
include 'db.connection.php';

if(!isset($_SESSION['doctor_id'])){
    header("Location: doctor_login.php");
    exit;
}

$doctor_id = $_SESSION['doctor_id'];

// Handle schedule submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $day = $_POST['day_of_week'];
    $status = $_POST['status'];
    $start_time = $_POST['start_time']; // overall start
    $end_time = $_POST['end_time'];     // overall end
    
    // Get and validate selected date
    $schedule_date = $_POST['schedule_date'] ?? '';
    if (!$schedule_date) {
        die("Error: Please select a valid date.");
    }
    $schedule_date = date('Y-m-d', strtotime($schedule_date)); // format for MySQL

    // ✅ Validate day-of-week matches date
    if (date('l', strtotime($schedule_date)) !== $day) {
        die("Error: The selected date does not match the chosen day of the week.");
    }

    // Save overall day schedule (date-aware)
    $check = $conn->query("SELECT * FROM doctor_schedule 
                           WHERE doctor_id='$doctor_id' 
                             AND day_of_week='$day' 
                             AND schedule_date='$schedule_date'");
    if($check->num_rows > 0){
        $conn->query("UPDATE doctor_schedule 
                      SET start_time='$start_time', end_time='$end_time', status='$status' 
                      WHERE doctor_id='$doctor_id' 
                        AND day_of_week='$day' 
                        AND schedule_date='$schedule_date'");
    } else {
        $conn->query("INSERT INTO doctor_schedule 
                      (doctor_id, day_of_week, schedule_date, start_time, end_time, status) 
                      VALUES ('$doctor_id','$day','$schedule_date','$start_time','$end_time','$status')");
    }

    // Delete old slots for this day and date
    $conn->query("DELETE FROM doctor_slots 
                  WHERE doctor_id='$doctor_id' 
                    AND day_of_week='$day' 
                    AND schedule_date='$schedule_date'");

    // Save manual slots
    $slot_starts = $_POST['slot_start'];
    $slot_ends = $_POST['slot_end'];
    for($i=0; $i<count($slot_starts); $i++){
        $s = $slot_starts[$i];
        $e = $slot_ends[$i];
        $conn->query("INSERT INTO doctor_slots 
                      (doctor_id, day_of_week, schedule_date, slot_start, slot_end) 
                      VALUES ('$doctor_id','$day','$schedule_date','$s','$e')");
    }
}

// DELETE ENTIRE DAY SCHEDULE
if (isset($_GET['delete_day']) && isset($_GET['schedule_date'])) {
    $dayToDelete = $_GET['delete_day'];
    $dateToDelete = $_GET['schedule_date'];

    $conn->query("DELETE FROM doctor_slots 
                  WHERE doctor_id='$doctor_id' 
                    AND day_of_week='$dayToDelete' 
                    AND schedule_date='$dateToDelete'");
    $conn->query("DELETE FROM doctor_schedule 
                  WHERE doctor_id='$doctor_id' 
                    AND day_of_week='$dayToDelete' 
                    AND schedule_date='$dateToDelete'");

    echo "<script>alert('Schedule for $dayToDelete ($dateToDelete) deleted successfully!'); window.location='doctor_schedule.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Doctor Schedule Management</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<style>
body { font-family: 'Segoe UI', sans-serif; background: #f0f5ff; margin: 0; padding: 0; }
header { background: #004080; color: white; text-align: center; padding: 20px; font-size: 24px; font-weight: bold; }
.container { max-width: 900px; background: white; margin: 40px auto; padding: 25px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
form { display: flex; flex-wrap: wrap; gap: 15px; }
label { width: 100%; font-weight: 600; color: #004080; }
select, input[type="text"], input[type="date"], button { padding: 8px; width: 100%; border-radius: 6px; border: 1px solid #ccc; }
button { background-color: #004080; color: #fff; border: none; cursor: pointer; font-weight: bold; }
button:hover { background-color: #003060; }
table { width: 100%; border-collapse: collapse; margin-top: 20px; }
th, td { border: 1px solid #ccc; padding: 10px; text-align: center; }
th { background-color: #004080; color: white; }
.slotRow { display: flex; align-items: center; gap: 5px; margin-bottom: 5px; }
.removeSlotBtn { background: #d9534f; padding: 3px 6px; color: white; border: none; border-radius: 4px; cursor: pointer; }
.removeSlotBtn:hover { background: #c9302c; }
</style>
</head>
<body>
<header>Doctor Schedule Management</header>

<div class="container">
<form method="POST">
    <label for="day_of_week">Select Day:</label>
    <select name="day_of_week" id="day_of_week" required>
        <option value="">-- Select Day --</option>
        <option>Monday</option>
        <option>Tuesday</option>
        <option>Wednesday</option>
        <option>Thursday</option>
        <option>Friday</option>
        <option>Saturday</option>
        <option>Sunday</option>
    </select>

    <label for="schedule_date">Select Date:</label>
    <input type="date" name="schedule_date" id="schedule_date" required>

    <label for="start_time">Start Time:</label>
    <input type="text" name="start_time" id="start_time" required>

    <label for="end_time">End Time:</label>
    <input type="text" name="end_time" id="end_time" required>

    <label for="status">Availability Status:</label>
    <select name="status" required>
        <option value="available">Available</option>
        <option value="unavailable">Unavailable (On Leave)</option>
    </select>

    <label>Slot Timings:</label>
    <div id="slotsContainer">
        <div class="slotRow">
            <input type="text" name="slot_start[]" class="slotTime" required> to 
            <input type="text" name="slot_end[]" class="slotTime" required>
            <button type="button" class="removeSlotBtn">Remove</button>
        </div>
    </div>
    <button type="button" id="addSlotBtn">Add Slot</button>
    <button type="submit">Save Schedule</button>
</form>

<h3 style="margin-top:30px;">Your Current Schedule</h3>
<table>
    <tr>
        <th>Day</th>
        <th>Date</th>
        <th>Slot Start</th>
        <th>Slot End</th>
        <th>Status</th>
        <th>Delete</th>
    </tr>

<?php
$schedules = $conn->query("SELECT * FROM doctor_schedule 
                           WHERE doctor_id='$doctor_id' 
                           ORDER BY schedule_date ASC");
while($sched = $schedules->fetch_assoc()) {
    $overall_start = date("h:i A", strtotime($sched['start_time']));
    $overall_end   = date("h:i A", strtotime($sched['end_time']));
    $status        = $sched['status'];
    $day           = $sched['day_of_week'];
    $schedule_date = $sched['schedule_date'];

    $slots = $conn->query("SELECT * FROM doctor_slots 
                           WHERE doctor_id='$doctor_id' 
                             AND day_of_week='$day' 
                             AND schedule_date='$schedule_date' 
                           ORDER BY slot_start");
    $first_slot = true;

    if ($slots->num_rows == 0) {
        echo "<tr>
                <td>$day</td>
                <td>$schedule_date</td>
                <td colspan='2'>No Slots</td>
                <td style='color:".($status=='available'?'green':'red')."; font-weight:bold;'>$status</td>
                <td>
                    <a href='doctor_schedule.php?delete_day=$day&schedule_date=$schedule_date' 
                       onclick='return confirm(\"Delete entire schedule for $day ($schedule_date)?\")'
                       style='color:red; font-weight:bold;'>Delete</a>
                </td>
              </tr>";
    } else {
        while($slot = $slots->fetch_assoc()){
            $slot_start = date("h:i A", strtotime($slot['slot_start']));
            $slot_end   = date("h:i A", strtotime($slot['slot_end']));
            echo "<tr>";
            echo $first_slot ? "<td>$day</td><td>$schedule_date</td>" : "<td></td><td></td>";
            echo "<td>$slot_start</td>";
            echo "<td>$slot_end</td>";
            echo "<td style='color:".($status=='available'?'green':'red')."; font-weight:bold;'>$status</td>";
            echo $first_slot ? "<td>
                                <a href='doctor_schedule.php?delete_day=$day&schedule_date=$schedule_date' 
                                   onclick='return confirm(\"Delete entire schedule for $day ($schedule_date)?\")'
                                   style='color:red; font-weight:bold;'>Delete</a>
                               </td>" : "<td></td>";
            echo "</tr>";
            $first_slot = false;
        }
    }
}
?>
</table>
</div>

<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
flatpickr("#start_time", { enableTime: true, noCalendar: true, dateFormat: "h:i K" });
flatpickr("#end_time", { enableTime: true, noCalendar: true, dateFormat: "h:i K" });

// Slot times
document.querySelectorAll('.slotTime').forEach(inp => {
    flatpickr(inp, { enableTime: true, noCalendar: true, dateFormat: "h:i K" });
});

const addSlotBtn = document.getElementById('addSlotBtn');
const slotsContainer = document.getElementById('slotsContainer');

addSlotBtn.addEventListener('click', () => {
    const slotDiv = document.createElement('div');
    slotDiv.classList.add('slotRow');
    slotDiv.innerHTML = `
        <input type="text" name="slot_start[]" class="slotTime" required> to 
        <input type="text" name="slot_end[]" class="slotTime" required>
        <button type="button" class="removeSlotBtn">Remove</button>
    `;
    slotsContainer.appendChild(slotDiv);

    flatpickr(slotDiv.querySelectorAll('.slotTime'), { enableTime: true, noCalendar: true, dateFormat: "h:i K" });

    slotDiv.querySelector('.removeSlotBtn').addEventListener('click', () => {
        slotDiv.remove();
    });
});

document.querySelectorAll('.removeSlotBtn').forEach(btn => {
    btn.addEventListener('click', (e) => {
        e.target.parentElement.remove();
    });
});
</script>
</body>
</html>
