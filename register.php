<!DOCTYPE html>
<html>
<body>

<h2>Registration Form</h2>

<form action="register_process.php" method="post">

Matric:<br>
<input type="text" name="matric" required><br><br>

Name:<br>
<input type="text" name="name" required><br><br>

Password:<br>
<input type="password" name="password" required><br><br>

Role:<br>
<select name="role">
    <option value="">-- select --</option>
    <option value="student">student</option>
    <option value="lecturer">lecturer</option>
</select><br><br>

<button type="submit">Submit</button>

</form>

</body>
</html>
