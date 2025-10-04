<?php 
include("navbar.php"); 
include("config.php");
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Explore Songs - Voice of Zion</title>
  <style>
    body { font-family: Arial, sans-serif; background: #f4f4f4; margin:0; }
    .section { padding: 50px 20px; max-width: 1000px; margin: auto; }
    .section h2 { text-align: center; color: #2b3640; margin-bottom: 20px; }
    .search-box { text-align: center; margin-bottom: 20px; }
    input[type=text] {
      padding: 10px; width: 60%; border: 1px solid #ccc; border-radius: 5px;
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
    .card h3 { color: #27ae60; }
    audio { width: 100%; margin-top: 10px; }
  </style>
</head>
<body>

<div class="section">
  <h2>🎵 Explore Songs</h2>

  <div class="search-box">
    <form method="get">
      <input type="text" name="q" placeholder="Search by title or artist..." value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>">
      <input type="submit" value="Search">
    </form>
  </div>

  <div class="cards">
    <?php
    $q = isset($_GET['q']) ? "%".$_GET['q']."%" : "%%";
    $stmt = $conn->prepare("SELECT title, author, file_path FROM uploads WHERE file_type='song' AND (title LIKE ? OR author LIKE ?) ORDER BY id DESC");
    $stmt->bind_param("ss", $q, $q);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){
      while($row = $result->fetch_assoc()){
        echo "<div class='card'>
                <h3>".htmlspecialchars($row['title'])."</h3>
                <p>".htmlspecialchars($row['author'])."</p>
                <audio controls>
                  <source src='".$row['file_path']."' type='audio/mpeg'>
                  Your browser does not support the audio element.
                </audio>
              </div>";
      }
