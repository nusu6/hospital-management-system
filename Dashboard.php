<?php
session_start();


// Database connection
$servername = "127.0.0.1:3309";
$username = "root";
$password = "";
$dbname = "project_hms";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get selected doctor name
$filterDoctor = isset($_GET['filterDoctor']) ? $_GET['filterDoctor'] : '';

// Fetch all doctor names for dropdown
$doctorNames = [];
$doctorResult = $conn->query("SELECT DISTINCT doctorName FROM patients ORDER BY doctorName");
if ($doctorResult && $doctorResult->num_rows > 0) {
    while ($row = $doctorResult->fetch_assoc()) {
        $doctorNames[] = $row['doctorName'];
    }
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard</title>
  <link rel="icon" type="image/png" href="hospital.webp">
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background-color: #f4f8fb;
      color: #333;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
    }

    .dashboard-container {
      background-color: #fff;
      padding: 40px;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      width: 400px;
    }

    .dashboard-container h2 {
      text-align: center;
      margin-bottom: 30px;
      color: #343a40;
    }

    .form-group {
      margin-bottom: 20px;
      position: relative;
    }

    .form-group label {
      display: block;
      margin-bottom: 8px;
      font-weight: bold;
    }

    .form-group input,
    .form-group textarea {
      width: 100%;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 14px;
    }

    .toggle-password {
      position: absolute;
      right: 10px;
      top: 38px;
      background-color: #eee;
      border: none;
      cursor: pointer;
      padding: 5px;
      border-radius: 5px;
      font-size: 12px;
    }

    .btn {
      width: 100%;
      padding: 12px;
      background-color: #3498db;
      color: white;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-size: 16px;
      margin-top: 15px;
    }

    .btn:hover {
      background-color: #2980b9;
    }

    .login-link {
      display: block;
      text-align: center;
      margin-top: 20px;
      color: #3498db;
      text-decoration: none;
      font-size: 16px;
    }

    .login-link:hover {
      text-decoration: underline;
    }

    .error {
      color: red;
      font-size: 14px;
      margin-top: -15px;
      margin-bottom: 15px;
      display: none;
    }
  </style>
</head>

<body>

  <div class="dashboard-container">
    <h2>Patient Profile Form</h2>
    <form id="profileForm" action="submit.php" method="post">
      <div class="form-group">
        <label for="patientId">Patient ID</label>
        <input type="text" id="patientId" name="patientId" required>
      </div>

      <div class="form-group">
        <label for="name">Name</label>
        <input type="text" id="name" name="name" required>
      </div>

      <div class="form-group">
        <label for="age">Age</label>
        <input type="number" id="age" name="age" required>
      </div>

      <div class="form-group">
        <label for="phone">Phone Number</label>
        <input type="tel" id="phone" name="phone" required>
      </div>

      <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" required>
      </div>

      <div class="form-group">
        <label for="address">Address</label>
        <textarea id="address" name="address" rows="3" required></textarea>
      </div>

      <div class="form-group">
          <label for="doctorName">Doctor's Name</label>
          <select name="doctorName" id="doctorName" required>
            <option value="">-- Select Doctor --</option>
            <option value="Dr. Namlee Sharmin">Dr. Namlee Sharmin</option>
            <option value="Dr. Shila Jahan">Dr. Shila Jahan</option>
            <option value="Dr. Kushi Dastagy">Dr. Kushi Dastagy</option>
            <option value="Dr. Azim Biswas">Dr. Azim Biswas</option>
            <option value="Dr. Ashish Kumar Roy">Dr. Ashish Kumar Roy</option>
            <option value="Dr. Shehnaj Nahar">Dr. Shehnaj Nahar</option>
            <option value="Dr. Tuhin Hossain">Dr. Tuhin Hossain</option>
            <option value="Afroza Rozy">Afroza Rozy</option>
          </select>
        </div>

      <!-- Password Field with Toggle -->
      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>
        <button type="button" class="toggle-password" onclick="togglePassword('password')">Show</button>
      </div>

      <!-- Confirm Password Field with Toggle -->
      <div class="form-group">
        <label for="confirmPassword">Confirm Password</label>
        <input type="password" id="confirmPassword" name="confirmPassword" required>
        <button type="button" class="toggle-password" onclick="togglePassword('confirmPassword')">Show</button>
      </div>

      <div class="error" id="errorMsg">Passwords do not match!</div>

      <button type="submit" class="btn">Submit</button>
    </form>

    <a href="login.php" class="login-link">Already have an account?</a>
  </div>

  <script>
    // Toggle show/hide password
    function togglePassword(fieldId) {
      const input = document.getElementById(fieldId);
      if (input.type === "password") {
        input.type = "text";
      } else {
        input.type = "password";
      }
    }

    // Password confirmation validation
    const form = document.getElementById('profileForm');
    const errorMsg = document.getElementById('errorMsg');

    form.addEventListener('submit', function (e) {
      const password = document.getElementById('password').value;
      const confirmPassword = document.getElementById('confirmPassword').value;

      if (password !== confirmPassword) {
        e.preventDefault();
        errorMsg.style.display = 'block';
      } else {
        errorMsg.style.display = 'none';
      }
    });
  </script>

</body>

</html>
