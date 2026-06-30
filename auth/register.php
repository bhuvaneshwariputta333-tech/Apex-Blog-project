<?php
session_start();
include("../config/db.php");

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $confirmPassword = trim($_POST['confirm_password']);

    // Validation
    if (empty($username) || empty($password) || empty($confirmPassword)) {
        $message = "<div class='alert alert-danger'>All fields are required.</div>";
    }
    elseif (strlen($username) < 3) {
        $message = "<div class='alert alert-danger'>Username must be at least 3 characters.</div>";
    }
    elseif (strlen($password) < 6) {
        $message = "<div class='alert alert-danger'>Password must be at least 6 characters.</div>";
    }
    elseif ($password != $confirmPassword) {
        $message = "<div class='alert alert-danger'>Passwords do not match.</div>";
    }
    else {

        // Check if username already exists
        $check = $conn->prepare("SELECT * FROM users WHERE username = ?");
        $check->execute([$username]);

        if ($check->rowCount() > 0) {

            $message = "<div class='alert alert-warning'>Username already exists.</div>";

        } else {

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // Insert user
            $stmt = $conn->prepare("INSERT INTO users(username,password,role) VALUES(?,?,?)");

            if ($stmt->execute([$username, $hashedPassword, "editor"])) {

                $message = "<div class='alert alert-success'>
                Registration Successful! <br>
                <a href='login.php'>Click here to Login</a>
                </div>";

            } else {

                $message = "<div class='alert alert-danger'>Registration Failed.</div>";

            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>

    <title>User Registration</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-md-6">

            <div class="card shadow">

                <div class="card-header text-center bg-success text-white">

                    <h3>User Registration</h3>

                </div>

                <div class="card-body">

                    <?php echo $message; ?>

                    <form method="POST">

                        <div class="mb-3">

                            <label class="form-label">Username</label>

                            <input
                                type="text"
                                name="username"
                                class="form-control"
                                placeholder="Enter Username"
                                required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">Password</label>

                            <input
                                type="password"
                                name="password"
                                class="form-control"
                                placeholder="Enter Password"
                                required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">Confirm Password</label>

                            <input
                                type="password"
                                name="confirm_password"
                                class="form-control"
                                placeholder="Confirm Password"
                                required>

                        </div>

                        <button
                            type="submit"
                            class="btn btn-success w-100">
                            Register
                        </button>

                    </form>

                    <hr>

                    <p class="text-center">

                        Already have an account?

                        <a href="login.php">Login Here</a>

                    </p>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>