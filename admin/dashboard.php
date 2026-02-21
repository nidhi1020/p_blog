<?php
session_start();

include __DIR__ . "/../config/db.php";
include __DIR__ . "/../includes/header.php";

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit();
}
?>

<h2 class="mb-4">Admin Dashboard</h2>

<a href="add_post.php" class="btn btn-sm mb-4"
style="background-color:#55ba11;color:white;border:1px solid white;">
<i class="fas fa-plus"></i> Add New Post
</a>

<div class="row">

<?php
$result = $conn->query("SELECT * FROM posts ORDER BY id DESC");

if($result && $result->num_rows > 0){
    while($row = $result->fetch_assoc()){
?>

<div class="col-md-6 mb-4">
<div class="card shadow-sm h-100">

<img src="../uploads/<?= htmlspecialchars($row['image']) ?>"
class="card-img-top"
style="height:200px;object-fit:cover;">

<div class="card-body d-flex flex-column">

<h5><?= htmlspecialchars($row['title']) ?></h5>

<p><?= substr(htmlspecialchars($row['content']),0,100) ?>...</p>

<div class="mt-auto d-flex justify-content-between">

<a href="edit_post.php?id=<?= $row['id'] ?>"
class="btn btn-sm"
style="background-color:#55ba11;color:white;border:1px solid white;">
Edit
</a>

<a href="delete_post.php?id=<?= $row['id'] ?>"
class="btn btn-sm btn-danger"
onclick="return confirm('Are you sure?');">
Delete
</a>

</div>

</div>
</div>
</div>

<?php
    }
}else{
    echo "<p class='text-center'>No posts found.</p>";
}
?>

</div>

<?php include __DIR__ . "/../includes/footer.php"; ?>