<?php
session_start();
if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}
include "db.php";

$matric = $_POST['matric'];
$name = $_POST['name'];
$password = $_POST['password'];
$role = $_POST['role'];

$hashed = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO users (matric, name, password, role) 
        VALUES ('$matric', '$name', '$hashed', '$role')";

if ($mysqli->query($sql)) {
    echo "Registration successful! <br>";
    echo "<a href='login.php'>Go to Login</a>";
} else {
    echo "Error: " . $mysqli->error;
}
?>
