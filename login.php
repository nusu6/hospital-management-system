<?php
// Database connection
$servername = "127.0.0.1:3309";
$username = "root";
$password = "";
$dbname = "project_hms";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$loginError = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get patient ID and password from POST
    $patientId = isset($_POST['patientId']) ? $_POST['patientId'] : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    if (!empty($patientId) && !empty($password)) {
        // Use prepared statement to prevent SQL injection
        $stmt = $conn->prepare("SELECT * FROM patients WHERE patientId = ?");
        $stmt->bind_param("s", $patientId);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            // Check if the password matches
            if (password_verify($password, $row['password'])) {
               session_start();
                    session_regenerate_id(true); // Add this for security
                         $_SESSION['patientId'] = $patientId;

                // Login successful, redirect to patient dashboard or home
                header("Location: patients.php");
                exit();
            } else {
                $loginError = 'Invalid Inputs. Please try again.';
            }
        } else {
            $loginError = 'No account found with this Patient ID.';
        }
        $stmt->close();
    } else {
        $loginError = 'Please fill in both fields.';
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Login</title>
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

        .login-container {
            background-color: #fff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 400px;
        }

        .login-container h2 {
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

        .form-group input {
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

        .register-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #3498db;
            text-decoration: none;
            font-size: 16px;
        }

        .register-link:hover {
            text-decoration: underline;
        }

        .error-message {
            color: #e74c3c;
            font-size: 14px;
            text-align: center;
            margin-top: 10px;
        }
    </style>
</head>

<body>

    <div class="login-container">
        <h2>Patient Login</h2>
       <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">

            <div class="form-group">
                <label for="patientId">Patient ID</label>
                
  <input type="text" id="patientId" name="patientId" required pattern="[A-Za-z0-9]+" title="Only letters and numbers allowed">

            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
                <button type="button" class="toggle-password" onclick="togglePassword()">Show</button>
            </div>

            <button type="submit" class="btn">Login</button>

            <!-- Display error message if login fails -->
            <?php if ($loginError): ?>
                <div class="error-message"><?php echo $loginError; ?></div>
            <?php endif; ?>
        </form>

        <a href="dashboard.html" class="register-link">Don't have an account? Register</a>
        <a href="forgot_password.php" class="register-link">Forgot your password?</a>

    </div>

    <script>
        function togglePassword() {
            const passwordField = document.getElementById('password');
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
            } else {
                passwordField.type = 'password';
            }
        }
    </script>

</body>

</html>
