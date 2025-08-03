<?php 
session_start();
if (!isset($_SESSION['username'])) { 
 header("Location: index.html");
 exit();
} 
?> 
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Welcome</title>
  <link rel="stylesheet" href="welcome.css">
</head>
<body>
  <div class="welcome-container">
    <h1>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>! 🎉</h1>
    <p>We're so happy to have you here in our handmade jewelry world 💎✨</p>
    
    <div class="button-group">
      <a href="index.php" class="btn">Go Ahead</a>
      <a href="logout.php" class="btn logout">Logout</a>
    </div>
  </div>
</body>
</html>