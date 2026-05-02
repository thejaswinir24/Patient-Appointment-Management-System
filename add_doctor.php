<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hospital_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$msg = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST['name']);
    $specialization = $conn->real_escape_string($_POST['specialization']);
    $email = $conn->real_escape_string($_POST['email']);
    $phone = $conn->real_escape_string($_POST['phone']);
     $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // secure hashing

    // Check if email already exists
    $check = $conn->query("SELECT * FROM doctor WHERE email='$email'");
    if ($check->num_rows > 0) {
        $msg = "<p style='color:red;text-align:center;'>Email already registered!</p>";
    } else {
        $sql = "INSERT INTO doctor (name,specialization,email,phone,password) VALUES ('$name','$specialization','$email','$phone','$password')";
        if ($conn->query($sql) === TRUE) {
            $msg = "<p style='color:green;text-align:center;'>Doctor added successfully!</p>";
        } else {
            $msg = "<p style='color:red;text-align:center;'>Error: ".$conn->error."</p>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Doctor</title>
<style>
body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin:0; padding:0; background:url('images/hospital-bg.jpg') no-repeat center center fixed; background-size:cover; color:#333; }
header { background-color: rgba(0,102,204,0.9); color:#fff; padding:20px; text-align:center; }
main { display:flex; justify-content:center; align-items:center; height:calc(100vh - 80px); }
form { background-color: rgba(255,255,255,0.95); padding:30px; border-radius:12px; width:400px; box-shadow:0 4px 10px rgba(0,0,0,0.3); }
form h2 { text-align:center; color:#004d99; }
input, select, button { width:100%; padding:10px; margin:10px 0; border-radius:6px; border:1px solid #ccc; }
button { background-color:#004d99; color:#fff; font-weight:bold; cursor:pointer; }
button:hover { background-color:#003366; }
label { font-weight:bold; }
</style>
</head>
<body>
<header>
    <h1>Add Doctor</h1>
</header>
<main>
<form action="" method="post">
    <h2>New Doctor Details</h2>
    <?php echo $msg; ?>
    <label for="name">Full Name</label>
    <input type="text" id="name" name="name" required>

    <label for="specialization">Specialization</label>
    <input type="text" id="specialization" name="specialization" required>

    <label for="email">Email</label>
    <input type="email" id="email" name="email" required>

    <label for="phone">Phone</label>
    <input type="tel" id="phone" name="phone" required>
     <label for="password">Password</label>
    <input type="text" name="password" id="password" placeholder="Set initial password" required>
    <button type="submit">Add Doctor</button>
</form>
</main>
</body>
</html>
