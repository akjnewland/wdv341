<?php 
session_start();

require_once("includes/dbConnect-local.php"); 
require("includes/functions.php");
require("classes/Book.php");

if (isset($_SESSION["user"])){
  header("Location: http://localhost/WDV341/MyLibrary/login.php");
  // header("Location: http://www.austinnewland.org/wdv341/login.php");
  exit;
}

$title = trim($_POST['bookTitle'] ?? "");
$author = trim($_POST['bookAuthor'] ?? "");
$genre = trim($_POST['bookGenre'] ?? "");
$publication_year = trim($_POST['publication_year'] ?? "");
$notes = trim($_POST['bookNotes'] ?? "");
$message = "";

$book = new Book();
$book->title = $title;
$book->author = $author;
$book->genre = $genre;
$book->publication_year = $publication_year;
$book->notes = $notes;
$book->user_id = $_SESSION['user']['id'];

if ($_SERVER["REQUEST_METHOD"] === "POST"){
  $book->addBook($pdo);
}

// same pattern for update

//pass id into deleteBook function
// $book->deleteBook(id);


?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MyLibrary Collection</title>
  <link rel="stylesheet" href="styles/collection-stylesheet.css">
  <script src="scripts/script.js" defer></script>
</head>
<body>
  <div class="bg-blur"></div>
  <header>
    <div class="header-contents">
      <div>
        <button class="bookBtns" id="addBookBtn">Add Book</button>
        <button class="bookBtns" id="removeBookBtn">Remove Book</button>
      </div>
      <div>
      <h1>MyLibrary</h1>
      </div>
      <div>
      <!-- Name of user logged in -->
      <?= htmlspecialchars($_SESSION['user']['name'] ?? "")  ?>
      <a href="includes/helpers.php" id="logoutRedirect" name="logoutBtn">Logout</a>
      </div>
    </div>
  </header>
  <main>
  <div id="collection-display"></div>

  <!-- Book Dialog Box -->
  <div class="addBookDialog">
    <form class="newBookForm" id="newBookForm" action="" method="POST">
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
        </div>
      
        <div class="saveBtnPosition">
          <span class="errs"><?php if($message !== ""){echo $message;}?></span>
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
    <p>© YYYY Austin Newland. All Rights Reserved.</p>
  </footer>
</body>
</html>