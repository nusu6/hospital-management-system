<?php
session_start();

// Redirect if admin not logged in
if (!isset($_SESSION['adminId'])) {
    header("Location: admin_login.php");
    exit();
}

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

// Fetch filtered or all patients
$patients = [];
if ($filterDoctor) {
    $stmt = $conn->prepare("SELECT patientId, name, doctorName FROM patients WHERE doctorName = ?");
    $stmt->bind_param("s", $filterDoctor);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query("SELECT patientId, name, doctorName FROM patients");
}

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $patients[] = $row;
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Patient Bill - Admin Panel</title>
  <link rel="icon" href="hospital.webp">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(to right, #f0f4f7, #e6ecf0);
      margin: 0;
      padding: 40px;
    }

    .container {
      display: flex;
      gap: 30px;
      justify-content: center;
      align-items: flex-start;
      flex-wrap: wrap;
    }

    .card {
      background-color: #ffffff;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 8px 18px rgba(0, 0, 0, 0.1);
    }

    .form-container {
      width: 420px;
    }

    .list-container {
      flex: 1;
      min-width: 420px;
      max-height: 600px;
      overflow-y: auto;
    }

    h2 {
      text-align: center;
      margin-bottom: 25px;
      color: #2d3e50;
    }

    .form-group {
      margin-bottom: 18px;
    }

    .form-group label {
      font-weight: bold;
      display: block;
      margin-bottom: 6px;
      color: #333;
    }

    .form-group input,
    .form-group select {
      width: 100%;
      padding: 12px;
      border-radius: 6px;
      border: 1px solid #ccc;
      font-size: 15px;
    }

    button {
      width: 100%;
      padding: 12px;
      background-color: #007bff;
      color: white;
      border: none;
      border-radius: 6px;
      font-size: 16px;
      cursor: pointer;
      margin-top: 10px;
    }

    button:hover {
      background-color: #0056b3;
    }

    .success {
      color: green;
      text-align: center;
      margin-bottom: 15px;
      font-weight: bold;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
    }

    th, td {
      padding: 10px;
      border: 1px solid #ddd;
      text-align: center;
    }

    th {
      background-color: #007bff;
      color: white;
    }

    .bottom-buttons {
      display: flex;
      justify-content: space-between;
      margin-top: 25px;
    }

    .feedback-btn {
      background-color: #28a745;
    }

    .feedback-btn:hover {
      background-color: #1e7e34;
    }

    .logout-btn {
      background-color: #dc3545;
    }

    .logout-btn:hover {
      background-color: #b52a37;
    }
  </style>
</head>
<body>

  <div class="container">

    <!-- Add Bill Form -->
    <div class="card form-container">
      <h2>Add Patient Bill</h2>

      <?php if (isset($_GET['success'])): ?>
        <div class="success">✅ Bill added successfully!</div>
      <?php endif; ?>

      <form action="add_bill.php" method="POST">
        <div class="form-group">
          <label for="patientId">Patient ID</label>
          <input type="text" name="patientId" id="patientId" required>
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

        <div class="form-group">
          <label for="doctor_fee">Doctor Fee (৳)</label>
          <input type="number" name="doctor_fee" id="doctor_fee" step="0.01" required>
        </div>

        <div class="form-group">
          <label for="test_fee">Test Fee (৳)</label>
          <input type="number" name="test_fee" id="test_fee" step="0.01" required>
        </div>

        <div class="form-group">
          <label for="payment_status">Payment Status</label>
          <select name="payment_status" id="payment_status">
            <option value="Unpaid">Unpaid</option>
            <option value="Paid">Paid</option>
          </select>
        </div>

        <div class="form-group">
          <label for="payment_method">Payment Method</label>
          <input type="text" name="payment_method" id="payment_method" placeholder="e.g., Cash, Bkash">
        </div>

        <button type="submit">Add Bill</button>
      </form>

      <div class="bottom-buttons">
        <form action="view_feedback.php" method="get" style="margin-right: 10px;">
          <button class="feedback-btn" type="submit">View Feedback</button>
        </form>
        <form action="logout.php" method="post">
          <button class="logout-btn" type="submit">Logout</button>
        </form>
      </div>
    </div>

    <!-- Patient List -->
    <div class="card list-container">
      <h2>Patient List with Doctor</h2>

<!-- Doctor filter dropdown -->
<form method="GET" style="margin-bottom: 20px;">
  <label for="filterDoctor" style="font-weight:bold;">Filter by Doctor:</label>
  <select name="filterDoctor" id="filterDoctor" onchange="this.form.submit()" style="padding: 8px; margin-left: 10px;">
    <option value="">-- All Doctors --</option>
    <?php foreach ($doctorNames as $doc): ?>
      <option value="<?= htmlspecialchars($doc) ?>" <?= $filterDoctor == $doc ? 'selected' : '' ?>>
        <?= htmlspecialchars($doc) ?>
      </option>
    <?php endforeach; ?>
  </select>
</form>


      <table>
        <thead>
          <tr>
            <th>Patient ID</th>
            <th>Patient Name</th>
            <th>Doctor Name</th>
          </tr>
        </thead>
        <tbody>
          <?php if (count($patients) > 0): ?>
            <?php foreach ($patients as $p): ?>
              <tr>
                <td><?= htmlspecialchars($p['patientId']) ?></td>
                <td><?= htmlspecialchars($p['name']) ?></td>
                <td><?= htmlspecialchars($p['doctorName']) ?></td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="3">No patients found.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

  </div>

</body>
</html>
<?php $conn->close(); ?>
