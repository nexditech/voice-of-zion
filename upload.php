<?php include("navbar.php"); ?>
<?php
session_start();
include("config.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$message = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $author = $_POST['author'];
    $fileTypeInput = $_POST['file_type'];

    $uploadDir = "uploads/";
    $fileName = time() . "_" . basename($_FILES["file"]["name"]);
    $targetFile = $uploadDir . $fileName;

    $allowedTypes = [
        'song' => 'audio/mpeg',
        'book' => 'application/pdf'
    ];

    $uploadedMime = $_FILES["file"]["type"];

    if(($fileTypeInput == 'song' && $uploadedMime == $allowedTypes['song']) ||
       ($fileTypeInput == 'book' && $uploadedMime == $allowedTypes['book'])) {

        if(move_uploaded_file($_FILES["file"]["tmp_name"], $targetFile)) {
            $stmt = $conn->prepare("INSERT INTO uploads (user_id, title, author, file_path, file_type) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("issss", $_SESSION['user_id'], $title, $author, $targetFile, $fileTypeInput);
            if($stmt->execute()){
                $message = "✅ Upload successful!";
            } else {
                $message = "❌ Database error: " . $stmt->error;
            }
        } else {
            $message = "❌ Error moving file.";
        }
    } else {
        $message = "❌ Invalid file type.";
    }
}
?>

<!doctype html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Upload - Voice of Zion</title>
</head>
<body>
<h1>📤 Upload</h1>
<form method="post" enctype="multipart/form-data">
  <input type="text" name="title" placeholder="Title" required><br><br>
  <input type="text" name="author" placeholder="Artist/Author" required><br><br>
  <select name="file_type" required>
    <option value="song">Song (MP3)</option>
    <option value="book">Book (PDF)</option>
  </select><br><br>
  <input type="file" name="file" required><br><br>
  <input type="submit" value="Upload">
</form>
<p><?php echo $message; ?></p>
</body>
</html>
