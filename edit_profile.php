<?php
// Connect to DB
$conn = new mysqli("127.0.0.1:3309", "root", "", "project_hms");

// Get patient ID
$patientId = $_GET['patientId'] ?? null;

// Fetch data
if ($patientId) {
    $stmt = $conn->prepare("SELECT * FROM patients WHERE patientId = ?");
    $stmt->bind_param("i", $patientId);
    $stmt->execute();
    $result = $stmt->get_result();
    $patient = $result->fetch_assoc();
}
?>




<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Patient Profile</title>
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f0f4f8;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
    }

    .form-container {
      background-color: #ffffff;
      padding: 40px;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      width: 400px;
    }

    .form-container h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #2c3e50;
    }

    .form-group {
      margin-bottom: 15px;
    }

    .form-group label {
      display: block;
      margin-bottom: 6px;
      font-weight: bold;
      color: #333;
    }

    .form-group input {
      width: 100%;
      padding: 10px;
      border-radius: 6px;
      border: 1px solid #ccc;
      font-size: 14px;
    }

    .form-group input:focus {
      border-color: #3498db;
      outline: none;
    }

    .submit-btn {
      width: 100%;
      padding: 12px;
      background-color: #3498db;
      color: white;
      border: none;
      border-radius: 6px;
      font-size: 16px;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    .submit-btn:hover {
      background-color: #2980b9;
    }
  </style>
</head>

<body>
  <div class="form-container">
    <h2>Edit Patient Profile</h2>
    <form method="POST" action="update_profile.php">
      <input type="hidden" name="patientId" value="<?= $patient['patientId'] ?>">

      <div class="form-group">
        <label>Name:</label>
        <input type="text" name="name" value="<?= $patient['name'] ?>" required>
      </div>

      <div class="form-group">
        <label>Age:</label>
        <input type="number" name="age" value="<?= $patient['age'] ?>" required>
      </div>

      <div class="form-group">
        <label>Phone:</label>
        <input type="text" name="phone" value="<?= $patient['phone'] ?>" required>
      </div>

      <div class="form-group">
        <label>Email:</label>
        <input type="email" name="email" value="<?= $patient['email'] ?>" required>
      </div>

      <div class="form-group">
        <label>Address:</label>
        <input type="text" name="address" value="<?= $patient['address'] ?>" required>
      </div>

      <div class="form-group">
        <label>Doctor's Name:</label>
        <input type="text" name="doctorName" value="<?= $patient['doctorName'] ?>" required>
      </div>

      <button type="submit" class="submit-btn">Update</button>
    </form>
  </div>
</body>

</html>

