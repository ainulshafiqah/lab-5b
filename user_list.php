<?php
include "db.php";
session_start();
if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

$result = $mysqli->query("SELECT matric, name, role FROM users");
?>

<!DOCTYPE html>
<html>
<head>
    <title>User List</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>User List</h2>

<table border="1">
<tr>
    <th>Matric</th>
    <th>Name</th>
    <th>Level</th>
    <th>Action</th> <!-- column header untuk Update & Delete -->
</tr>

<?php
while ($row = $result->fetch_assoc()) {
    echo "<tr>
            <td>{$row['matric']}</td>
            <td>{$row['name']}</td>
            <td>{$row['role']}</td>
            <td>
                <a href='update.php?matric={$row['matric']}'>Update</a> |
                <a href='delete.php?matric={$row['matric']}'>Delete</a>
            </td>
          </tr>";
}
?>
</table>

</body>
</html>


