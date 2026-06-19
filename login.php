<?php
session_start();

/* DATABASE CONNECTION */
$conn = mysqli_connect("localhost", "root", "", "tailor_db");
if (!$conn) {
    die("Database Connection Failed");
}

/* LOGIN LOGIC */
$error = "";
if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        $_SESSION['username'] = $row['name'];
    } else {
        $error = "Wrong Email or Password";
    }
}

/* LOGOUT */
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login - Siri Men's Tailor</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>

<body>

<?php include 'menu.php'; ?>

<!-- TOP BAR -->
<nav class="navbar navbar-dark bg-dark">
    <span class="navbar-text text-white">
        <?php
        if (isset($_SESSION['username'])) {
            echo "Welcome, " . $_SESSION['username'];
        } else {
            echo "SIRI MEN'S TAILOR";
        }
        ?>
    </span>

    <?php if (isset($_SESSION['username'])) { ?>
        <a href="?logout=true" class="btn btn-danger btn-sm">Logout</a>
    <?php } ?>
</nav>

<div class="container mt-5">
<div class="row justify-content-center">
<div class="col-md-4">

<?php if (!isset($_SESSION['username'])) { ?>

<form method="post" class="border p-4 rounded">
    <h3 class="text-center mb-3">Login</h3>

    <?php if ($error) { ?>
        <p class="text-danger text-center"><?php echo $error; ?></p>
    <?php } ?>

    <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
    <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

    <button type="submit" name="login" class="btn btn-dark btn-block">Login</button>
</form>

<?php } else { ?>

<div class="alert alert-success text-center">
    You are logged in successfully!
</div>

<?php } ?>

</div>
</div>
</div>

</body>
</html>