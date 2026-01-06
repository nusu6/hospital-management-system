<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION['patientId']) || !isset($_POST['patientId'])) {
    header("Location: login.php");
    exit();
}

$patientId = $_POST['patientId'];

$servername = "127.0.0.1:3309";
$username = "root";
$password = "";
$dbname = "project_hms";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Delete dependent records
$conn->query("DELETE FROM bills WHERE patientId = '$patientId'");
$conn->query("DELETE FROM appointments WHERE patientId = '$patientId'");
// Add more if necessary

$stmt = $conn->prepare("DELETE FROM patients WHERE patientId = ?");
$stmt->bind_param("s", $patientId);

if ($stmt->execute()) {
    session_destroy();
    header("Location: login.php?msg=deleted");
    exit();
} else {
    echo "Error deleting profile: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
