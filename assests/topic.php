<?php

include 'config.php';

$id = $_GET['id'];

$query = "SELECT * FROM topics WHERE id=$id";

$result = mysqli_query($connection,$query);

$topic = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>

<html>

<head>

<title><?php echo $topic['topic_name']; ?></title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

<div class="card">

<img src="images/<?php echo $topic['topic_image']; ?>" class="topic-image">

<div class="card-content">

<h1>

<?php echo $topic['topic_name']; ?>

</h1>

<p>

<?php echo $topic['topic_description']; ?>

</p>

<br>

<?php

$link = $topic['video_link'];

$link = str_replace("watch?v=","embed/",$link);

$link = str_replace("youtu.be/","youtube.com/embed/",$link);

?>

<iframe width="100%" height="400"

src="<?php echo $link; ?>"

frameborder="0"

allowfullscreen>

</iframe>

</div>

</div>

</div>

</body>

</html>