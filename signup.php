<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Sign Up - Siri Men's Tailor</title>

<link rel="stylesheet" href="css/style.css">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

</head>

<body>

<?php include 'menu.php'; ?>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
<div class="container">
<a class="navbar-brand fw-bold" href="index.php">
<i class="fas fa-scissors me-2 text-primary"></i> Siri Men's Tailor
</a>
</div>
</nav>

<!-- SIGNUP FORM -->
<div class="container py-5">
<div class="row justify-content-center">
<div class="col-md-6">

<div class="card shadow p-4">

<h2 class="text-center mb-3">
<i class="fas fa-user-plus"></i> Sign Up
</h2>

<p class="text-center text-muted">
Create your account at Siri Men's Tailor
</p>

<form action="userinfo.php" method="POST">

<!-- NAME -->
<div class="mb-3">
<label class="form-label">Full Name</label>
<input type="text" name="name" class="form-control" placeholder="Enter your name" required>
</div>

<!-- EMAIL -->
<div class="mb-3">
<label class="form-label">Email</label>
<input type="email" name="email" class="form-control" placeholder="Enter email" required>
</div>

<!-- PASSWORD -->
<div class="mb-3">
<label class="form-label">Password</label>
<input type="password" name="psw" class="form-control" placeholder="Enter password" required>
</div>

<!-- CONFIRM PASSWORD -->
<div class="mb-3">
<label class="form-label">Repeat Password</label>
<input type="password" name="psw-repeat" class="form-control" placeholder="Repeat password" required>
</div>

<!-- REMEMBER -->
<div class="form-check mb-3">
<input class="form-check-input" type="checkbox" checked>
<label class="form-check-label">Remember me</label>
</div>

<!-- BUTTON -->
<button type="submit" class="btn btn-success w-100">
Create Account
</button>

</form>

<p class="text-center mt-3">
Already have account?
<a href="login.php">Login</a>
</p>

</div>

</div>
</div>
</div>

<!-- FOOTER -->
<footer class="bg-dark text-white text-center p-3">
@sirimenstailor | All rights reserved
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>