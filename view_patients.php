<?php
$conn = new mysqli("localhost","root","","hospital_db");
if($conn->connect_error) die("Connection failed: ".$conn->connect_error);

$res = $conn->query("SELECT id, name, email, phone FROM patient ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>All Patients</title>
<style>
body { font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif; margin:0; padding:0; background:url('images/hospital-bg.jpg') no-repeat center center fixed; background-size:cover; color:#333; }
header { background-color:rgba(0,102,204,0.9); color:#fff; text-align:center; padding:20px; }
table { width:90%; margin:30px auto; border-collapse:collapse; background-color:rgba(255,255,255,0.95); box-shadow:0 4px 10px rgba(0,0,0,0.3); border-radius:10px; overflow:hidden; }
th, td { padding:12px; text-align:left; border-bottom:1px solid #ccc; }
th { background-color:#004d99; color:#fff; }
tr:hover { background-color:rgba(0,102,204,0.1); }
a.back { display:inline-block; margin:20px auto; background-color:#004d99; color:#fff; padding:10px 15px; border-radius:8px; text-decoration:none; font-weight:bold; }
a.back:hover { background-color:#003366; }
</style>
</head>
<body>
<header><h1>Registered Patients</h1></header>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Phone</th>
    </tr>
    <?php
    if($res->num_rows > 0){
        while($row = $res->fetch_assoc()){
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['name']}</td>
                    <td>{$row['email']}</td>
                    <td>{$row['phone']}</td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='4' style='text-align:center;'>No patients found.</td></tr>";
    }
    ?>
</table>

<div style="text-align:center;">
    <a href="admin_dashboard.php" class="back">⬅ Back to Dashboard</a>
</div>
</body>
</html>
