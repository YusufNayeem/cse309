<?php
// Start session
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit();
}

include 'db.php';

// Get user ID from URL
if(isset($_GET['id'])){
    $id = $_GET['id'];

    // Fetch user data
    $stmt = $conn->prepare("SELECT * FROM users WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if($result->num_rows == 1){
        $user = $result->fetch_assoc();
    } else {
        echo "User not found";
        exit();
    }
} else {
    echo "No user specified";
    exit();
}

// Handle form submission
if(isset($_POST['update'])){
    $first_name = $_POST['first_name'];
    $last_name  = $_POST['last_name'];
    $username   = $_POST['username'];
    
    if(!empty($_POST['password'])){
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET first_name=?, last_name=?, username=?, password=? WHERE id=?");
        $stmt->bind_param("ssssi", $first_name, $last_name, $username, $password, $id);
    } else {
        $stmt = $conn->prepare("UPDATE users SET first_name=?, last_name=?, username=? WHERE id=?");
        $stmt->bind_param("sssi", $first_name, $last_name, $username, $id);
    }

    if($stmt->execute()){
        header("Location: admin.php");
        exit();
    } else {
        echo "Update failed: ".$conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit User</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <div class="admin-container">
        <h2>Edit User</h2>
        <form method="POST" class="edit-form">
            <label>First Name:</label>
            <input type="text" name="first_name" value="<?php echo htmlspecialchars($user['first_name']); ?>" required>

            <label>Last Name:</label>
            <input type="text" name="last_name" value="<?php echo htmlspecialchars($user['last_name']); ?>" required>

            <label>Username:</label>
            <input type="text" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required>

            <label>Password:</label>
            <input type="password" name="password" placeholder="Enter new password to change">

            <button type="submit" name="update" class="btn btn-update">Update <span>✏️</span></button>
            <a href="admin.php" class="btn btn-cancel">Cancel</a>
        </form>
    </div>
</body>
</html>
