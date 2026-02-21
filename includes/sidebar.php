<div class="col-md-4">

<div class="sidebar-box">
<h4>Categories</h4>
<ul>

<?php
$cat = $conn->query("SELECT * FROM categories");

if($cat){
    while($row = $cat->fetch_assoc()){
?>
<li><?php echo htmlspecialchars($row['name']); ?></li>
<?php
    }
}
?>

</ul>
</div>

<div class="sidebar-box">
<h4>Latest Articles</h4>

<?php
$latest = $conn->query("SELECT * FROM posts ORDER BY id DESC LIMIT 4");

if($latest){
    while($l = $latest->fetch_assoc()){
?>

<div class="latest mb-2">
<img src="../uploads/<?php echo htmlspecialchars($l['image']); ?>" 
     width="60" height="60" style="object-fit:cover;">
<h6><?php echo htmlspecialchars($l['title']); ?></h6>
</div>

<?php
    }
}
?>

</div>

</div>