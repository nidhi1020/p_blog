<?php
session_start();

include __DIR__ . "/../config/db.php";

// Protect admin page
if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit();
}

// Get post ID safely
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if($id > 0){
    $conn->query("DELETE FROM posts WHERE id=$id");
}

// Redirect back to dashboard
header("Location: dashboard.php");
exit();
?>