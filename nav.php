<?php
session_start();
?>
<nav>
  <ul>
    <li><a href="index.html">Home</a></li>
    <li><a href="explore.php">Explore Songs</a></li>
    <li><a href="books.php">Explore Books</a></li>
    <li><a href="upload_song.php">Upload Song</a></li>
    <li><a href="upload_book.php">Upload Book</a></li>

    <?php if(isset($_SESSION['user_id'])): ?>
        <li><a href="logout.php">Logout</a></li>
    <?php else: ?>
        <li><a href="login.php">Login</a></li>
    <?php endif; ?>
  </ul>
</nav>

<style>
  nav {
    background: #2b3640;
    padding: 15px;
  }
  nav ul {
    margin: 0;
    padding: 0;
    list-style: none;
    text-align: center;
  }
  nav ul li {
    display: inline-block;
    margin: 0 15px;
  }
  nav ul li a {
    color: white;
    text-decoration: none;
    font-weight: bold;
  }
  nav ul li a:hover {
    color: #27ae60;
  }
</style>
<?php include("navbar.php"); ?>
