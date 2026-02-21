<?php
// Show errors (remove this after site works)
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . "/config/db.php";
require_once __DIR__ . "/includes/header.php";

if (!isset($conn)) {
    die("Database connection not found.");
}
?>


<div class="text-center mb-5">
    <img src="uploads/pf.jpg" width="120" height="120" class="rounded-circle mb-3">

    <h2 style="color: #3b5a1e;">Welcome to My Personal Blog</h2>
    <p style="color: #5aa832;">
        Sharing my adventures in travelling ✈️, exploring new places 🌍, 
        discovering cultures 🏞️, and combining it with my passion for <strong>coding 💻</strong> 
        and learning new technologies 🌐.
    </p>
</div>

<h3>Latest Posts</h3>

<?php
$sql = "SELECT * FROM posts ORDER BY id DESC";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
?>

    <div class="card mb-4 shadow">
        <div class="row g-0">
            <div class="col-md-4">
                <img src="uploads/<?php echo htmlspecialchars($row['image']); ?>" 
                     class="img-fluid rounded-start" 
                     style="height:250px; object-fit:cover;">
            </div>
            <div class="col-md-8">
                <div class="card-body">
                    <h5><?php echo htmlspecialchars($row['title']); ?></h5>
                    <p><?php echo substr(htmlspecialchars($row['content']), 0, 150); ?>...</p>
                    <a href="post.php?id=<?php echo $row['id']; ?>" 
                       class="btn btn-primary btn-sm"
                       style="background-color:#59b00d; border:1px solid white;">
                       Read More
                    </a>
                </div>
            </div>
        </div>
    </div>

<?php
    }
} else {
    echo "<p>No posts found.</p>";
}
?>

<?php require_once __DIR__ . "/includes/footer.php"; ?>