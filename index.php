<?php
session_start();
?>

<!DOCTYPE html>
<html>

<head>

<title>Blog Management System</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="text-center">

<h1>Blog Management System</h1>

<hr>

<?php

if(isset($_SESSION['username']))
{

?>

<h3>Welcome,
<?php echo $_SESSION['username']; ?>
</h3>

<p>

Role:
<strong>

<?php echo ucfirst($_SESSION['role']); ?>

</strong>

</p>

<a href="posts/create.php" class="btn btn-success">

Create Post

</a>

<a href="posts/view.php" class="btn btn-primary">

View Posts

</a>

<a href="auth/logout.php" class="btn btn-danger">

Logout

</a>

<?php

}
else
{

?>

<a href="auth/login.php" class="btn btn-primary">

Login

</a>

<a href="auth/register.php" class="btn btn-success">

Register

</a>

<?php

}

?>

</div>

</div>

</body>

</html>