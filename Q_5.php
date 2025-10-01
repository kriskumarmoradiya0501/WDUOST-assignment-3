
<?php
require_once 'db_Q_5.php';
$db = new DbProductClass();
$msg = '';
if (isset($_POST['btninsert'])) {
	$product_name = trim($_POST['product_name']);
	$price = trim($_POST['price']);
	$quantity = trim($_POST['quantity']);
	$category = trim($_POST['category']);
	if ($product_name && $price && $quantity && $category) {
		$result = $db->insertProduct($product_name, $price, $quantity, $category);
		if ($result === true) {
			$msg = "<span style='color:green'>Product inserted successfully!</span>";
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
		$result = $db->deleteProduct($id);
		if ($result === true) {
			$msg = "<span style='color:green'>Product deleted successfully!</span>";
		} else {
			$msg = "<span style='color:red'>Error: $result</span>";
		}
	} else {
		$msg = "<span style='color:red'>ID is required for delete.</span>";
	}
}
$products = $db->getAllProducts();
?>
<html>
<head><title>Product Inventory Management System</title></head>
<body>
<h2>Insert New Product</h2>
<form method="post" action="#">
	Product Name: <input type="text" name="product_name" required><br><br>
	Price: <input type="number" step="0.01" name="price" required><br><br>
	Quantity: <input type="number" name="quantity" required><br><br>
	Category: <input type="text" name="category" required><br><br>
	<input type="submit" name="btninsert" value="Insert">
</form>
<h2>Delete Product by ID</h2>
<form method="post" action="#">
	ID: <input type="number" name="id" required><br><br>
	<input type="submit" name="btndelete" value="Delete">
</form>
<?php echo $msg; ?>
<h2>All Products</h2>
<table border="1" cellpadding="5">
	<tr><th>ID</th><th>Product Name</th><th>Price</th><th>Quantity</th><th>Category</th></tr>
	<?php foreach ($products as $row) { ?>
		<tr>
			<td><?php echo htmlspecialchars($row['id']); ?></td>
			<td><?php echo htmlspecialchars($row['product_name']); ?></td>
			<td><?php echo htmlspecialchars($row['price']); ?></td>
			<td><?php echo htmlspecialchars($row['quantity']); ?></td>
			<td><?php echo htmlspecialchars($row['category']); ?></td>
		</tr>
	<?php } ?>
</table>
</body>
</html>
