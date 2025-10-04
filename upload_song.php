v<?php include("navbar.php"); ?>
<?php
session_start();
include("config.php");

// Redirect if not logged in
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$message = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title  = $_POST['title'];
    $author = $_POST['author'];

    $uploadDir = "uploads/songs/";
    if(!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $fileName   = time() . "_" . basename($_FILES["file"]["name"]);
    $targetFile = $uploadDir . $fileName;
    $fileType   = $_FILES["file"]["type"];

    // Allow only MP3 and WAV
    $allowedTypes = ["audio/mpeg", "audio/wav"];
    if(in_array($fileType, $allowedTypes)) {
        if(move_uploaded_file($_FILES["file"]["tmp_name"], $targetFile)) {
            // Save to DB
            $stmt = $conn->prepare("INSERT INTO uploads (user_id, title, author, file_path, file_type) VALUES (?, ?, ?, ?, 'song')");
            $stmt->bind_param("isss", $_SESSION['user_id'], $title, $author, $targetFile);
            if($stmt->execute()){
                $message = "✅ Song uploaded successfully!";
            } else {
                $message = "❌ Database error: " . $stmt->error;
            }
        } else {
            $message = "❌ Error moving uploaded file.";
        }
    } else {
        $message = "❌ Only MP3 and WAV audio files are allowed.";
    }
}
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Upload Song - Voice of Zion</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f9f9f9;
      text-align: center;
      padding: 20px;
    }
    header {
      background: #2b3640;
      padding: 20px;
      color: #fff;
    }
    form {
      background: #fff;
      padding: 20px;
      border-radius: 10px;
      width: 400px;
      margin: auto;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    input {
      margin: 10px 0;
      padding: 10px;
      width: 95%;
    }
    input[type="submit"] {
      background: #3498db;
      color: #fff;
      border: none;
      cursor: pointer;
      font-weight: bold;
    }
    input[type="submit"]:hover {
      background: #2980b9;
    }
    .msg { margin-top: 15px; font-weight: bold; }
  </style>
</head>
<body>

<header>
  <h1>🎵 Upload a Song</h1>
</header>

<form method="post" enctype="multipart/form-data">
  <input type="text" name="title" placeholder="Song Title" required><br>
  <input type="text" name="author" placeholder="Artist Name" required><br>
  <input type="file" name="file" accept=".mp3,.wav" required><br>
  <input type="submit" value="Upload Song">
</form>

<?php if($message): ?>
  <p class="msg"><?php echo $message; ?></p>
<?php endif; ?>

</body>
</html>
