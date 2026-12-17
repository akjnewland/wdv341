<?php 
session_start();

if (empty($_SESSION["token"])) {
  $_SESSION["token"] = bin2hex(random_bytes(32));
}

require_once("./includes/dbConnect.php"); 
require("./includes/functions.php");
$errors = authenticate($pdo, $connectionSuccess);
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
    <div>
      <a href="http://www.austinnewland.org/wdv341/MyLibrary/contact.php" id="contactRedirect" name="contactBtn">Contact Us</a>
    </div>
    </div>
  </header>

  <main>
    <div class="center-box">
      <form action="" method="POST"> <!-- self-posting -->
        <h2>Login to your MyLibrary Account to see your Collection</h2>
        <label for="username">Username</label>
        <input type="text" name="username" id="username" placeholder="Enter your username..." required>

        <label for="pwd">Password</label>
        <input type="password" name="pwd" id="pwd" placeholder="Enter your password..." required>

        <button type="submit" id="loginBtn" name="loginForm">Login</button>

        <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
      </form>

      <hr>

      <div class="signup-box">
        <h3>Don't have an account yet? Sign up here.</h3>
        <!-- <a href="signup.php" id="signupRedirect">Sign Up</a> -->
        <a href="http://www.austinnewland.org/wdv341/MyLibrary/signup.php" id="signupRedirect">Sign Up</a>
      </div> <!-- signup closer -->

      <?php 
        if (!empty($errors)){
          echo '<div class="errors-box">';
          foreach($errors as $error){
          echo '<p>' . htmlspecialchars($error) . '</p>';
        }
        echo '</div>';
        }
      ?>
    </div> <!-- center-box closer -->
  </main>

  <footer>
    <p>© <?= date("Y") ?> Austin Newland. All Rights Reserved.</p>
  </footer>
</body>

</html>