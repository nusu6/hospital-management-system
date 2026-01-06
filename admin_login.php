<?php
session_start();
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $adminId = $_POST['adminId'];
    $password = $_POST['password'];

    $conn = new mysqli("127.0.0.1:3309", "root", "", "project_hms");
    if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

    // Select plain text password directly
    $stmt = $conn->prepare("SELECT password FROM admin WHERE adminId = ?");
    $stmt->bind_param("s", $adminId);
    $stmt->execute();
    $stmt->bind_result($dbPassword);

    if ($stmt->fetch()) {
        if ($password === $dbPassword) {
            $_SESSION['adminId'] = $adminId;
            header("Location: admin_bill.php");
            exit();
        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "Admin ID not found.";
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Admin Login</title>
  <style>
    body {
      background-color: #f4f8fb;
      font-family: Arial;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }
    .login-box {
      background: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      width: 350px;
    }
    h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #2c3e50;
    }
    input[type="text"], input[type="password"] {
      width: 100%;
      padding: 10px;
      margin: 8px 0;
      border-radius: 6px;
      border: 1px solid #ccc;
    }
    button {
      width: 100%;
      padding: 12px;
      background-color: #3498db;
      border: none;
      color: white;
      font-size: 16px;
      border-radius: 6px;
      cursor: pointer;
    }
    .error {
      color: red;
      text-align: center;
      margin-top: 10px;
    }
  </style>
</head>
<body>
  <div class="login-box">
    <h2>Admin Login</h2>
    <form method="POST">
      <input type="text" name="adminId" placeholder="Admin ID" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit">Login</button>
    </form>
    <?php if ($error): ?>
      <div class="error"><?= $error ?></div>
    <?php endif; ?>
  </div>
</body>
</html>
