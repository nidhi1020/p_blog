<footer class="mt-5 text-white" style="background: linear-gradient(90deg,#59b00d,#90f93a);">

<div class="container py-4">

<div class="row align-items-center">


<div class="col-md-4 mb-3">
<h5 class="fw-bold">About Me</h5>
<p>
I am a passionate CSE student sharing my journey in web development,
coding, and travelling.
</p>
</div>

<div class="col-md-4 mb-3 ms-auto text-end">

<?php

$img_path = (strpos($_SERVER['REQUEST_URI'], 'admin') !== false)
? "../uploads/pf.jpg"
: "uploads/pf.jpg";
?>

<img src="<?php echo $img_path; ?>"
width="50"
height="50"
class="rounded-circle mb-2">

<h6 class="fw-bold">Nidhi's Blog</h6>
<p class="small">Follow me on social media</p>

<div class="fs-4">

<a href="https://facebook.com/" target="_blank" class="text-white ms-3">
<i class="fab fa-facebook"></i>
</a>

<a href="https://instagram.com/" target="_blank" class="text-white ms-3">
<i class="fab fa-instagram"></i>
</a>

<a href="https://linkedin.com/" target="_blank" class="text-white ms-3">
<i class="fab fa-linkedin"></i>
</a>

</div>

</div>

</div>

<hr class="border-light">

<div class="text-center">
<p class="mb-0">
© <?php echo date("Y"); ?> Personal Blog | All Rights Reserved
</p>
</div>

</div>

</footer>

</div>
</body>
</html>