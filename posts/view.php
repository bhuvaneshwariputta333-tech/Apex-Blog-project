<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

include("../config/db.php");

// Pagination
$limit = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) {
    $page = 1;
}
$offset = ($page - 1) * $limit;

// Search
$search = "";

if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
}

if ($search != "") {

    $count = $conn->prepare("SELECT COUNT(*) FROM posts WHERE title LIKE ? OR content LIKE ?");
    $count->execute(["%$search%", "%$search%"]);
    $totalPosts = $count->fetchColumn();

    $stmt = $conn->prepare("SELECT * FROM posts
                            WHERE title LIKE ? OR content LIKE ?
                            ORDER BY id DESC
                            LIMIT $offset,$limit");

    $stmt->execute(["%$search%", "%$search%"]);

} else {

    $totalPosts = $conn->query("SELECT COUNT(*) FROM posts")->fetchColumn();

    $stmt = $conn->prepare("SELECT * FROM posts
                            ORDER BY id DESC
                            LIMIT $offset,$limit");

    $stmt->execute();
}

$totalPages = ceil($totalPosts / $limit);

?>

<!DOCTYPE html>
<html>

<head>

<title>All Posts</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="d-flex justify-content-between align-items-center mb-4">

<h2>All Blog Posts</h2>

<div>

<a href="create.php" class="btn btn-success">
Create Post
</a>

<a href="../index.php" class="btn btn-secondary">
Home
</a>

</div>

</div>

<form method="GET" class="mb-4">

<div class="input-group">

<input
type="text"
name="search"
class="form-control"
placeholder="Search by title or content..."
value="<?php echo htmlspecialchars($search); ?>">

<button class="btn btn-primary">
Search
</button>

</div>

</form>

<table class="table table-bordered table-hover bg-white">

<thead class="table-dark">

<tr>

<th>ID</th>
<th>Title</th>
<th>Content</th>
<th>Action</th>

</tr>

</thead>

<tbody>

<?php

if($stmt->rowCount()>0)
{

while($row=$stmt->fetch(PDO::FETCH_ASSOC))
{

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo htmlspecialchars($row['title']); ?></td>

<td><?php echo htmlspecialchars($row['content']); ?></td>

<td>

<a href="edit.php?id=<?php echo $row['id']; ?>"
class="btn btn-warning btn-sm">
Edit
</a>

<?php
if($_SESSION['role']=="admin")
{
?>

<a
href="delete.php?id=<?php echo $row['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Are you sure you want to delete this post?')">
Delete
</a>

<?php
}
?>

</td>

</tr>

<?php

}

}
else
{

?>

<tr>

<td colspan="4" class="text-center">

No Posts Found

</td>

</tr>

<?php

}

?>

</tbody>

</table>

<nav>

<ul class="pagination justify-content-center">

<?php

for($i=1;$i<=$totalPages;$i++)
{

?>

<li class="page-item <?php if($page==$i) echo 'active'; ?>">

<a
class="page-link"
href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>">

<?php echo $i; ?>

</a>

</li>

<?php

}

?>

</ul>

</nav>

</div>

</body>

</html>