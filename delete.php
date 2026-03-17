<?php
include 'dbcon.php';

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM students WHERE id=$id");

header("Location:read.php");
?>