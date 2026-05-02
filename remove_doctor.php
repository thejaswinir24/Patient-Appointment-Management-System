<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "hospital_db");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Handle removal
if (isset($_GET['id'])) {
    $doctor_id = intval($_GET['id']);
    $sql = "DELETE FROM doctor WHERE id=$doctor_id";
    if ($conn->query($sql)) {
        $msg = "<p style='color:green; text-align:center;'>Doctor removed successfully!</p>";
    } else {
        $msg = "<p style='color:red; text-align:center;'>Error: ".$conn->error."</p>";
    }
}

// Fetch all doctors
$result = $conn->query("SELECT * FROM doctor");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Doctors</title>
<style>
body { font-family: Arial,sans-serif; margin:0; padding:0; background: url('images/hospital-bg.jpg') no-repeat center center fixed; background-size: cover; color:#333; }
header { background-color: rgba(0,102,204,0.9); color:#fff; padding:20px; text-align:center; }
h2 { text-align:center; color:#004d99; margin-top:20px; }
table { width:90%; margin:20px auto; border-collapse:collapse; background-color: rgba(255,255,255,0.95); }
th, td { padding:12px; text-align:left; border-bottom:1px solid #ccc; }
th { background-color:#004d99; color:#fff; }
tr:hover { background-color: rgba(0,102,204,0.1); }
a.btn { padding:6px 12px; border-radius:6px; text-decoration:none; color:#fff; margin-right:5px; font-weight:bold; transition:0.3s; }
a.remove-btn { background-color:#dc3545; }
a.remove-btn:hover { background-color:#a71d2a; }
</style>
</head>
<body>
<header>
    <h1>Manage Doctors</h1>
</header>

<?php if(isset($msg)) echo $msg; ?>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Specialization</th>
        <th>Email</th>
        <th>Phone</th>
    </tr>

    <?php if($result->num_rows > 0): ?>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['specialization']; ?></td>
            <td><?php echo $row['email']; ?></td>
            <td><?php echo $row['phone']; ?></td>
            <td>
                <a href="remove_doctor.php?id=<?php echo $row['id']; ?>" class="btn remove-btn" onclick="return confirm('Are you sure you want to remove this doctor?');">Remove</a>
            </td>
        </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr><td colspan="6" style="text-align:center;">No doctors found.</td></tr>
    <?php endif; ?>
</table>
</body>
</html>
