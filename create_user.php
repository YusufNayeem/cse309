<?php
session_start();

// ✅ Only admin can create accounts
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.html");
    exit();
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "userdb";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$firstname = $_POST['firstname'];
$lastname  = $_POST['lastname'];
$phone     = $_POST['phone'];
$dob       = $_POST['dob'];
$password  = $_POST['password'];
$confirm   = $_POST['confirm'];
$role      = $_POST['role'];

if ($password !== $confirm) {
    die("Passwords do not match! <a href='admin.php'>Back</a>");
}

$hashed = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO users (firstname, lastname, phone, dob, password, role)
        VALUES ('$firstname', '$lastname', '$phone', '$dob', '$hashed', '$role')";

if ($conn->query($sql) === TRUE) {
    echo "✅ Account created successfully! <a href='admin.php'>Back to Admin Panel</a>";
} else {
    echo "❌ Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
