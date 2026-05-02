<?php
session_start();
include 'db.connection.php';

if (!isset($_SESSION['patient_id'])) {
    header("Location: patient_login.php");
    exit;
}

$patient_id = $_SESSION['patient_id'];

// Fetch all doctors
$doctors = $conn->query("SELECT doctor_id, name, specialization FROM doctor");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Book Appointment</title>
<style>
body { font-family: 'Segoe UI', sans-serif; background: #f2f6ff; margin: 0; padding: 0; }
header { background: #004080; color: white; text-align: center; padding: 20px; font-size: 24px; font-weight: bold; }
.container { max-width: 800px; background: white; margin: 40px auto; padding: 25px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
form { display: flex; flex-direction: column; gap: 15px; }
label { font-weight: 600; color: #004080; }
select, input[type="date"], button { padding: 10px; border-radius: 6px; border: 1px solid #ccc; font-size: 16px; }
button { background-color: #004080; color: white; font-weight: bold; border: none; cursor: pointer; transition: background 0.3s; }
button:hover { background-color: #003060; }
table { width: 100%; border-collapse: collapse; margin-top: 15px; }
th, td { border: 1px solid #ccc; padding: 8px; text-align: center; }
th { background-color: #004080; color: white; }
.status-available { color: green; font-weight: bold; }
.status-unavailable { color: red; font-weight: bold; }
</style>
<script>
// Load weekly schedule when doctor is selected
function loadDoctorSchedule(doctorId) {
    if (!doctorId) {
        document.getElementById("schedule-info").innerHTML = "";
        document.getElementById("slot-container").innerHTML = "";
        return;
    }
    const xhr = new XMLHttpRequest();
    xhr.open("GET", "get_doctor_schedule.php?doctor_id=" + doctorId, true);
    xhr.onload = function() {
        if (xhr.status === 200) {
            document.getElementById("schedule-info").innerHTML = xhr.responseText;
            document.getElementById("slot-container").innerHTML = ""; // clear previous slots
        }
    };
    xhr.send();
}

// Load slots when date is selected
function loadSlots() {
    const doctorId = document.getElementById("doctor_id").value;
    const date = document.getElementById("appointment_date").value;
    if (!doctorId || !date) {
        document.getElementById("slot-container").innerHTML = "";
        return;
    }
    const xhr = new XMLHttpRequest();
    xhr.open("GET", "get_doctor_slots.php?doctor_id=" + doctorId + "&date=" + date, true);
    xhr.onload = function() {
        if (xhr.status === 200) {
            document.getElementById("slot-container").innerHTML = xhr.responseText;
        }
    };
    xhr.send();
}
</script>
</head>
<body>
<header>Book an Appointment</header>

<div class="container">
<form method="POST" action="submit_appointment.php">
    <label for="doctor">Select Doctor:</label>
    <select name="doctor_id" id="doctor_id" onchange="loadDoctorSchedule(this.value)" required>
        <option value="">-- Select Doctor --</option>
        <?php while ($doc = $doctors->fetch_assoc()) { ?>
            <option value="<?php echo $doc['doctor_id']; ?>">
                <?php echo $doc['name'] . " - " . $doc['specialization']; ?>
            </option>
        <?php } ?>
    </select>

    <div id="schedule-info">
        <!-- Weekly schedule table will appear here -->
        <table id="weekly-schedule" style="display:none;">
            <thead>
                <tr>
                    <th>Day</th>
                    <th>Date</th>
                    <th>Start Time</th>
                    <th>End Time</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <!-- Filled dynamically via get_doctor_schedule.php -->
            </tbody>
        </table>
    </div>

    <label for="appointment_date">Select Date:</label>
    <input type="date" name="appointment_date" id="appointment_date" onchange="loadSlots()" required>

    <div id="slot-container">
        <!-- Available slots will appear here after selecting date -->
    </div>

    <label for="priority">Priority Level:</label>
    <select name="priority" id="priority" required>
        <option value="Normal">Normal</option>
        <option value="Follow-up">Follow-up</option>
        <option value="Critical">Critical</option>
    </select>

    <button type="submit">Book Appointment</button>
</form>
</div>
</body>
</html>
