<!DOCTYPE html>
<html>
<head>
<title>Fuse 5 | Stock Check Example</title>
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" />
<link rel="stylesheet" href="style.css" />
</head>
<body>
<div class="template" style="display: none;">
	<div class="container productGroup">
		<input type="text" class="linecode" placeholder="Linecode" value="" />
		<input type="text" class="product" placeholder="Product Number" value="" />
		<button class="button removeProductButton"><span>Remove</span></button>
	</div>
</div>
<div class="content">
	<div class="container panel">
		<h3>Account Info</h3>
		<hr />
		<div class="container">
			<input type="text" class="location" placeholder="Location" value="" />
			<input type="text" class="account" placeholder="Account Number" value="" />
		</div>
	</div>
    <div class="container panel">
	<h3>Products</h3>
	<hr />
	<button class="button addProductButton"><span>Add Product</span></button>
	<div class="products">
		<div class="container productGroup">
			<input type="text" class="linecode" placeholder="Linecode" value="" />
			<input type="text" class="product" placeholder="Product Number" value="" />
		</div>
	</div>
    </div>
	<div class="container panel">
		<h3>Request</h3>
		<hr />
		<button class="button submit"><span>Submit</span></button>
		<div class="container">
			<pre class="responseCode"></pre>
		</div>
	</div>
</div>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
<script src="jsonlint/jsonlint.js"></script>
<script src="jsonlint/json2.js"></script>
<script src="js/fuse5.js"></script>
<script src="js/stockcheck.js"></script>
</body>
</html>
