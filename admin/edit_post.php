<?php
session_start();

include __DIR__ . "/../config/db.php";
include __DIR__ . "/../includes/header.php";

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit();
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$result = $conn->query("SELECT * FROM posts WHERE id=$id");
$post = $result ? $result->fetch_assoc() : null;

if(!$post){
    echo "<p class='text-danger'>Post not found!</p>";
    include __DIR__ . "/../includes/footer.php";
    exit();
}

if(isset($_POST['update'])){

    $title = $conn->real_escape_string($_POST['title']);
    $content = $conn->real_escape_string($_POST['content']);

    $image_name = $post['image'];

    // Image upload
    if(isset($_FILES['image']) && $_FILES['image']['name']!=""){

        $allowed = ['jpg','jpeg','png','webp'];

        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));

        if(in_array($ext,$allowed)){

            $image_name = time().".".$ext;

            move_uploaded_file(
                $_FILES['image']['tmp_name'],
                __DIR__."/../uploads/".$image_name
            );
        }
    }

    $conn->query("UPDATE posts
        SET title='$title',
            content='$content',
            image='$image_name'
        WHERE id=$id");

    echo "<p class='text-success'>Post updated successfully!</p>";

    $post['title'] = $title;
    $post['content'] = $content;
    $post['image'] = $image_name;
}
?>

<div class="container mb-5">

<h2>Edit Post</h2>

<form method="POST" enctype="multipart/form-data">

<input type="text"
name="title"
class="form-control mb-2"
value="<?= htmlspecialchars($post['title']) ?>"
required>

<textarea name="content"
class="form-control mb-2"
rows="5"
required><?= htmlspecialchars($post['content']) ?></textarea>

<p>Current Image:</p>

<img src="../uploads/<?= htmlspecialchars($post['image']) ?>"
width="200"
class="mb-2">

<input type="file" name="image" class="form-control mb-2">

<button type="submit" name="update"
class="btn btn-sm"
style="background-color:#55ba11;color:white;border:1px solid white;">
Update Post
</button>

</form>

</div>

<?php include __DIR__ . "/../includes/footer.php"; ?>