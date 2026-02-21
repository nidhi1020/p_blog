<?php
if(session_status() == PHP_SESSION_NONE){
    session_start();
}

if(defined('HEADER_INCLUDED')) return;
define('HEADER_INCLUDED', true);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Personal Blog</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<!-- Hosting safe CSS path -->
<link rel="stylesheet" href="css/style.css">

</head>

<body>

<nav class="container navbar navbar-dark" style="background-color:#93ec41;">
<div class="container">

<a class="navbar-brand" href="index.php">My Blog</a>

<div>

<?php if(isset($_SESSION['user_id'])){ ?>

<a href="admin/dashboard.php" class="btn btn-sm text-white"
style="background-color:#55ba11;border:1px solid white;">
Dashboard
</a>

<a href="logout.php" class="btn btn-sm text-white ms-2"
style="background-color:#55ba11;border:1px solid white;">
Logout
</a>

<?php } else { ?>

<a href="login.php" class="btn btn-sm text-white ms-2"
style="background-color:#55ba11;border:1px solid white;">
Log In
</a>

<?php } ?>

</div>
</div>
</nav>

<div class="container mt-4">