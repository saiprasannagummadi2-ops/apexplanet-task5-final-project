<?php
include "db.php";

$id = $_GET['id'];

$conn->query("DELETE FROM posts WHERE id=$id");

echo "Post Deleted Successfully";
?>