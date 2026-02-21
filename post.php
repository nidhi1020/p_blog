<?php 
include __DIR__ . "/config/db.php"; 
include __DIR__ . "/includes/header.php"; 

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$sql = "SELECT * FROM posts WHERE id=$id";
$result = $conn->query($sql);

$row = $result ? $result->fetch_assoc() : null;

if (!$row) {
    echo "<div class='container'><h3>Post not found!</h3></div>";
    include __DIR__ . "/includes/footer.php";
    exit();
}
?>

<div class="container mb-5">

<h2><?= htmlspecialchars($row['title']) ?></h2>

<img src="uploads/<?= htmlspecialchars($row['image']) ?>" 
     class="img-fluid mb-3" 
     style="max-height:400px; object-fit:cover;">

<p><?= nl2br(htmlspecialchars($row['content'])) ?></p>

</div>

<?php include __DIR__ . "/includes/footer.php"; ?>