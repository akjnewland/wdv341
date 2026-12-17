<?php 
session_start();

if (empty($_SESSION["token"])) {
    $_SESSION["token"] = bin2hex(random_bytes(32));
  }

require_once("includes/dbConnect.php");
require("includes/functions.php");


$name = trim($_POST['name'] ?? "");
$email = trim($_POST["email"] ?? "");
$username = trim($_POST["username"] ?? "");
$pwd = trim($_POST["pwd"] ?? "");
$message = ""; 


if ($_SERVER["REQUEST_METHOD"] === "POST"){
  $tokenVar1 = $_POST['token'] ?? "";
  $tokenVar2 = $_SESSION['token'] ?? "";
  $tokenCheck = hash_equals($tokenVar1, $tokenVar2);
  
  if($connectionSuccess){
    if (!empty($_POST["website"])){
      // header("Location: http://localhost/WDV341/MyLibrary/login.php");
      header("Location: http://www.austinnewland.org/wdv341/MyLibrary/login.php");
      die();
    } else if (!$tokenCheck){
      // header("Location: http://localhost/WDV341/MyLibrary/signup.php");
      header("Location: http://www.austinnewland.org/wdv341/MyLibrary/signup.php");
      die();
    } else {
      try {
      // duplication validation
        $dupEmailCheck = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = :email");
        $dupUsernameCheck = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = :username");
        $dupEmailCheck->execute([":email" => $email]);
        $dupUsernameCheck->execute([":username" => $username]);
      if (strlen($username) > 20){
        $message = "Username must be 20 characters or fewer.";
      } else if ($email === ""){
        $message = "Please enter your email address.";
      } else if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $message = "Please enter a valid email address.";
      } else if($name === ""){
        $message = "Please enter your name.";
      } else if(!preg_match('/^[\p{L}\-\' ]+$/u', $name)){
        $message = "Name can only contain letters, spaces, hyphens, and apostrophes.";
      } else if($pwd === ""){
        $message = "Please enter a password.";
      } else if(strlen($pwd) < 8 || strlen($pwd) > 12){
        $message = "Password must be between 8 and 12 characters.";
      } else if($dupEmailCheck->fetchColumn() > 0){
        $message = "That email already exists.";
      } else if($dupUsernameCheck->fetchColumn() > 0 ){
        $message = "That username already exists.";
      } else {
        $hashedPassword = password_hash($pwd, PASSWORD_DEFAULT);
        $signupSQL = "INSERT INTO users (name, email, username, password) VALUES ( :name, :email, :username, :password)";

        $stmt = $pdo->prepare($signupSQL);
        $stmt->execute([
          ":name" => $name,
          ":email" => $email,
          ":username" => $username,
          ":password" => $hashedPassword
        ]);

        // header("Location: http://localhost/WDV341/MyLibrary/login.php");
          header("Location: http://www.austinnewland.org/wdv341/MyLibrary/login.php");
          exit;
          }
        } catch(Exception $e){
          error_log($e->getMessage());
           $message = "Unable to submit signup form.";
    }
  }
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
    <div class="header-contents">
      <div>
        <h1>MyLibrary</h1>
      </div>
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
      <p>Password must be between 8 and 12 characters.</p>
      <input type="password" name="pwd" id="pwd" placeholder="Enter your password..." required>

      <div style="display:none;">
        <label for="website">Website</label>
        <input type="text" id="website" name="website">
      </div>

      <div><?= htmlspecialchars($message) ?></div>
      <button type="submit" id="signupBtn" name="signupForm">Signup</button>

      <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
    </form>

    <hr>

    <div class="signup-box">
      <h3>Already have an account? Login here.</h3>
      <!-- <a href="login.php" id="loginRedirect">Login</a> -->
      <a href="http://www.austinnewland.org/wdv341/MyLibrary/login.php" id="loginRedirect">Login</a>
    </div> <!-- signup closer -->
  </div> <!-- center-box closer -->

  <footer>
    <p>© <?= date("Y") ?>Austin Newland. All Rights Reserved.</p>
  </footer>
</body>

</html>