<?php
session_start();
include "db.php";

$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['psw'];

$query = "INSERT INTO users(name,email,password)
          VALUES('$name','$email','$password')";

if(mysqli_query($conn,$query)){
    $_SESSION['username'] = $name;   // SAVE NAME
    header("Location: index.php");   // GO TO HOME
    exit();
} else {
    echo "Signup Failed!";
}
?>