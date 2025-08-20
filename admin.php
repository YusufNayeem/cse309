<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: login.html");
    exit();
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "userdb";
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) { die("Connection failed: ".$conn->connect_error); }

// CREATE new user
if(isset($_POST['create'])){
    $fname = $_POST['firstname'];
    $lname = $_POST['lastname'];
    $phone = $_POST['phone'];
    $dob = $_POST['dob'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    $conn->query("INSERT INTO users (firstname, lastname, phone, dob, password, role)
                  VALUES ('$fname','$lname','$phone','$dob','$pass','$role')");
}

// DELETE user
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $conn->query("DELETE FROM users WHERE id=$id");
}

// UPDATE user
if(isset($_POST['update'])){
    $id = $_POST['id'];
    $fname = $_POST['firstname'];
    $lname = $_POST['lastname'];
    $phone = $_POST['phone'];
    $dob = $_POST['dob'];
    $role = $_POST['role'];
    $pass = $_POST['password'];
    if($pass != ''){
        $pass = password_hash($pass, PASSWORD_DEFAULT);
        $conn->query("UPDATE users SET firstname='$fname', lastname='$lname', phone='$phone', dob='$dob', password='$pass', role='$role' WHERE id=$id");
    } else {
        $conn->query("UPDATE users SET firstname='$fname', lastname='$lname', phone='$phone', dob='$dob', role='$role' WHERE id=$id");
    }
}

// FETCH all users
$result = $conn->query("SELECT * FROM users");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Panel</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="admin.css">
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
</head>
<body>
<div class="admin-container">
    <h1>Welcome, <?php echo $_SESSION['firstname'].' '.$_SESSION['lastname']; ?> (Admin)</h1>

    <div class="section-divider"></div>
    <h2>Create User</h2>
    <form method="POST" autocomplete="off">
        <input type="text" name="firstname" placeholder="First Name" required>
        <input type="text" name="lastname" placeholder="Last Name" required>
        <input type="text" name="phone" placeholder="Phone" required>
        <input type="date" name="dob" required>
        <input type="password" name="password" placeholder="Password" required>
        <select name="role">
            <option value="user">User</option>
            <option value="admin">Admin</option>
            <option value="seller">Seller</option>
        </select>
        <button type="submit" name="create">
            <span class="material-icons" style="vertical-align:middle;">person_add</span> Create
        </button>
    </form>

    <div class="section-divider"></div>
    <h2>All Users</h2>
    <div class="table-responsive">
        <table>
            <thead>
            <tr>
                <th>ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Phone</th>
                <th>DOB</th>
                <th>Role</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <form method="POST" style="display:contents;">
                    <td>
                        <?php echo $row['id']; ?>
                        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                    </td>
                    <td><input type="text" name="firstname" value="<?php echo $row['firstname']; ?>" required></td>
                    <td><input type="text" name="lastname" value="<?php echo $row['lastname']; ?>" required></td>
                    <td><input type="text" name="phone" value="<?php echo $row['phone']; ?>" required></td>
                    <td><input type="date" name="dob" value="<?php echo $row['dob']; ?>" required></td>
                    <td>
                        <select name="role" required>
                            <option value="user" <?php if($row['role']=='user') echo 'selected'; ?>>User</option>
                            <option value="admin" <?php if($row['role']=='admin') echo 'selected'; ?>>Admin</option>
                            <option value="seller" <?php if($row['role']=='seller') echo 'selected'; ?>>Seller</option>
                        </select>
                    </td>
                    <td class="actions">
                        <input type="password" name="password" placeholder="New Password" style="margin-bottom:6px;">
                        <button type="submit" name="update" title="Update this user">
                            <span class="material-icons">save</span>
                        </button>
                        <a href="admin.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure?')" title="Delete this user">
                            <span class="material-icons">delete</span>
                        </a>
                    </td>
                </form>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
