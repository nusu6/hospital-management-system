<?php
$conn = new mysqli("127.0.0.1:3309", "root", "", "project_hms");

$stmt = $conn->prepare("UPDATE patients SET name=?, age=?, phone=?, email=?, address=?, doctorName=? WHERE patientId=?");
$stmt->bind_param("sissssi", $_POST['name'], $_POST['age'], $_POST['phone'], $_POST['email'], $_POST['address'], $_POST['doctorName'], $_POST['patientId']);
$stmt->execute();

echo "Profile updated successfully! <a href='patients.php'>Back to Profiles</a>";
?>
