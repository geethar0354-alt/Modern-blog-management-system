<?php
include 'config.php';
$category = "";
$search = "";

if(isset($_GET['search'])){
    $search = $_GET['search'];
}

if(isset($_GET['category'])){
    $category = $_GET['category'];
}

$query = "SELECT * FROM blogs WHERE 1";

if($category!=""){
    $query .= " AND category_id='$category'";
}

if($search!=""){
    $query .= " AND title LIKE '%$search%'";
}
$result = mysqli_query($connection, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Modern Blog Management System</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>Modern Blog Management System</h1>
    <p>Creative | Informative | Attractive</p>
</header>

<div class="topbar">
    <a href="login.php">Admin Login</a>
</div>
<div class="search-box">

<form method="GET">

<input type="text" name="search" placeholder="Search blogs...">

<button type="submit">
Search
</button>

</form>

</div>
<div class="slider">

<img src="images/future_ai.jpg" class="slide">

<img src="images/travel.jpg" class="slide">

<img src="images/delicious_food_items.jpg" class="slide">

</div>

<div class="filter-buttons">

<a href="index.php">
<button>All</button>
</a>

<a href="index.php?category=1">
<button>AI</button>
</a>

<a href="index.php?category=2">
<button>Travel</button>
</a>

<a href="index.php?category=3">
<button>Food</button>
</a>

</div>

<div class="container">

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<div class="card">

<!-- IMAGE -->
<img src="images/<?php echo $row['image']; ?>" width="100%" height="250px">

<div class="card-content">

<h2><?php echo $row['title']; ?></h2>

<p>
<?php echo substr($row['content'],0,200); ?>...
</p>

<div class="info">
<span>Category: <?php echo $row['category_id']; ?></span>
<span>Author: <?php echo $row['author']; ?></span>
</div>
<br>

<a href="single.php?id=<?php echo $row['id']; ?>">

<button>
Read More
</button>

</a>

<br><br>

<a href="<?php echo $row['youtube_link']; ?>" target="_blank">

<button>
Watch Blog Video
<br><br>

<a href="like.php?id=<?php echo $row['id']; ?>">

<button>
♥ Like (<?php echo $row['likes']; ?>)
</button>

</a>

</a>
</button>

</a>

</div>

</div>

<?php } ?>

</div>

</body>
</html>