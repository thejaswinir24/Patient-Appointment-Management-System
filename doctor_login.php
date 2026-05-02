<?php
// doctor_login.php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// If doctor is already logged in, redirect to dashboard
if (isset($_SESSION['doctor_id'])) {
    header("Location: doctor_dashboard.php");
    exit;
}

// Database connection
$conn = new mysqli("localhost", "root", "", "hospital_db");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$msg = "";

// When login form is submitted
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Fetch doctor by email only
    $sql = "SELECT * FROM doctor WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows === 1) {
        $doctor = $result->fetch_assoc();

        // Verify hashed password
        if (password_verify($password, $doctor['password'])) {
            $_SESSION['doctor_id'] = $doctor['doctor_id'];
            $_SESSION['doctor_name'] = $doctor['name'];
            $_SESSION['doctor_email'] = $doctor['email'];
            $_SESSION['doctor_specialization'] = $doctor['specialization'];
            header("Location: doctor_dashboard.php");
            exit;
        } else {
            $msg = "Invalid email or password!";
        }
    } else {
        $msg = "Invalid email or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Doctor Login</title>
<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin: 0;
    padding: 0;
    background: url('images/hospital-bg.jpg') no-repeat center center fixed;
    background-size: cover;
    color: #333;
}
header {
    background-color: rgba(0,102,204,0.9);
    color: white;
    text-align: center;
    padding: 20px;
}
form {
    background-color: rgba(255,255,255,0.95);
    max-width: 400px;
    margin: 60px auto;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.3);
}
h2 {
    text-align: center;
    color: #004d99;
    margin-bottom: 20px;
}
label {
    font-weight: bold;
}
input {
    width: 100%;
    padding: 10px;
    margin-top: 8px;
    margin-bottom: 15px;
    border-radius: 6px;
    border: 1px solid #ccc;
}
button {
    width: 100%;
    background-color: #004d99;
    color: white;
    border: none;
    padding: 10px;
    font-weight: bold;
    border-radius: 6px;
    cursor: pointer;
    transition: 0.3s;
}
button:hover {
    background-color: #003366;
}
.message {
    text-align: center;
    font-weight: bold;
    margin-bottom: 10px;
    color: red;
}
</style>
</head>
<body>
<header>
    <h1>Doctor Login</h1>
</header>

<form method="post" action="">
    <h2>Login to Your Account</h2>
    <?php if ($msg) echo "<div class='message'>$msg</div>"; ?>

    <label for="email">Email</label>
    <input type="email" name="email" id="email" required>

    <label for="password">Password</label>
    <input type="password" name="password" id="password" required>

    <button type="submit">Login</button>
</form>
</body>
</html>
