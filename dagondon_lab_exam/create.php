<!DOCTYPE html>
<html>
<head>
<title>Create Student Record</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<h2>Create Student Record</h2>

<form method="POST" action="process.php">

<label>ID Number</label>
<input type="text" name="id" required>

<label>Name</label>
<input type="text" name="name" required>

<label>Email</label>
<input type="email" name="email" required>

<label>Course</label>
<input type="text" name="course" required>

<br><br>

<button type="submit">Add Student</button>
<a href="index.php"><button type="button">Cancel</button></a>

</form>

</body>
</html>