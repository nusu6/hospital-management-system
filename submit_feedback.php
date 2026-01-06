<?php
// Connect to the database
$servername = "127.0.0.1:3309";
$username = "root";
$password = "";
$dbname = "project_hms";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Collect POST data
$name = $_POST['name'];
$email = $_POST['email'];
$experience = $_POST['experience'];
$message = $_POST['message'];

// Prepare and bind
$stmt = $conn->prepare("INSERT INTO feedback (name, email, experience, message) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $name, $email, $experience, $message);

// Execute and redirect
if ($stmt->execute()) {
  echo "
    <script>
      alert('Thank you for your feedback!');
      window.location.href = 'home.html';
    </script>
  ";
} else {
  echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
