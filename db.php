<?php
$mysqli = new mysqli("localhost", "root", "", "Lab_5b");

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}
?>
