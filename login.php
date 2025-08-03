<?php 
session_start();
include "db.php";
$username = $_POST['username'];
$PASSWORD = $_POST['PASSWORD'];
$sql = "SELECT * FROM users WHERE username='$username'";
$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) === 1) { 
 $row = mysqli_fetch_assoc($result);
 if (password_verify($PASSWORD, $row['PASSWORD'])) { 
 $_SESSION['username'] = $username;
 header("Location: welcome.php");
 } else { 
 echo "Incorrect PASSWORD. <a href='index.html'>Try again</a>";
 } 
} else { 
 echo "User not found. <a href='index.html'>Try again</a>";
} 
?> 