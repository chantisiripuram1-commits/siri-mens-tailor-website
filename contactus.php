<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Contact Us - Siri Men's Tailor</title>
<link rel="stylesheet" type="text/css" href="css/style.css">
<link rel="stylesheet" 
href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body>
<?php include 'menu.php'; ?>
<div class="short-banner text-center" style="background-color: #e0e0dbff; color:black; 
padding:30px 0;">
<h1 class="h1-responsive font-weight-bold my-1">SIRI MEN'S TAILOR</h1>
<p class="h5 font-weight-bold my-1">WE DELIVER YOUR DESIGN</p>
</div>
<section class="my-1">
<div class="py-1">
<h2 class="h1-responsive font-weight-bold text-center my-4">Contact Us</h2>
</div>
<div class="w-50 m-auto">
<form action="userinfo.php" style="border:1px solid #ccc; padding:20px; border-radius:8px;" method="post">
<div class="form-group">
<label>Your Name</label>
<input type="text" name="user" class="form-control" required>
</div>
<div class="form-group">
<label>Email Id</label>
<input type="email" name="email" class="form-control" required>
</div>
<div class="form-group">
<label>Mobile</label>
<input type="text" name="mobile" class="form-control" required>
</div>
<div class="form-group">
<label>Comment</label>
<textarea class="form-control" name="comment" rows="4"></textarea>
</div>
<button type="submit" class="btn btn-success">Submit</button>
</form></div></section>
<footer>
<p class="p-3 bg-dark font-weight-bold text-light text-center my-4">@sirimenstailor | All 
rights reserved</p>
</footer>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.slim.min.js"></script>
<script 
src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"> 53
</script>
</body>
</html>