<?php
session_start();

if(!isset($_SESSION['admin'])){
header("location:login.php");
}

include 'config.php';

$query="SELECT * FROM blogs";
$result=mysqli_query($connection,$query);
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<header>
<h1>Admin Dashboard</h1>
</header>

<div class="topbar">
<a href="logout.php">Logout</a>
</div>

<div class="table-container">

<table>

<tr>
<th>ID</th>
<th>Title</th>
<th>Author</th>
<th>Category</th>
<th>Featured</th>
<th>Date</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['title']; ?></td>
<td><?php echo $row['author']; ?></td>
<td><?php echo $row['category_id']; ?></td>
<td><?php echo $row['is_featured']; ?></td>
<td><?php echo $row['created_at']; ?></td>
</tr>

<?php } ?>

</table>

</div>

</body>
</html>
