
<?php
require_once 'db_Q_4.php';
$db = new DbCourseClass();
$msg = '';
$course = null;
if (isset($_POST['btninsert'])) {
	$course_name = trim($_POST['course_name']);
	$instructor = trim($_POST['instructor']);
	$duration = trim($_POST['duration']);
	if ($course_name && $instructor && $duration) {
		$result = $db->insertCourse($course_name, $instructor, $duration);
		if ($result === true) {
			$msg = "<span style='color:green'>Course inserted successfully!</span>";
		} else {
			$msg = "<span style='color:red'>Error: $result</span>";
		}
	} else {
		$msg = "<span style='color:red'>All fields are required for insert.</span>";
	}
}
if (isset($_POST['btnsearch'])) {
	$search_id = trim($_POST['search_id']);
	if ($search_id) {
		$course = $db->getCourseById($search_id);
		if (!$course) {
			$msg = "<span style='color:red'>Course not found.</span>";
		}
	}
}
if (isset($_POST['btnupdate'])) {
	$id = trim($_POST['id']);
	$course_name = trim($_POST['course_name']);
	$instructor = trim($_POST['instructor']);
	$duration = trim($_POST['duration']);
	if ($id && $course_name && $instructor && $duration) {
		$result = $db->updateCourse($id, $course_name, $instructor, $duration);
		if ($result === true) {
			$msg = "<span style='color:green'>Course updated successfully!</span>";
		} else {
			$msg = "<span style='color:red'>Error: $result</span>";
		}
	} else {
		$msg = "<span style='color:red'>All fields are required for update.</span>";
	}
}
$courses = $db->getAllCourses();
?>
<html>
<head><title>Course Management System</title></head>
<body>
<h2>Insert New Course</h2>
<form method="post" action="#">
	Course Name: <input type="text" name="course_name" required><br><br>
	Instructor: <input type="text" name="instructor" required><br><br>
	Duration: <input type="text" name="duration" required><br><br>
	<input type="submit" name="btninsert" value="Insert">
</form>
<h2>Search Course by ID</h2>
<form method="post" action="#">
	ID: <input type="number" name="search_id" value="<?php if(isset($_POST['search_id'])) echo htmlspecialchars($_POST['search_id']); ?>" required>
	<input type="submit" name="btnsearch" value="Search">
</form>
<?php echo $msg; ?>
<h2>Update Course Details</h2>
<form method="post" action="#">
	ID: <input type="number" name="id" value="<?php echo $course ? htmlspecialchars($course['id']) : ''; ?>" readonly required><br><br>
	Course Name: <input type="text" name="course_name" value="<?php echo $course ? htmlspecialchars($course['course_name']) : ''; ?>" required><br><br>
	Instructor: <input type="text" name="instructor" value="<?php echo $course ? htmlspecialchars($course['instructor']) : ''; ?>" required><br><br>
	Duration: <input type="text" name="duration" value="<?php echo $course ? htmlspecialchars($course['duration']) : ''; ?>" required><br><br>
	<input type="submit" name="btnupdate" value="Update">
</form>
<h2>All Courses</h2>
<table border="1" cellpadding="5">
	<tr><th>ID</th><th>Course Name</th><th>Instructor</th><th>Duration</th></tr>
	<?php foreach ($courses as $row) { ?>
		<tr>
			<td><?php echo htmlspecialchars($row['id']); ?></td>
			<td><?php echo htmlspecialchars($row['course_name']); ?></td>
			<td><?php echo htmlspecialchars($row['instructor']); ?></td>
			<td><?php echo htmlspecialchars($row['duration']); ?></td>
		</tr>
	<?php } ?>
</table>
</body>
</html>
