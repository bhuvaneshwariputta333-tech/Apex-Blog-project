<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

include("../config/db.php");

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    // Validation
    if (empty($title) || empty($content)) {

        $message = "<div class='alert alert-danger'>All fields are required.</div>";

    } elseif (strlen($title) < 3) {

        $message = "<div class='alert alert-danger'>Title must be at least 3 characters.</div>";

    } elseif (strlen($content) < 10) {

        $message = "<div class='alert alert-danger'>Content must be at least 10 characters.</div>";

    } else {

        // Insert post
        $stmt = $conn->prepare("INSERT INTO posts(title, content) VALUES(?, ?)");

        if ($stmt->execute([$title, $content])) {

            $message = "<div class='alert alert-success'>
                            Post created successfully!
                        </div>";

        } else {

            $message = "<div class='alert alert-danger'>
                            Failed to create post.
                        </div>";

        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>

    <title>Create Post</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-md-8">

            <div class="card shadow">

                <div class="card-header bg-success text-white">

                    <h3>Create New Post</h3>

                </div>

                <div class="card-body">

                    <?php echo $message; ?>

                    <form method="POST">

                        <div class="mb-3">

                            <label class="form-label">Post Title</label>

                            <input
                                type="text"
                                name="title"
                                class="form-control"
                                placeholder="Enter post title"
                                required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">Post Content</label>

                            <textarea
                                name="content"
                                class="form-control"
                                rows="6"
                                placeholder="Write your post here..."
                                required></textarea>

                        </div>

                        <button
                            type="submit"
                            class="btn btn-success">
                            Create Post
                        </button>

                        <a href="view.php" class="btn btn-primary">
                            View Posts
                        </a>

                        <a href="../index.php" class="btn btn-secondary">
                            Home
                        </a>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>