<?php include("navbar.php"); ?>
<?php
session_start();
include("config.php");

$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Check if email already exists
    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if($check->num_rows > 0){
        $message = "❌ Email already registered.";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $hashed_password);

        if($stmt->execute()){
            $message = "✅ Registration successful! You can now login.";
        } else {
            $message = "❌ Database error: " . $stmt->error;
        }
    }
}
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register - Voice of Zion</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f9f9f9;
      text-align: center;
      padding: 40px;
    }
    header {
      background: #2b3640;
      padding: 20px;
      color: #fff;
    }
    form {
      background: #fff;
      padding: 25px;
      border-radius: 10px;
      width: 350px;
      margin: auto;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    input {
      margin: 10px 0;
      padding: 10px;
      width: 90%;
      border: 1px solid #ccc;
      border-radius: 5px;
    }
    input[type="submit"] {
      background: #3498db;
      color: white;
      border: none;
      font-weight: bold;
      cursor: pointer;
    }
    input[type="submit"]:hover {
      background: #2980b9;
    }
    .msg {
      margin-top: 15px;
      font-weight: bold;
      color: green;
    }
    .error {
      color: red;
    }
    .link {
      margin-top: 15px;
      display: block;
    }
  </style>
</head>
<body>

<header>
  <h1>📝 Register</h1>
</header>

<form method="post">
  <input type="text" name="name" placeholder="Full Name" required><br>
  <input type="email" name="email" placeholder="Email Address" required><br>
  <input type="password" name="password" placeholder="Password" required><br>
  <input type="submit" value="Register">
</form>

<?php if($message): ?>
  <p class="msg"><?php echo $message; ?></p>
<?php endif; ?>

<a class="link" href="login.php">Already have an account? Login here</a>

</body>
</html>
