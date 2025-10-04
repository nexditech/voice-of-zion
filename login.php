<?php include("navbar.php"); ?>
<?php
session_start();
include("config.php");

$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT id, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if($stmt->num_rows > 0){
        $stmt->bind_result($id, $hashed_password);
        $stmt->fetch();

        if(password_verify($password, $hashed_password)){
            $_SESSION['user_id'] = $id;
            $_SESSION['email'] = $email;
            header("Location: index.html"); // redirect to homepage after login
            exit();
        } else {
            $message = "❌ Invalid password.";
        }
    } else {
        $message = "❌ No account found with that email.";
    }
}
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login - Voice of Zion</title>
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
      background: #27ae60;
      color: white;
      border: none;
      font-weight: bold;
      cursor: pointer;
    }
    input[type="submit"]:hover {
      background: #1e8449;
    }
    .msg {
      margin-top: 15px;
      font-weight: bold;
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
  <h1>🔑 Login</h1>
</header>

<form method="post">
  <input type="email" name="email" placeholder="Enter your email" required><br>
  <input type="password" name="password" placeholder="Enter your password" required><br>
  <input type="submit" value="Login">
</form>

<?php if($message): ?>
  <p class="msg"><?php echo $message; ?></p>
<?php endif; ?>

<a class="link" href="register.php">Don’t have an account? Register here</a>

</body>
</html>
