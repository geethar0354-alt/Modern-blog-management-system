<?php

include 'config.php';

$id = $_GET['id'];

$query = "UPDATE blogs SET likes = likes + 1 WHERE id='$id'";

mysqli_query($connection,$query);

header("Location: /modern_blog_management_system/index.php");
exit();

?>