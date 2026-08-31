<?php
include 'config.php';

$id = $_GET['id'];

$query = "SELECT * FROM blogs WHERE id=$id";

$result = mysqli_query($connection,$query);

$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>

<head>

<title>
<?php echo $row['title']; ?>
</title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<header>

<h1>
<?php echo $row['title']; ?>
</h1>

<p>
Detailed Blog Information
</p>

</header>

<div class="container">

<div class="card" style="width:80%;margin:auto;">

<img src="images/<?php echo $row['image']; ?>" class="single-image">

<div class="card-content">

<h2>
<?php echo $row['title']; ?>
</h2>

<p>
<?php echo $row['content']; ?>
<hr>

<h2>Topics Included</h2>

<?php

$topic_query = "SELECT * FROM topics WHERE blog_id=".$row['id'];

$topic_result = mysqli_query($connection,$topic_query);

while($topic=mysqli_fetch_assoc($topic_result)){

?>

<div class="card">

<img src="images/<?php echo $topic['topic_image']; ?>" class="topic-image">

<div class="card-content">

<h3><?php echo $topic['topic_name']; ?></h3>

<p>

<?php echo substr($topic['topic_description'],0,120); ?>...

</p>

<a href="topic.php?id=<?php echo $topic['id']; ?>">

<button>
Open Topic
</button>

</a>

</div>

</div>

<br>

<?php } ?>
</p>

<br>

<div class="info">

<span>
Author:
<?php echo $row['author']; ?>
</span>

<span>
Category:
<?php echo $row['category_id']; ?>
</span>

</div>

<br>

<a href="<?php echo $row['youtube_link']; ?>" target="_blank">

<button>
Watch Full Video
</button>

</a>
<br><br>

<h3>More Related Videos</h3>

<?php

$video_query = "SELECT * FROM videos WHERE blog_id=".$row['id'];

$video_result = mysqli_query($connection,$video_query);

while($video=mysqli_fetch_assoc($video_result)){

?>

<a href="<?php echo $video['video_link']; ?>" target="_blank">

<button>

<?php echo $video['video_title']; ?>

</button>

</a>

<br><br>

<?php } ?>

</div>

</div>

</div>

</body>
</html>