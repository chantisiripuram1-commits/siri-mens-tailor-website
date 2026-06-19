<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<nav class="navbar navbar-expand-lg"
     style="background:#ffffff;
            padding:2px 9px;
            border-bottom:1px solid #ddd;">

    <a class="navbar-brand font-weight-bold"
       href="index.php"
       style="font-size:14px; color:#000;">
        ✂ Siri Men's Tailor
    </a>

    <div class="ml-auto">
        <?php
        if(isset($_SESSION['username'])){
            echo "<span style='
                background:#e6fcf5;
                color:#000000 ;
                font-size:13px;
                padding:4px 12px;
                border-radius:20px;
                font-weight:600;
            '>
            Welcome, ".$_SESSION['username']."
            </span>";
        } else {
            echo "<a href='login.php'
                style='
                    color:#000;
                    font-size:13px;
                    background:#f1f3f5;
                    padding:4px 12px;
                    border-radius:20px;
                    text-decoration:none;
                    font-weight:600;
                '>
                Login
                </a>";
        }
        ?>
    </div>

</nav>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Siri Men's Tailor</title>

  <!-- Bootstrap CSS CDN -->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

  <!-- Your custom CSS -->
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <a class="navbar-brand" href="#">
    <img src="https://media.istockphoto.com/id/525061117/photo/sewing-accessories.jpg?s=612x612&w=0&k=20&c=U-17eWsRaHHLl-PNvwI75RvSNDmX9yggrb2RkCtDdEE=" 
         alt="logo" style="width:40px;">
    Siri Men's Tailor
  </a>

  <button class="navbar-toggler" type="button" data-toggle="collapse" 
          data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" 
          aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarSupportedContent">

    <ul class="navbar-nav ml-auto">

      <li class="nav-item active">
        <a class="nav-link" href="index.php">Home</a>
      </li>

      <li class="nav-item">
        <a class="nav-link" href="catalogue.php">Catalogue</a>
      </li>

      <li class="nav-item">
        <a class="nav-link" href="about.php">About Us</a>
      </li>

      <li class="nav-item">
        <a class="nav-link" href="contactus.php">Contact Us</a>
      </li>

      <li class="nav-item">
        <a class="nav-link" href="order.php">Order</a>
      </li>

      <li class="nav-item">
        <a class="nav-link" href="design.php">Design</a>
      </li>

      <li class="nav-item">
        <a class="nav-link" href="signup.php">Sign Up</a>
      </li>

      <li class="nav-item">
        <a class="nav-link" href="login.php">Login</a>
      </li>
    </ul>

  </div>
</nav>

<footer>
  <p class="p-2 bg-dark text-white font-weight-bold text-center my-1">
    WE DELIVER YOUR DESIGN
  </p>
</footer>

<!-- Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>