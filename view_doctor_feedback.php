<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

$conn = new mysqli("localhost", "root", "", "hospital_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$res = $conn->query("SELECT * FROM general_feedback ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>General Feedback - Admin Dashboard</title>
<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin:0; padding:0;
    background: url('../images/hospital-bg.jpg') no-repeat center center fixed;
    background-size: cover;
    color:#333;
}
header {
    background-color: rgba(0,102,204,0.9);
    color: #fff;
    padding: 20px;
    text-align: center;
    font-size: 24px;
}
.container {
    padding: 30px;
    max-width: 1000px;
    margin: 0 auto;
    background-color: rgba(255,255,255,0.95);
    border-radius: 12px;
}
table {
    width: 100%;
    border-collapse: collapse;
}
th, td {
    padding: 12px;
    border-bottom: 1px solid #ccc;
    text-align: left;
}
th {
    background-color: #004d99;
    color: #fff;
}
tr:hover {
    background-color: rgba(0,102,204,0.1);
}
</style>
</head>
<body>

<header>General Feedback</header>

<div class="container">
<?php
if ($res->num_rows > 0) {
    echo "<table>
            <tr>
                <th>ID</th>
                <th>Patient Name</th>
                <th>Message</th>
                <th>Date Submitted</th>
            </tr>";
    while ($row = $res->fetch_assoc()) {
        echo "<tr>
                <td>{$row['id']}</td>
                <td>".htmlspecialchars($row['patient_name'])."</td>
                <td>".htmlspecialchars($row['msg'])."</td>
                <td>{$row['created_at']}</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "<p style='text-align:center;'>No general feedbacks submitted yet.</p>";
}
?>
</div>

</body>
</html>
