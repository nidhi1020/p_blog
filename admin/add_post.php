<?php
session_start();

include __DIR__ . "/../config/db.php";
include __DIR__ . "/../includes/header.php";

// Protect admin page
if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit();
}

// Handle form submission
if(isset($_POST['submit'])){

    $title = $conn->real_escape_string($_POST['title']);
    $content = $conn->real_escape_string($_POST['content']);

    // Default image
    $image_name = "default.jpg";

    // Image upload
    if(isset($_FILES['image']) && $_FILES['image']['name'] != ""){

        $allowed = ['jpg','jpeg','png','webp'];

        $file_ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));

        if(in_array($file_ext,$allowed)){

            $image_name = time().".".$file_ext;

            move_uploaded_file(
                $_FILES['image']['tmp_name'],
                __DIR__."/../uploads/".$image_name
            );
        }
    }

    // Insert database
    $conn->query("INSERT INTO posts (title, content, image)
                  VALUES ('$title','$content','$image_name')");

    echo "<p class='text-success mt-3'>Post added successfully!</p>";
}
?>

<div class="container mb-5">
<h2 class="mb-4">Add New Post</h2>

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">
<label class="form-label fw-bold">Post Title</label>
<input type="text" name="title" class="form-control" required>
</div>

<div class="mb-3">
<label class="form-label fw-bold">Post Content</label>
<textarea name="content" class="form-control" rows="8" required></textarea>
</div>

<div class="mb-3">
<label class="form-label fw-bold">Featured Image</label>
<input type="file" name="image" class="form-control">
<small class="text-muted">Optional image (jpg/png/webp)</small>
</div>

<button type="submit" name="submit" class="btn btn-success">
Add Post
</button>

</form>
</div>

<?php include __DIR__ . "/../includes/footer.php"; ?>