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
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $password = $_POST['password'];
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Check if email exists
    $check = $conn->query("SELECT * FROM patient WHERE email='$email'");
    if ($check->num_rows > 0) {
        $msg = "Email already registered!";
    } else {
        // Insert new patient
        $conn->query("INSERT INTO patient (name, email, phone, password) 
                     VALUES ('$name','$email','$phone','$hashed_password')");
        $msg = "Registration successful!";
        header("Refresh:2; url=patient_login.php"); // redirect after 2 sec
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Patient Registration</title>
<style>
body {
    font-family: Arial, sans-serif;
    background: url('images/clinic.jpg') no-repeat center center fixed;
    background-size: cover;
    margin:0; padding:0;
}
form {
    background-color: rgba(255,255,255,0.95);
    max-width: 400px;
    margin: 80px auto;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.3);
}
h2 { text-align:center; color:#004d99; margin-bottom:20px; }
input { width:100%; padding:10px; margin-top:8px; border-radius:6px; border:1px solid #ccc; }
button { width:100%; padding:10px; margin-top:15px; border-radius:6px; background:#004d99; color:#fff; font-weight:bold; cursor:pointer; }
button:hover { background:#003366; }
.message { text-align:center; color:red; font-weight:bold; margin-bottom:10px; }
</style>
</head>
<body>
<form method="post" action="">
<h2>Patient Registration</h2>
<?php if($msg) echo "<p class='message'>$msg</p>"; ?>
<label>Name</label>
<input type="text" name="name" required>
<label>Email</label>
<input type="email" name="email" required>
<label>Phone</label>
<input type="text" name="phone" required>
<label>Password</label>
<input type="password" name="password" required>
<button type="submit">Register</button>
<p style="text-align:center; margin-top:10px;">Already registered? <a href="patient_login.php">Login Here</a></p>
</form>
</body>
</html>
