<?php 
session_start();

if (empty($_SESSION["token"])) {
    $_SESSION["token"] = bin2hex(random_bytes(32));
  }

require_once("includes/dbConnect-local.php");


$name = trim($_POST['name'] ?? "");
$email = trim($_POST["email"] ?? "");
$username = trim($_POST["username"] ?? "");
$pwd = trim($_POST["pwd"] ?? "");
$hashedPassword = password_hash($pwd, PASSWORD_DEFAULT);
$validPwd = password_verify($pwd, $hashedPassword);
$errors = []; 

$signupSQL = "INSERT INTO users (name, email, username, password) VALUES ( :name, :email, :username, :password)";

$stmt = $pdo->prepare($signupSQL);
$stmt->execute([
    ":name" => $name,
    ":email" => $email,
    ":username" => $username,
    ":password" => $hashedPassword
]);

if($connectionSuccess){
  if (!empty($_POST["website"])) {
    die('<div class="textbox"><h3>Spam submission detected.</h3></div>');
  }

  if (isset($_POST['signupForm'])) {
    header("Location: http://localhost/WDV341/MyLibrary/login.php");
    // header("Location: http://www.austinnewland.org/wdv341/login.php");
    exit;
    }
  }
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MyLibrary | Login</title>
  <link rel="stylesheet" href="styles/stylesheet.css" type="text/css">
  <script src="scripts/script.js" defer></script>
</head>

<body>
  <div class="bg-blur"></div>
  <header>
    <div class="header-text">
      <h1>MyLibrary</h1>
    </div>
  </header>

  <div class="center-box">
    <form action="" method="POST">
          <h2>Create a MyLibrary Account</h2>

      <label for="name">Name</label>
      <input type="text" name="name" id="name" placeholder="Enter your first and last name..." required>

      <label for="email">Email Address</label>
      <input type="email" name="email" id="email" placeholder="email@example.com" required>

      <label for="username">Username</label>
      <p>Username cannot exceed 20 characters.</p>
      <input type="text" name="username" id="username" placeholder="Enter your username..." required>

      <label for="pwd">Password</label>
      <p>Password cannot exceed 12 characters.</p>
      <input type="password" name="pwd" id="pwd" placeholder="Enter your password..." required>

      <button type="submit" id="signupBtn" name="signupForm">Signup</button>

      <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
    </form>

    <hr>

    <div class="signup-box">
      <h3>Already have an account? Login here.</h3>
      <a href="login.php" id="loginRedirect">Login</a>
    </div> <!-- signup closer -->
  </div> <!-- center-box closer -->

  <footer>
    <p>© YYYY Austin Newland. All Rights Reserved.</p> <!-- use PHP to update the year -->
  </footer>
</body>

</html>