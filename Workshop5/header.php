<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>DevTrack Academy</title>
  <link rel="stylesheet" type="text/css" href="styles.css">
</head>
<body>

  <header class="site-header">
    <img id="logo" src="images/logo.png" alt="DevTrack Academy logo">
    <nav>
      <ul id="nav-list">
        <li><a href="index.php#home">Home</a></li>
        <li><a href="index.php#courses">Courses</a></li>
        <li><a href="index.php#resources">Resources</a></li>
        <li><a href="index.php#media">Media</a></li>
        <li><a href="index.php#contact">Contact</a></li>
        <li><a href="add.php">Add course</a></li>
        <?php if (isset($_SESSION['user_id'])): ?>
        <li class="nav-hello">Hello, <?= htmlspecialchars($_SESSION['username']) ?></li>
        <li><a href="logout.php">Logout</a></li>
        <?php else: ?>
        <li><a href="login.php">Login</a></li>
        <li><a href="register.php">Register</a></li>
        <?php endif; ?>
      </ul>
    </nav>
  </header>
