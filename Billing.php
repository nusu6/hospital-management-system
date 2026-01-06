<?php
session_start();

if (!isset($_SESSION['patientId'])) {
    header("Location: login.php");
    exit();
}

$servername = "127.0.0.1:3309";
$username = "root";
$password = "";
$dbname = "project_hms";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$patientId = $_SESSION['patientId'];

// Get bill info from bills table
$sql = "SELECT b.*, p.name FROM bills b JOIN patients p ON b.patientId = p.patientId WHERE b.patientId = ? ORDER BY b.bill_id desc LIMIT 1";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

$stmt->bind_param("s", $patientId);
$stmt->execute();
$result = $stmt->get_result();
$bill = $result->fetch_assoc();

if (!$bill) {
    die("No billing record found for this patient.");
}

$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Billing - Patient</title>
  <link rel="icon" type="image/png" href="hospital.webp">
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f4f8fb;
      margin: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .bill-container {
      background-color: #fff;
      padding: 40px;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
      width: 400px;
      text-align: center;
    }

    h2 {
      color: #333;
      margin-bottom: 20px;
    }

    .bill-item, .profile-info {
      margin: 12px 0;
      font-size: 16px;
      text-align: left;
    }

    .bill-item span {
      float: right;
      font-weight: bold;
    }

    .total {
      font-size: 18px;
      margin-top: 20px;
      border-top: 1px solid #ccc;
      padding-top: 15px;
      font-weight: bold;
    }

    .btn-logout, .btn-download {
      margin-top: 15px;
      padding: 10px 20px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      color: white;
      font-size: 14px;
    }

    .btn-logout {
      background-color: #e74c3c;
    }

    .btn-download {
      background-color: #040485;
    }

    .btn-logout:hover {
      background-color: #c0392b;
    }

    .btn-download:hover {
      background-color: #2a4ed1;
    }
  </style>
</head>
<body>

<div class="bill-container">
  <h2>Billing Information</h2>
  <p><strong>Patient ID:</strong> <?= htmlspecialchars($patientId) ?></p>
  <p><strong>Name:</strong> <?= htmlspecialchars($bill['name']) ?></p>
  <p><strong>Doctor:</strong> <?= htmlspecialchars($bill['doctorName']) ?></p>

  <div class="bill-item">Test Fee <span>৳<?= number_format($bill['test_fee'], 2) ?></span></div>
  <div class="bill-item">Doctor Fee <span>৳<?= number_format($bill['doctor_fee'], 2) ?></span></div>

  <div class="profile-info">Payment Status: <strong><?= htmlspecialchars($bill['payment_status'] ?? 'N/A') ?></strong></div>
  <div class="profile-info">Payment Method: <strong><?= htmlspecialchars($bill['payment_method'] ?? 'N/A') ?></strong></div>

  <div class="total">Total: ৳<?= number_format($bill['total'], 2) ?></div>

  <form action="logout.php" method="post">
    <button class="btn-logout" type="submit">Logout</button>
  </form>

  <button class="btn-download" onclick="downloadBillPDF()">Download Bill</button>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script>
function downloadBillPDF() {
  const { jsPDF } = window.jspdf;
  const doc = new jsPDF();

  doc.setFontSize(16);
  doc.text("Blue Rose Hospital - Billing Receipt", 20, 20);

  const lines = [
    "Patient ID: <?= $patientId ?>",
    "Name: <?= $bill['name'] ?>",
    "Doctor: <?= $bill['doctorName'] ?>",
    "Doctor Fee: ৳<?= number_format($bill['doctor_fee'], 2) ?>",
    "Test Fee: ৳<?= number_format($bill['test_fee'], 2) ?>",
    "Total: ৳<?= number_format($bill['total'], 2) ?>",
    "Payment Status: <?= $bill['payment_status'] ?>",
    "Payment Method: <?= $bill['payment_method'] ?? 'N/A' ?>"
  ];

  let y = 40;
  lines.forEach(line => {
    doc.text(line, 20, y);
    y += 10;
  });

  doc.save("Bill_<?= $patientId ?>.pdf");
}
</script>

</body>
</html>
