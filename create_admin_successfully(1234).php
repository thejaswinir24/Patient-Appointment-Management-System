<?php
// create_admin.php — run once, then delete or rename this file

ini_set('display_errors',1);
error_reporting(E_ALL);

include 'db_connect.php';

// change these values as you like
$admin_name = 'Thejaswini R';
$admin_username = 'admin';
$admin_email = 'tejashwanirrajanna@gmail.com';
$raw_password = 'Admin24@2005'; // change to a secure password

// check if admin exists
$stmt = $conn->prepare("SELECT id FROM admin WHERE username = ?");
$stmt->bind_param("s", $admin_username);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    echo "Admin user already exists. Delete this file after confirming.";
    $stmt->close();
    $conn->close();
    exit;
}
$stmt->close();

$hashed = password_hash($raw_password, PASSWORD_BCRYPT);

$stmt = $conn->prepare("INSERT INTO admin (name, username, email, password) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $admin_name, $admin_username, $admin_email, $hashed);

if ($stmt->execute()) {
    echo "Admin created successfully.<br>";
    echo "Username: {$admin_username} <br>";
    echo "Password: {$raw_password} <br>";
    echo "IMPORTANT: Delete or rename create_admin.php now for security.";
} else {
    echo "Error creating admin: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
