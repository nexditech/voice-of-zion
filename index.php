<?php 
include("navbar.php"); 
include("config.php");
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Voice of Zion - Home</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: #f4f4f4;
      color: #333;
    }
    .hero {
      background: url('images/hero-bg.jpg') no-repeat center center/cover;
      height: 400px;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-direction: column;
      color: white;
      text-align: center;
    }
    .hero img {
      max-width: 120px;
      margin-bottom: 15px;
    }
    .hero h1 {
      font-size: 2.5rem;
      margin: 10px 0;
    }
    .hero p {
      font-size: 1.2rem;
    }
    .section {
      padding: 50px 20px;
      max-width: 1000px;
      margin: auto;
      text-align: center;
    }
    .section h2 {
      margin-bottom: 20px;
      color: #2b3640;
    }
    .cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
    }
    .card {
      background: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      text-align: center;
    }
    .card h3 {
      margin: 10px 0;
      color: #27ae60;
    }
    .btn {
      display: inline-block;
      margin-top: 10px;
      padding: 10px 15px;
      background: #27ae60;
      color: white;
      text-decoration: none;
      border-radius: 5px;
    }
    .btn:hover {
      background: #1e8449;
    }
  </style>
</head>
<body>

<div class="hero">
  <img src="images/logo.png" alt="Voice of Zion Logo">
  <h1>Voice of Zion</h1>
  <p>True Worshipers Sharing the Gospel Through Music & Books</p>
</div>

<!-- Featured Songs -->
<div class="section">
  <h2>🎵 Latest Songs</h2>
  <div class="cards">
    <?php
    $songQuery = $conn->query("SELECT title, author, file_path FROM uploads WHERE file_type='song' ORDER BY id DESC LIMIT 2");
    if($songQuery->num_rows > 0){
      while($row = $songQuery->fetch_assoc()){
        echo "<div class='card'>
                <h3>".htmlspecialchars($row['title'])."</h3>
                <p>".htmlspecialchars($row['author'])."</p>
                <audio controls style='width:100%; margin-top:10px;'>
                  <source src='".$row['file_path']."' type='audio/mpeg'>
                  Your browser does not support the audio element.
                </audio>
              </div>";
      }
    } else {
      echo "<p>No songs uploaded yet.</p>";
    }
    ?>
  </div>
</div>

<!-- Featured Books -->
<div class="section">
  <h2>📚 Latest Books</h2>
  <div class="cards">
    <?php
    $bookQuery = $conn->query("SELECT title, author, file_path FROM uploads WHERE file_type='book' ORDER BY id DESC LIMIT 2");
    if($bookQuery->num_rows > 0){
      while($row = $bookQuery->fetch_assoc()){
        echo "<div class='card'>
                <h3>".htmlspecialchars($row['title'])."</h3>
                <p>".htmlspecialchars($row['author'])."</p>
                <a href='".$row['file_path']."' class='btn' download>Download</a>
              </div>";
      }
    } else {
      echo "<p>No books uploaded yet.</p>";
    }
    ?>
  </div>
</div>

<?php include("footer.php"); ?>
</body>
</html>
