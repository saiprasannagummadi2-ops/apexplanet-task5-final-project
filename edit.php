<?php
session_start();

if($_SESSION['role'] != 'admin')
{
    die("Access Denied");
}
include "db.php";

$id = $_GET['id'];

$result = $conn->query("SELECT * FROM posts WHERE id=$id");
$row = $result->fetch_assoc();

if(isset($_POST['update']))
{
    $title = $_POST['title'];
    $content = $_POST['content'];

    $conn->query("UPDATE posts SET title='$title', content='$content' WHERE id=$id");

    echo "Post Updated Successfully";
}
?>

<h2>Edit Post</h2>

<form method="POST">

Title:
<input type="text" name="title" value="<?php echo $row['title']; ?>">
<br><br>

Content:
<textarea name="content"><?php echo $row['content']; ?></textarea>
<br><br>

<button type="submit" name="update">Update</button>

</form>