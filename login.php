<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "userdb";

$conn = new mysqli($servername, $username, $password, $dbname);

$userid = $_POST['userid'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE phone='$userid'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    if (password_verify($password, $row['password'])) {
        // Store session
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['role'] = $row['role'];
        $_SESSION['firstname'] = $row['firstname'];
        $_SESSION['lastname'] = $row['lastname'];

        if($row['role'] == 'admin') {
            header("Location: admin.php");
        } else {
            header("Location: homepage.html");
        }
        exit();
    } else {
        echo "Invalid password!";
    }
} else {
    echo "No user found!";
}

$conn->close();
?>
