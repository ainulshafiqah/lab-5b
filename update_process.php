<?php
session_start();
if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

include "db.php";

if (isset($_POST['update'])) {
    $matric = $_POST['matric'];
    $name = $_POST['name'];
    $role = $_POST['role'];

    $mysqli->query("UPDATE users SET name='$name', role='$role' WHERE matric='$matric'");

    header("Location: userlist.php");
    exit();
}
?>
