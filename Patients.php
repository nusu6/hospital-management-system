<?php
session_start();

// Redirect if not logged in
if (!isset($_SESSION['patientId'])) {
    header("Location: login.php");
    exit();
}

$patientId = $_SESSION['patientId'];

// Database connection
$servername = "127.0.0.1:3309";
$username = "root";
$password = "";
$dbname = "project_hms";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM patients WHERE patientId = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $patientId);
$stmt->execute();
$result = $stmt->get_result();
$patient = $result->fetch_assoc();
$stmt->close();
$conn->close();
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Your Profile</title>
  <link rel="icon" href="hospital.webp">
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background-color: #f4f8fb;
      color: #333;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }
    .profile-container {
      background-color: #fff;
      padding: 40px;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      width: 500px;
      text-align: center;
    }
    .profile-info {
      margin: 10px 0;
      font-size: 16px;
      text-align: left;
    }
    .profile-info span {
      font-weight: bold;
    }
    .btn {
      padding: 10px 20px;
      background-color: #3498db;
      color: white;
      border: none;
      border-radius: 6px;
      margin-top: 20px;
      cursor: pointer;
    }
    .btn:hover {
      background-color: #2980b9;
    }
  </style>
</head>
<body>

<div class="profile-container">
  <h2>Welcome, <?= htmlspecialchars($patient['name']) ?></h2>
  <div class="profile-info"><span>Patient ID:</span> <?= $patient['patientId'] ?></div>
  <div class="profile-info"><span>Age:</span> <?= $patient['age'] ?></div>
  <div class="profile-info"><span>Phone:</span> <?= $patient['phone'] ?></div>
  <div class="profile-info"><span>Email:</span> <?= $patient['email'] ?></div>
  <div class="profile-info"><span>Address:</span> <?= $patient['address'] ?></div>
  <div class="profile-info"><span>Doctor:</span> <?= $patient['doctorName'] ?></div>

  <a href="billing.php" class="btn">View Bill</a>
  <form method="post" action="logout.php" style="display:inline;">
    <button class="btn" style="background-color: #e74c3c;">Logout</button>
    </form>
    <form method="POST" action="delete_profile.php" onsubmit="return confirm('Are you sure you want to delete your profile? This action cannot be undone.');" style="display:inline;">
  <input type="hidden" name="patientId" value="<?= $patient['patientId'] ?>">
  <button class="btn" type="submit" style="background-color: #c0392b;">Delete Profile</button>


  </form>
</div>

</body>
</html>

