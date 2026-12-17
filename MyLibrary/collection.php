<?php 
session_start();

require_once("includes/dbConnect.php"); 
require("includes/functions.php");
require("classes/Book.php");

if (!isset($_SESSION["user"])){
  // header("Location: http://localhost/WDV341/MyLibrary/login.php");
  header("Location: http://www.austinnewland.org/wdv341/MyLibrary/login.php");
  exit;
}

$message = $_SESSION['flash'] ?? "";
unset($_SESSION['flash']); 

$title = trim($_POST['bookTitle'] ?? "");
$author = trim($_POST['bookAuthor'] ?? "");
$genre = trim($_POST['bookGenre'] ?? "");
$publication_year = trim($_POST['publication_year'] ?? "");
$notes = trim($_POST['bookNotes'] ?? "");


$book = new Book();
$book->title = $title;
$book->author = $author;
$book->genre = $genre;
$book->publication_year = $publication_year;
$book->notes = $notes;
$book->user_id = $_SESSION['user']['id'];

if ($_SERVER["REQUEST_METHOD"] === "POST"){
$formAction = $_POST['formAction'] ?? "";
$bookId = filter_var($_POST['bookId'] ?? "", FILTER_VALIDATE_INT);
$result = "Invalid request.";

switch($formAction){
  case "add":
    $result = $book->addBook($pdo);
    break;
  case "update":
    if ($bookId === false || $bookId < 1){
      $result = "Invalid request.";
      break;
    }
      $book->id = $bookId;
      $result = $book->updateBook($pdo);
      break;
  case "delete":
    if ($bookId === false || $bookId < 1){
      $result = "Invalid request.";
      break;
    }
      $book->id = $bookId;
      $result = $book->deleteBook($pdo);
      break;
    default:
      $result = "Invalid request.";
  }
  
  if($result !== ""){
    $_SESSION['flash']= $result;  
  }

  // header("Location: collection.php");
  header("Location: http://www.austinnewland.org/wdv341/MyLibrary/collection.php");
    exit();
}

$rows = $book->retrieveBooks($pdo, $book->user_id);

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MyLibrary Collection</title>
  <link rel="stylesheet" href="styles/collection-stylesheet.css">
  <script>
    const booksArray = <?= json_encode($rows, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
  </script>
  <script src="scripts/script.js" defer></script>
</head>
<body>
  <div class="bg-blur"></div>
  <header>
    <div class="header-contents">
      <div>
        <button class="bookBtns" id="addBookBtn">Add Book</button>
      </div>
      <div>
      <h1>MyLibrary</h1>
      </div>
      <div>
      <!-- Name of user logged in -->
      <?= htmlspecialchars($_SESSION['user']['username'] ?? "")  ?>
      <a href="includes/helpers.php" id="logoutRedirect" name="logoutBtn">Logout</a>
      <!-- <a href="http://www.austinnewland.org/wdv341/includes/helpers.php" id="logoutRedirect" name="logoutBtn">Logout</a> -->
      </div>
    </div>
    <?php 
    if($message !== "") {
      echo '<div id="errs-note"><span id="topErrs">' . htmlspecialchars($message) . '</span></div>';
    }
    ?>
  </header>
  <main>
  <div id="collection-display">
    <div class="bookends" id="bookend-l"><img src="styles/images/statue.png" alt="statue man"></div>
    <?php 
    if (empty ($rows)){
      for ($i = 0; $i <5; $i++){
        echo '<div class="emptySpines"></div>';
      }
    } else {
      foreach($rows as $row){
        echo '<div class="titledSpines" data-id="' . htmlspecialchars($row['id'] ?? '') .'" >
        '. htmlspecialchars($row['title']) . '</div>';
      }
    }
    
    ?>
    <div class="bookends" id="bookend-r"><img src="styles/images/classical.png" alt="maybe the mona lisa"></div>
    <div id="shelf"></div>
  </div>

  <!-- Book Dialog Box -->
  <div class="bookDialog">
    <form class="bookForm" id="bookForm" action="" method="POST">
      <div class="leftVLine"></div>
      <div class="leftVLine2"></div>
      <div class="leftVLine3"></div>
      <div class="leftPage">
        <label for="bookTitle">Title</label>
        <input type="text" name="bookTitle" id="bookTitle" required>

        <label for="bookAuthor">Author</label>
        <input type="text" name="bookAuthor" id="bookAuthor">

        <label for="bookGenre">Genre</label>
        <input type="text" name="bookGenre" id="bookGenre">

        <label for="publication_year">Publication Year</label>
        <input type="number" name="publication_year" id="publication_year" min="1000" max="<?=date('Y')?>" step="1">
      </div>

      <div class="vLine"></div>

      <div class="rightPage">
        <div>
          <label for="bookNotes">Notes</label>
          <textarea name="bookNotes" id="bookNotes" rows="16"></textarea>
          <input type="hidden" name="bookId" id="bookId">
          <input type="hidden" name="formAction" id="formAction" value="add">
        </div>
      
        <div class="saveBtnPosition">
          <span id="insideErrs"><?php if($message !== ""){echo htmlspecialchars($message);}?></span>
          <button type="button" id="deleteBookBtn">Delete Book</button>
          <button type="button" id="editBookBtn">Edit</button>
          <button type="submit" id="saveNewBookBtn">Save</button>
        </div>
        <button type="button" id="closeDialogBtn">X</button>
      </div>
      <div class="rightVLine"></div>
      <div class="rightVLine2"></div>
      <div class="rightVLine3"></div>
    </form>
  </div>

  </main>
  <footer>
    <p>© <?= date("Y") ?> Austin Newland. All Rights Reserved.</p>
  </footer>
</body>
</html>