<?php
session_start();
if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}
include "db.php";

$matric = $_GET['matric'];

$sql = "DELETE FROM users WHERE matric='$matric'";
$mysqli->query($sql);

header("Location: user_list.php");
?>
