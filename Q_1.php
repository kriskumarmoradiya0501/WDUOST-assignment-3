
<?php
require_once 'db_Q_1.php';
$db = new DbStudentClass();
$msg = '';
if (isset($_POST['btnsubmit'])) {
	$name = trim($_POST['name']);
	$email = trim($_POST['email']);
	$course = trim($_POST['course']);
	if ($name && $email && $course) {
		$result = $db->insertStudent($name, $email, $course);
		if ($result === true) {
			$msg = "<span style='color:green'>Student registered successfully!</span>";
		} else {
			$msg = "<span style='color:red'>Error: $result</span>";
		}
	} else {
		$msg = "<span style='color:red'>All fields are required.</span>";
	}
}
$students = $db->getAllStudents();
?>
<html>
<head><title>Student Registration System</title></head>
<body>
<h2>Student Registration</h2>
<form method="post" action="#">
	Name: <input type="text" name="name" required><br><br>
	Email: <input type="email" name="email" required><br><br>
	Course: <input type="text" name="course" required><br><br>
	<input type="submit" name="btnsubmit" value="Register">
</form>
<?php echo $msg; ?>
<h2>Registered Students</h2>
<table border="1" cellpadding="5">
	<tr><th>ID</th><th>Name</th><th>Email</th><th>Course</th></tr>
	<?php foreach ($students as $row) { ?>
		<tr>
			<td><?php echo htmlspecialchars($row['id']); ?></td>
			<td><?php echo htmlspecialchars($row['name']); ?></td>
			<td><?php echo htmlspecialchars($row['email']); ?></td>
			<td><?php echo htmlspecialchars($row['course']); ?></td>
		</tr>
	<?php } ?>
</table>
</body>
</html>
