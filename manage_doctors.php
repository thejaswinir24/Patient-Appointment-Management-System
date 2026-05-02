<?php
session_start();

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hospital_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Handle delete request
if (isset($_GET['delete_id'])) {
    $doctor_id = intval($_GET['delete_id']);
    if($conn->query("DELETE FROM doctor WHERE doctor_id=$doctor_id")) {
        $msg = "Doctor removed successfully!";
    } else {
        $msg = "Error: ".$conn->error;
    }
}

// Fetch all doctors
$res = $conn->query("SELECT * FROM doctor ORDER BY name ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Doctors</title>
<style>
body { font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin:0; padding:0; background:url('images/hospital-bg.jpg') no-repeat center center fixed; background-size:cover; color:#333; }
header { background-color: rgba(0,102,204,0.9); color:#fff; padding:20px; text-align:center; }
h2 { text-align:center; color:#004d99; margin-top:20px; }
table { width:90%; margin:20px auto; border-collapse:collapse; background-color: rgba(255,255,255,0.95); }
th, td { padding:12px; text-align:left; border-bottom:1px solid #ccc; }
th { background-color:#004d99; color:#fff; }
tr:hover { background-color: rgba(0,102,204,0.1); }
a.btn { padding:6px 12px; border-radius:6px; text-decoration:none; color:#fff; margin-right:5px; font-weight:bold; transition:0.3s; }
a.add { background-color:#28a745; } a.add:hover { background-color:#1e7e34; }
 a.remove-btn { padding:6px 12px; border-radius:6px; text-decoration:none; color:#fff; background-color:#dc3545; font-weight:bold; transition:0.3s; }
a.remove { background-color:#dc3545; } a.remove:hover { background-color:#a71d2a; }
.header-buttons { 
    display:flex; 
    justify-content:flex-end;  /* aligns buttons to the right */
    gap:15px;                  /* space between buttons */
    margin:20px; 
}

.add-btn { 
    background-color:#28a745; 
}
.add-btn:hover { 
    background-color:#1e7e34; 
}

.remove-btn { 
    background-color:#dc3545; 
}
.remove-btn:hover { 
    background-color:#a71d2a; 
}

</style>
</head>
<body>
<header>
    <h1>Manage Doctors</h1>
</header>

<div style="text-align:center; margin-top:20px;">
    <a href="add_doctor.php" class="btn add">Add New Doctor</a>
   <a href="manage_doctors.php" class="remove-btn">Remove Doctor</a>
    <div class="container">
</div>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Specialization</th>
        <th>Email</th>
        <th>Phone</th>
    </tr>
    <?php
    if($res->num_rows > 0){
        while($row = $res->fetch_assoc()){
            echo "<tr>
                    <td>{$row['doctor_id']}</td>
                    <td>{$row['name']}</td>
                    <td>{$row['specialization']}</td>
                    <td>{$row['email']}</td>
                    <td>{$row['phone']}</td>
                    <td>
                        <a href='manage_doctors.php?delete_id={$row['doctor_id']}' class='btn remove' onclick=\"return confirm('Are you sure you want to remove this doctor?')\">Remove</a>
                    </td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='6' style='text-align:center;'>No doctors found</td></tr>";
    }
    ?>
</table>
</body>
</html>
