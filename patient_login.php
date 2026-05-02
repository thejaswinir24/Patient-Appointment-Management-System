<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hospital_db";

// Connect
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM patient WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            $_SESSION['patient_id'] = $row['id'];
            $_SESSION['patient_name'] = $row['name'];
            header("Location: patient_dashboard.php");
            exit;
        } else {
            $msg = "Incorrect password!";
        }
    } else {
        $msg = "Email not registered!";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Patient Login</title>
<style>
body { font-family: Arial, sans-serif; background: url('images/clinic.jpg') no-repeat center center fixed; background-size: cover; margin:0; padding:0; }
form { background-color: rgba(255,255,255,0.95); max-width: 400px; margin: 80px auto; padding:30px; border-radius:12px; box-shadow:0 4px 15px rgba(0,0,0,0.3); }
h2 { text-align:center; color:#004d99; margin-bottom:20px; }
input { width:100%; padding:10px; margin-top:8px; border-radius:6px; border:1px solid #ccc; }
button { width:100%; padding:10px; margin-top:15px; border-radius:6px; background:#004d99; color:#fff; font-weight:bold; cursor:pointer; }
button:hover { background:#003366; }
.message { text-align:center; color:red; font-weight:bold; margin-bottom:10px; }
</style>
</head>
<body>
<form method="post" action="">
<h2>Patient Login</h2>
<?php if($msg) echo "<p class='message'>$msg</p>"; ?>
<label>Email</label>
<input type="email" name="email" required>
<label>Password</label>
<input type="password" name="password" required>
<button type="submit">Login</button>
<p style="text-align:center; margin-top:10px;">New patient? <a href="patient_register.php">Register Here</a></p>
</form>
</body>
</html>
