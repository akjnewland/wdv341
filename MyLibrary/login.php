<?php 
session_start();

if (empty($_SESSION["token"])) {
    $_SESSION["token"] = bin2hex(random_bytes(32));
  }

require_once("includes/dbConnect-local.php"); 

$username = trim($_POST["username"] ?? "");
$pwd = trim($_POST["pwd"] ?? "");
$errors = []; 

$loginSQL = "SELECT id, username, password
        FROM users
        WHERE username = :username";

$stmt = $pdo->prepare($loginSQL);
$stmt->execute([
    ":username" => $username
]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if(isset($_POST['loginForm'])){
  if (!isset($_POST["token"]) || !isset($_SESSION["token"]) || !hash_equals($_SESSION["token"], $_POST["token"])){
    unset($_SESSION["token"]);
    $_SESSION["token"] = bin2hex(random_bytes(32));
    die("Error occurred.");
  }

  if($username === ""){
    $errors[] = "Please enter your username.";
  } elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $username)){
    $errors[] = "Username can only contain letters, numbers, and underscores.";
  }

  if($pwd === ""){
    $errors[] = "Please enter a password.";  
  }

  $errorsCount = count($errors);
  if($errorsCount === 0){
    if($connectionSuccess){
      try {
        if($user && password_verify($password, $user["password"])){
          header("Location: http://localhost/WDV341/MyLibrary/collection.php");
          // header("Location: http://www.austinnewland.org/wdv341/collection.php");
          exit;
        } else {
          $errors[] = "Invalid username or password.";
        }
      } catch(PDOException $e){
        error_log($e->getMessage());
        $errors[] = "Encountered issue with database. Please try again.";
      }
    } else {
      $errors[] = "Server connection cannot be established. Please try again later.";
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
    <div class="header-text">
      <h1>MyLibrary</h1>
    </div>
  </header>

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
      <a href="signup.php" id="signupRedirect">Sign Up</a>
    </div> <!-- signup closer -->

    <div class="errors-box"></div>
  </div> <!-- center-box closer -->

  <footer>
    <p>© YYYY Austin Newland. All Rights Reserved.</p> <!-- use PHP to update the year -->
  </footer>
</body>

</html>


    <!-- Your web application must contain a header and a footer.
        The header can contain “WDV Final Project” or a more fun name based on your content. Whatever you’d like.
        The footer should contain © 2021
            Please make the year dynamic by getting the current year using PHP
    Dynamic content page(s)
        One or more pages of your website should pull product/event/content information from your database.
        The content should be formatted by PHP according to your site presentation and displayed on the page.
    Contact Page
        Must have a simple contact form that accepts name and email. Also include a “Message” field that is an HTML textbox
        When submitted, this form will send an email to you with the user’s information. Please also send a copy of this email to the person that submitted it (that way I can get a copy and make sure your form is functioning).
        When the email is submitted and the page reloads, the form should be gone and the user should see a personalized Thank You message letting them know their form was submitted successfully
        Form needs to be protected using the Honeypot method.
        5 points extra credit: Make all fields required
        10 points extra credit: If the honeypot is invalid, display an Access Denied message rather than a success message with a button that reloads the contact page of your web app.
    A link to sign in to the application to access the Administration functions
        This could be on your navigation bar.
        Or look to website applications that you sign into for layouts and placement ideas.
        This will link to a log-in page that requires username and password.

Administration Side of your application. Only available to those with administrative rights to change website content

    Login Page
        Should be styled similar to your application but with enough differences that you are in a separate part of the website.
        Accepts username and password.
        Validates against your database.
    A landing page/Admin System page.
        Display options to Add records to the database or View all records (described below)
        Establish and use session variables to protect your pages from unauthorized access.
    The following pages/functionality will be provided for the logged in administrator of the website application. 
        Add Page
            This page will contain a simple form with all of the fields required to add a new record to your database
            Your PHP will use the INSERT command to insert the new record into your database
            The form will be protected using the Honeypot method
                If the honeypot fails, simply reload the page and don't process the form. It'll be as if nothing happened
            When an item is inserted, the page will refresh and show a success or error message
            This form must use the self-posting method
        View All Page
            This page will use the SELECT command to get all records from your DB (database) and display them on the page. (you don’t need to use <table> tags if you don’t want to. You can use any HTML/CSS that you’d like as long as it’s nicely formatted on the page and easy to read)
            Each item will have a delete button that will use the DELETE command to remove the item from the database
            Upon deletion, the page will refresh and show a success or error message
            20 points extra credit: Give each record an update button that uses the UPDATE command to update the record
        Update Page (If doing extra credit)
            This page will show a pre-populated form with the values from the database for the current record
            Use the SELECT command to select only the record that is being updated
            I will leave it up to you to figure out how to pre-populate the fields in the form, but am available to guide you in the right direction if needed.
            Upon update
            If an Error occurred, reload the page and display the error
            If successful, take the user back to the View All page with a success message that the specific record was successfully updated
    Technical requirements
        All view pages must be responsive.  You are welcome to use any combination of responsive design frameworks or layouts such as Flexbox, CSS Grid, Bootstrap, Foundation, etc.
        Insert, Delete and Update forms must use the self posting process.
        Your PHP must implement OOP.
        For example, if your web application displays video game data you could have a class called Video_Game. And then use that class to CRUD (Create, Read, Update and Delete) 
        Standard PHP functions don't need to be put into classes and can be used as is.
        All SQL queries must use PDO and prepared statements.
        It is expected that your site reflect production quality.  Presentation of the site, including the admin area will affect your project grade.
        User Interface and User Interactions are important. Consider this when working with format, layout and messages. 
        Your project must include error handling using PHP log - error_log() -->