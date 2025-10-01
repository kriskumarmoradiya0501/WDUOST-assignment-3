
<?php
require_once 'db_Q_3.php';
$db = new DbLibraryClass();
$msg = '';
if (isset($_POST['btninsert'])) {
	$title = trim($_POST['title']);
	$author = trim($_POST['author']);
	$isbn = trim($_POST['isbn']);
	if ($title && $author && $isbn) {
		$result = $db->insertBook($title, $author, $isbn);
		if ($result === true) {
			$msg = "<span style='color:green'>Book inserted successfully!</span>";
		} else {
			$msg = "<span style='color:red'>Error: $result</span>";
		}
	} else {
		$msg = "<span style='color:red'>All fields are required for insert.</span>";
	}
}
if (isset($_POST['btndelete'])) {
	$id = trim($_POST['id']);
	if ($id) {
		$result = $db->deleteBook($id);
		if ($result === true) {
			$msg = "<span style='color:green'>Book deleted successfully!</span>";
		} else {
			$msg = "<span style='color:red'>Error: $result</span>";
		}
	} else {
		$msg = "<span style='color:red'>ID is required.</span>";
	}
}
$books = $db->getAllBooks();
?>
<html>
<head><title>Library Management System</title></head>
<body>
<h2>Insert New Book</h2>
<form method="post" action="#">
	Title: <input type="text" name="title" required><br><br>
	Author: <input type="text" name="author" required><br><br>
	ISBN: <input type="text" name="isbn" required><br><br>
	<input type="submit" name="btninsert" value="Insert">
</form>
<h2>Delete Book by ID</h2>
<form method="post" action="#">
	ID: <input type="number" name="id" required><br><br>
	<input type="submit" name="btndelete" value="Delete">
</form>
<?php echo $msg; ?>
<h2>All Books</h2>
<table border="1" cellpadding="5">
	<tr><th>ID</th><th>Title</th><th>Author</th><th>ISBN</th></tr>
	<?php foreach ($books as $row) { ?>
		<tr>
			<td><?php echo htmlspecialchars($row['id']); ?></td>
			<td><?php echo htmlspecialchars($row['title']); ?></td>
			<td><?php echo htmlspecialchars($row['author']); ?></td>
			<td><?php echo htmlspecialchars($row['isbn']); ?></td>
		</tr>
	<?php } ?>
</table>
</body>
</html>
