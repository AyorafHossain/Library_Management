<?php
include 'db.php';
?>

<!DOCTYPE html>
<html>
<head>
<title>Book Management</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<h2>Book Registration Form</h2>

<form id="bookForm" action="crud.php?action=create" method="POST">

<label>Book Title</label>
<input type="text" id="title" name="title">
<span id="titleError" class="error"></span>


<label>Author Name</label>
<input type="text" id="author" name="author">
<span id="authorError" class="error"></span>



<label>ISBN</label>
<input type="text" id="isbn" name="isbn">
<span id="isbnError" class="error"></span>



<label>Price</label>
<input type="number" id="price" name="price">
<span id="priceError" class="error"></span>



<label>Category</label>
<select id="category" name="category">
<option value="">Select Category</option>
<option>Programming</option>
<option>Science</option>
<option>Business</option>
<option>Literature</option>
</select>
<span id="categoryError" class="error"></span>



<label>Publication Year</label>
<input type="number" id="publication_year" name="publication_year">
<span id="yearError" class="error"></span>



<button type="submit">Register Book</button>

</form>

<br><br>

<h2>Book List</h2>

<table>

<tr>
<th>ID</th>
<th>Title</th>
<th>Author</th>
<th>ISBN</th>
<th>Price</th>
<th>Category</th>
<th>Publication Year</th>
<th>Action</th>
</tr>

<?php

$result=mysqli_query($conn,"SELECT * FROM book");

while($row=mysqli_fetch_assoc($result))
{
?>

<tr>

<td><?php echo $row['id']; ?></td>
<td><?php echo $row['title']; ?></td>
<td><?php echo $row['author']; ?></td>
<td><?php echo $row['isbn']; ?></td>
<td><?php echo $row['price']; ?></td>
<td><?php echo $row['category']; ?></td>
<td><?php echo $row['publication_year']; ?></td>

<td>
<a href="crud.php?action=edit&id=<?php echo $row['id']; ?>">Edit</a>
|
<a href="crud.php?action=delete&id=<?php echo $row['id']; ?>">Delete</a>
</td>

</tr>

<?php
}
?>

</table>

</div>

<script src="script.js"></script>

</body>
</html>