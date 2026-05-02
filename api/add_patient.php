<?php
include 'db_connect.php'; // connect to database

// Get the JSON data sent from frontend
$data = json_decode(file_get_contents("php://input"), true);

// Get each value
$name = $data['name'];
$email = $data['email'];
$phone = $data['phone'];

// Insert into patients table
$sql = "INSERT INTO patients (name, email, phone) VALUES ('$name', '$email', '$phone')";

if ($conn->query($sql) === TRUE) {
    echo json_encode(["status" => "success", "message" => "Patient added successfully!"]);
} else {
    echo json_encode(["status" => "error", "message" => $conn->error]);
}
?>
