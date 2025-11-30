<?php
session_start();
if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

include "db.php";

// Ambil matric dari userlist.php
if (!isset($_GET['matric'])) {
    echo "Matric not found.";
    exit();
}

$matric = $_GET['matric'];
$result = $mysqli->query("SELECT * FROM users WHERE matric='$matric'");
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update User</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Update User</h2>

<form action="update_process.php" method="POST">

Matric:<br>
<input type="text" name="matric" value="<?php echo $row['matric']; ?>" readonly><br><br>

Name:<br>
<input type="text" name="name" value="<?php echo $row['name']; ?>" required><br><br>

Access Level:<br>
<input type="text" name="role" value="<?php echo $row['role']; ?>" required><br><br>

<button type="submit" name="update">Update</button>
<a href="userlist.php"><button type="button">Cancel</button></a>

</form>

</body>
</html>
