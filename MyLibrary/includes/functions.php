<?php 
// $username = trim($_POST["username"] ?? "");
// $pwd = $_POST["pwd"] ?? "";

// login function
function authenticate($pdo, $connectionSuccess){
  $username = trim($_POST["username"] ?? "");
  $pwd = $_POST["pwd"] ?? "";  
  $errors = [];   
  if(isset($_POST['loginForm'])){
    if (!isset($_POST["token"]) || !isset($_SESSION["token"]) || !hash_equals($_SESSION["token"], $_POST["token"])){ 
    unset($_SESSION["token"]);
      $_SESSION["token"] = bin2hex(random_bytes(32));
      // header("Location: http://localhost/WDV341/MyLibrary/login.php");
    header("Location: http://www.austinnewland.org/wdv341/MyLibrary/login.php");
      exit();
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
          $loginSQL = "SELECT id, name, username, password
                  FROM users
                  WHERE username = :username";

          $stmt = $pdo->prepare($loginSQL);
          $stmt->execute([
              ":username" => $username
          ]);
          
          $user = $stmt->fetch(PDO::FETCH_ASSOC);
                
          if($user && password_verify($pwd, $user["password"])){
            session_regenerate_id(true);
            $_SESSION["user"] = $user;
            // header("Location: http://localhost/WDV341/MyLibrary/collection.php");
            header("Location: http://www.austinnewland.org/wdv341/MyLibrary/collection.php");
            exit;
          } else {
            $errors[] = "Invalid username or password.";
          }
        } catch(PDOException $e){
          error_log($e->getMessage());
          $errors[] = "Encountered issue with database. Please try again.";
        }
      }else {
      $errors[] = "Server connection cannot be established. Please try again later.";
      }
    }
  }
  return $errors;
}

// logout function
function logout() {
$_SESSION = array();

if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

session_destroy();
// header("Location: http://localhost/WDV341/MyLibrary/login.php");
header("Location: http://www.austinnewland.org/wdv341/MyLibrary/login.php");
exit();
}
?>