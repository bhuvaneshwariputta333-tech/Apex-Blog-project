<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

include("../config/db.php");

if (!isset($_GET['id'])) {
    header("Location: view.php");
    exit();
}

$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM posts WHERE id=?");
$stmt->execute([$id]);
$post = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$post) {
    die("Post not found.");
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    if (empty($title) || empty($content)) {

        $message = "<div class='alert alert-danger'>All fields are required.</div>";

    } elseif (strlen($title) < 3) {

        $message = "<div class='alert alert-danger'>Title must be at least 3 characters.</div>";

    } elseif (strlen($content) < 10) {

        $message = "<div class='alert alert-danger'>Content must be at least 10 characters.</div>";

    } else {

        $update = $conn->prepare("UPDATE posts SET title=?, content=? WHERE id=?");

        if ($update->execute([$title, $content, $id])) {

            header("Location: view.php");
            exit();

        } else {

            $message = "<div class='alert alert-danger'>Update Failed.</div>";

        }
    }
}
?>

<!DOCTYPE html>
<html>

<head>

<title>Edit Post</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-8">

<div class="card shadow">

<div class="card-header bg-warning">

<h3>Edit Post</h3>

</div>

<div class="card-body">

<?php echo $message; ?>

<form method="POST">

<div class="mb-3">

<label>Title</label>

<input
type="text"
name="title"
class="form-control"
value="<?php echo htmlspecialchars($post['title']); ?>"
required>

</div>

<div class="mb-3">

<label>Content</label>

<textarea
name="content"
rows="6"
class="form-control"
required><?php echo htmlspecialchars($post['content']); ?></textarea>

</div>

<button class="btn btn-primary">

Update Post

</button>

<a href="view.php" class="btn btn-secondary">

Cancel

</a>

</form>

</div>

</div>

</div>

</div>

</div>

</body>

</html>