<?php 
$username = trim($_POST["username"] ?? "");
$pwd = trim($_POST["pwd"] ?? "");
$errors = []; 


function authenticate(){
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
}
?>