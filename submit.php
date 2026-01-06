<?php
// Database connection
$servername = "127.0.0.1:3309";
$username = "root";  // Your MySQL username
$password = "";      // Your MySQL password
$dbname = "project_hms";  // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form data
$patientId = $_POST['patientId'];
$name = $_POST['name'];
$age = $_POST['age'];
$phone = $_POST['phone'];
$email = $_POST['email'];
$address = $_POST['address'];
$doctorName = $_POST['doctorName'];
$password = $_POST['password'];
$confirmPassword = $_POST['confirmPassword'];

if (empty($name) || empty($age) || empty($email)) {
    echo "Please fill in all required fields.";
    exit();
}


// Check if passwords match
if ($password !== $confirmPassword) {
    echo "<script>alert('Passwords do not match!'); window.history.back();</script>";
exit();

}

// Check if the patientId already exists
$sql_check = "SELECT * FROM patients WHERE patientId = ?";
$stmt_check = $conn->prepare($sql_check);
$stmt_check->bind_param("s", $patientId);
$stmt_check->execute();
$stmt_check->store_result();

if ($stmt_check->num_rows > 0) {
    echo "Patient ID already exists!";
    $stmt_check->close();
    $conn->close();
    exit();
}

// Hash the password before storing it
$hashedPassword = password_hash($password, PASSWORD_BCRYPT);

// Insert data into the database
$sql = "INSERT INTO patients (patientId, name, age, phone, email, address, doctorName, password) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssisssss", $patientId, $name, $age, $phone, $email, $address, $doctorName, $hashedPassword);

if ($stmt->execute()) {
   echo "<script>alert('Patient profile created successfully!'); window.location.href='login.php';</script>";

} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
