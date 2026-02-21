<?php
session_start();
include "config/db.php";

// Redirect if already logged in
if(isset($_SESSION['user_id'])){
    header("Location: admin/dashboard.php");
    exit();
}

$error = "";

// Handle login
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])){
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM users WHERE email='$email' LIMIT 1");

    if($result && $result->num_rows == 1){
        $user = $result->fetch_assoc();
        if(password_verify($password, $user['password'])){
            $_SESSION['user_id'] = $user['id'];
            header("Location: admin/dashboard.php");
            exit();
        } else {
            $error = "Invalid Email or Password";
        }
    } else {
        $error = "Invalid Email or Password";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login - Personal Blog</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5" style="max-width:400px;">
    <h2 class="mb-4 text-center">Admin Login</h2>

    <?php if($error != ""){ ?>
        <div class="alert alert-danger text-center"><?= $error ?></div>
    <?php } ?>

    <form method="POST" action="login.php">
        <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
        <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
        <button type="submit" name="login" class="btn btn-success w-100">Login</button>
    </form>
</div>

</body>
</html>