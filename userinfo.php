<?php
session_start();
include "db.php";   // database connection file

$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['psw'];

$query = "INSERT INTO users(name,email,password)
          VALUES('$name','$email','$password')";

if(mysqli_query($conn,$query)){
    
    // STORE NAME IN SESSION
    $_SESSION['username'] = $name;

    // REDIRECT TO HOME
    header("Location: index.php");
    exit();
}
else{
    echo "Signup Failed!";
}
?>