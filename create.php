<?php
session_start();

if($_SESSION['role'] != 'admin')
{
    die("Access Denied");
}
include "db.php";

if(isset($_POST['submit']))
{
   $title = trim($_POST['title']);
$content = trim($_POST['content']);
if(empty($title) || empty($content))
{
    echo "<p style='color:red;'>All fields are required!</p>";
}
else
{
    $stmt = $conn->prepare("INSERT INTO posts(title, content) VALUES (?, ?)");

$stmt->bind_param("ss", $title, $content);

if($stmt->execute())
{
    echo "Post Added Successfully";
}
else
{
    echo $stmt->error;
}
}
}
?>

<h2>Add New Post</h2>

<form method="POST">

Title:
<input type="text" name="title" required>
<br><br>

Content:
<textarea name="content" required></textarea>
<br><br>

<button type="submit" name="submit">
Add Post
</button>

</form>