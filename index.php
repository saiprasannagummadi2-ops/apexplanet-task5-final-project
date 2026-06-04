
<!DOCTYPE html>
<html>
<head>
    <title>Blog System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
	<div style="background:#007bff;padding:15px;color:white;">
    <h2>Blog Management System</h2>
</div>

<div class="container">
	<?php
include "db.php";

if(isset($_GET['search']) && $_GET['search'] != "")
{
    $search = $_GET['search'];

    $result = $conn->query("
    SELECT * FROM posts
    WHERE title LIKE '%$search%'
    OR content LIKE '%$search%'
");
}
else
{
    $limit = 2;

$page = isset($_GET['page']) ? $_GET['page'] : 1;

$start = ($page - 1) * $limit;

$result = $conn->query(
    "SELECT * FROM posts LIMIT $start, $limit"
);
}
?>

<h2>All Posts</h2>
<a href="create.php">
    <button>Add New Post</button>
</a>

<br><br>
<form method="GET">
    <input type="text" name="search" placeholder="Search posts">
    <button type="submit">Search</button>
</form>

<br>
<?php
while($row = $result->fetch_assoc())
{
	echo "<div class='post'>";
    echo "<h3>".$row['title']."</h3>";
    echo "<p>".$row['content']."</p>";
	echo "<a href='edit.php?id=".$row['id']."'>Edit</a>";
	echo " | <a href='delete.php?id=".$row['id']."'>Delete</a>";
    echo "</div>";
}
?>
<?php

$total_result = $conn->query("SELECT COUNT(*) as total FROM posts");
$total_row = $total_result->fetch_assoc();

$total_pages = ceil($total_row['total'] / $limit);

echo "<br>";

for($i = 1; $i <= $total_pages; $i++)
{
    echo "<a href='index.php?page=$i'>$i</a> ";
}

?>
</div>

</body>
</html>