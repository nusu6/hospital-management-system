<?php
$success = $error = '';
$patientId = $_GET['patientId'] ?? '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $patientId = $_POST['patientId'];
    $newPassword = $_POST['newPassword'];
    $confirmPassword = $_POST['confirmPassword'];

    if ($newPassword === $confirmPassword) {
        $conn = new mysqli("127.0.0.1:3309", "root", "", "project_hms");

        if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE patients SET password=? WHERE patientId=?");
        $stmt->bind_param("ss", $hashedPassword, $patientId);
        if ($stmt->execute()) {
            $success = "Password has been reset successfully. Redirecting to login page...";
            
            $redirect = true;
        } else {
            $error = "Error resetting password.";
        }

        $stmt->close();
        $conn->close();
    } else {
        $error = "Passwords do not match.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reset Password</title>
    <link rel="icon" type="image/png" href="hospital.webp">
    <style>
        /* Same styles as before */
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background-color: #f4f8fb;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .form-container {
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            width: 400px;
        }
        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #2c3e50;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #34495e;
        }
        input[type="password"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
            box-sizing: border-box;
        }
        input[type="submit"] {
            width: 100%;
            padding: 12px;
            background-color: #3498db;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 10px;
        }
        input[type="submit"]:hover {
            background-color: #2980b9;
        }
        .message {
            text-align: center;
            margin-top: 15px;
            font-size: 14px;
        }
        .message.success {
            color: #27ae60;
        }
        .message.error {
            color: #e74c3c;
        }
        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #3498db;
            text-decoration: none;
            font-size: 14px;
        }
        .back-link:hover {
            text-decoration: underline;
        }
    </style>

    <?php if (!empty($redirect)): ?>
    <script>
        setTimeout(() => {
            window.location.href = "patients.php";
        }, 2000); // Redirect after 2 seconds
    </script>
    <?php endif; ?>
</head>
<body>

    <div class="form-container">
        <h2>Reset Password</h2>
        <form method="post">
            <input type="hidden" name="patientId" value="<?php echo htmlspecialchars($patientId); ?>">

            <div class="form-group">
                <label for="newPassword">New Password</label>
                <input type="password" id="newPassword" name="newPassword" required>
            </div>

            <div class="form-group">
                <label for="confirmPassword">Confirm New Password</label>
                <input type="password" id="confirmPassword" name="confirmPassword" required>
            </div>

            <input type="submit" value="Reset Password">

            <?php if ($success): ?>
                <div class="message success"><?php echo $success; ?></div>
            <?php elseif ($error): ?>
                <div class="message error"><?php echo $error; ?></div>
            <?php endif; ?>
        </form>

        <a href="login.php" class="back-link">Back to Login</a>
    </div>

</body>
</html>
