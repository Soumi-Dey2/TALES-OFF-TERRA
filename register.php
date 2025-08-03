<?php 
include "db.php";
$username = $_POST['username'];
$PASSWORD = PASSWORD_hash($_POST['PASSWORD'], PASSWORD_DEFAULT);
$sql = "INSERT INTO users (username, PASSWORD) VALUES ('$username', '$PASSWORD')";
if (mysqli_query($conn, $sql)) { 
 echo "Registration successful. <a href='index.html'>Login now</a>";
} else { 
 echo "Error: " . mysqli_error($conn);
} 
?> 