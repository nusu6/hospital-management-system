<?php
// add_bill.php
$servername = "127.0.0.1:3309";
$username = "root";
$password = "";
$dbname = "project_hms";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Collect POST data
$patientId = $_POST['patientId'];
$doctorName = $_POST['doctorName']; // New field
$doctor_fee = $_POST['doctor_fee'];
$test_fee = $_POST['test_fee'];
$total = $doctor_fee + $test_fee;
$payment_status = $_POST['payment_status'];
$payment_method = $_POST['payment_method'];

// Insert into bills table
$stmt = $conn->prepare("INSERT INTO bills (patientId, doctorName, doctor_fee, test_fee, total, payment_status, payment_method) VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssdddss", $patientId, $doctorName, $doctor_fee, $test_fee, $total, $payment_status, $payment_method);
$stmt->execute();
$stmt->close();
$conn->close();

// Redirect back with success message
header("Location: admin_bill.php?success=1");
exit();
