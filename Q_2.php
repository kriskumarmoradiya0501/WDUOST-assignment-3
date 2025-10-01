
<?php
require_once 'db_Q_2.php';
$db = new DbEmployeeClass();
$msg = '';
if (isset($_POST['btninsert'])) {
	$name = trim($_POST['name']);
	$email = trim($_POST['email']);
	$designation = trim($_POST['designation']);
	if ($name && $email && $designation) {
		$result = $db->insertEmployee($name, $email, $designation);
		if ($result === true) {
			$msg = "<span style='color:green'>Employee inserted successfully!</span>";
		} else {
			$msg = "<span style='color:red'>Error: $result</span>";
		}
	} else {
		$msg = "<span style='color:red'>All fields are required for insert.</span>";
	}
}
if (isset($_POST['btnupdate'])) {
	$id = trim($_POST['id']);
	$name = trim($_POST['name']);
	$designation = trim($_POST['designation']);
	if ($id && $name && $designation) {
		$result = $db->updateEmployee($id, $name, $designation);
		if ($result === true) {
			$msg = "<span style='color:green'>Employee updated successfully!</span>";
		} else {
			$msg = "<span style='color:red'>Error: $result</span>";
		}
	} else {
		$msg = "<span style='color:red'>All fields are required for update.</span>";
	}
}
$employees = $db->getAllEmployees();
?>
<html>
<head><title>Employee Record System</title></head>
<body>
<h2>Insert New Employee</h2>
<form method="post" action="#">
	Name: <input type="text" name="name" required><br><br>
	Email: <input type="email" name="email" required><br><br>
	Designation: <input type="text" name="designation" required><br><br>
	<input type="submit" name="btninsert" value="Insert">
</form>
<h2>Update Employee Details</h2>
<form method="post" action="#">
	ID: <input type="number" name="id" required><br><br>
	Name: <input type="text" name="name" required><br><br>
	Designation: <input type="text" name="designation" required><br><br>
	<input type="submit" name="btnupdate" value="Update">
</form>
<?php echo $msg; ?>
<h2>All Employees</h2>
<table border="1" cellpadding="5">
	<tr><th>ID</th><th>Name</th><th>Email</th><th>Designation</th></tr>
	<?php foreach ($employees as $row) { ?>
		<tr>
			<td><?php echo htmlspecialchars($row['id']); ?></td>
			<td><?php echo htmlspecialchars($row['name']); ?></td>
			<td><?php echo htmlspecialchars($row['email']); ?></td>
			<td><?php echo htmlspecialchars($row['designation']); ?></td>
		</tr>
	<?php } ?>
</table>
</body>
</html>
