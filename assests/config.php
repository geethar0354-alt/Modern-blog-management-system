<?php

$connection = mysqli_connect(
    "localhost",
    "root",
    "",
    "blog_management"
);

if(!$connection){
    die("Connection Failed");
}

?>