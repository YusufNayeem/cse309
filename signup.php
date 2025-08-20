<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "userdb";

// Connect
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

$firstname = $_POST['firstname'];
$lastname = $_POST['lastname'];
$phone = $_POST['phone'];
$dob = $_POST['dob'];
$password = $_POST['password'];
$confirm = $_POST['confirm'];
$role = $_POST['role'];

if ($password !== $confirm) { die("Passwords do not match!"); }

// Hash password
$hashed = password_hash($password, PASSWORD_DEFAULT);

// Insert
$sql = "INSERT INTO users (firstname, lastname, phone, dob, password, role)
        VALUES ('$firstname', '$lastname', '$phone', '$dob', '$hashed', '$role')";

if ($conn->query($sql) === TRUE) {
    echo "Signup successful! <a href='login.html'>Login here</a>";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
