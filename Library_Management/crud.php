<?php

include 'db.php';

$action = isset($_GET['action']) ? $_GET['action'] : '';




if($action=="create")
{
    $title=$_POST['title'];
    $author=$_POST['author'];
    $isbn=$_POST['isbn'];
    $price=$_POST['price'];
    $category=$_POST['category'];
    $year=$_POST['publication_year'];

    $sql="INSERT INTO book (title,author,isbn,price,category,publication_year)
    VALUES
    ('$title','$author','$isbn','$price','$category','$year')";

    mysqli_query($conn,$sql);

    header("Location: index.php");
    exit();
}





if($action=="delete")
{
    $id=$_GET['id'];

    mysqli_query($conn,"DELETE FROM book WHERE id=$id");

    header("Location: index.php");
    exit();
}




if($action=="update")
{
    $id=$_POST['id'];
    $title=$_POST['title'];
    $author=$_POST['author'];
    $isbn=$_POST['isbn'];
    $price=$_POST['price'];
    $category=$_POST['category'];
    $year=$_POST['publication_year'];

    $sql="UPDATE book
    SET
    title='$title',
    author='$author',
    isbn='$isbn',
    price='$price',
    category='$category',
    publication_year='$year'
    WHERE id=$id";

    mysqli_query($conn,$sql);
    header("Location: index.php");
    exit();
}




if($action=="edit")
{
    $id=$_GET['id'];

    $result=mysqli_query($conn,"SELECT * FROM book WHERE id=$id");

    $row=mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Book</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<h2>Edit Book</h2>

<form id="bookForm" action="crud.php?action=update" method="POST">

<input type="hidden" name="id" value="<?php echo $row['id']; ?>">

<label>Book Title</label>
<input type="text" id="title" name="title" value="<?php echo $row['title']; ?>">
<span id="titleError" class="error"></span>


<label>Author Name</label>
<input type="text" id="author" name="author" value="<?php echo $row['author']; ?>">
<span id="authorError" class="error"></span>



<label>ISBN</label>
<input type="text" id="isbn" name="isbn" value="<?php echo $row['isbn']; ?>">
<span id="isbnError" class="error"></span>



<label>Price</label>
<input type="number" id="price" name="price" value="<?php echo $row['price']; ?>">
<span id="priceError" class="error"></span>


<label>Category</label>
<select id="category" name="category">
<option value="">Select Category</option>
<option value="Programming" <?php if($row['category']=="Programming") echo "selected"; ?>>Programming</option>
<option value="Science" <?php if($row['category']=="Science") echo "selected"; ?>>Science</option>
<option value="Business" <?php if($row['category']=="Business") echo "selected"; ?>>Business</option>
<option value="Literature" <?php if($row['category']=="Literature") echo "selected"; ?>>Literature</option>
</select>
<span id="categoryError" class="error"></span>


<label>Publication Year</label>
<input type="number" id="publication_year" name="publication_year" value="<?php echo $row['publication_year']; ?>">
<span id="yearError" class="error"></span>

<button type="submit">Update Book</button>

</form>

<a href="index.php">Back to Book List</a>

</div>

<script src="script.js"></script>

</body>
</html>

<?php
exit();
}
?>