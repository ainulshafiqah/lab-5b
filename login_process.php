<?php
session_start();
if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}
include "db.php";
session_start();

$matric = $_POST['matric'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE matric='$matric'";
$result = $mysqli->query($sql);

if ($result->num_rows == 1) {
    $user = $result->fetch_assoc();

    if (password_verify($password, $user['password'])) {

        $_SESSION['matric'] = $user['matric'];

        header("Location: user_list.php");
        exit();

    } else {
        echo "Invalid username or password, try login again.";
    }
} else {
    echo "Invalid username or password, try login again.";
}
?>
