<?php 
class Book {
  public $user_id;
  public $title;
  public $author;
  public $genre;
  public $publication_year;
  public $notes;
  public $id;

function addBook(PDO $db) {
  $message = "";
  
  if($this->title === ""){
    return "Please enter a title.";
  } else {
    try {
      $sql = "INSERT INTO collections (
      user_id,
      title, 
      author, 
      genre, 
      publication_year, 
      notes, 
      date_inserted, 
      date_updated
      ) 
      VALUES (
      :user_id,
      :title,
      :author,
      :genre,
      :publication_year,
      :notes,
      NOW(),
      NOW()
      )";

      if($this->publication_year === ""){
        $this->publication_year = NULL;
      }

      $stmt = $db->prepare($sql);
      $user = $_SESSION['user'];
      $stmt->bindParam(":user_id", $user['id']);
      $stmt->bindParam(":title", $this->title);
      $stmt->bindParam(":author", $this->author);
      $stmt->bindParam(":genre", $this->genre);
      $stmt->bindParam(":publication_year", $this->publication_year);
      $stmt->bindParam(":notes", $this->notes);
      $stmt->execute();

      return "";
      } catch (Exception $e){
        error_log($e->getMessage());
        return "Book could not be added.";
      }
    }
  }

  function updateBook(PDO $db) {
  $message = "";
  
  if($this->title === ""){
    return "Please enter a title.";
  } else {
    try {
      $sql = "UPDATE collections 
      SET
      title = :title, 
      author = :author, 
      genre = :genre, 
      publication_year = :publication_year, 
      notes = :notes,
      date_updated = NOW()
      WHERE user_id = :user_id AND id = :id";

      if($this->publication_year === ""){
        $this->publication_year = NULL;
      }

      $stmt = $db->prepare($sql);
      $stmt->bindParam(":user_id", $this->user_id);
      $stmt->bindParam(":id", $this->id);
      $stmt->bindParam(":title", $this->title);
      $stmt->bindParam(":author", $this->author);
      $stmt->bindParam(":genre", $this->genre);
      $stmt->bindParam(":publication_year", $this->publication_year);
      $stmt->bindParam(":notes", $this->notes);
      $stmt->execute();

      if($stmt->rowCount() === 0){
        return "No books found.";
      }

      return "";
      } catch (Exception $e){
        error_log($e->getMessage());
        return "Book could not be updated.";
      }
    }
  }

  function deleteBook(PDO $db){
  $message = "";
  
  try {
    $sql = "DELETE FROM collections
    WHERE user_id = :user_id AND id = :id";

    $stmt = $db->prepare($sql);
    $stmt->bindParam(":user_id", $this->user_id);
    $stmt->bindParam(":id", $this->id);
    $stmt->execute();

    if($stmt->rowCount() === 0){
      return "No books found.";
    }

    return "";
    } catch (Exception $e){
      error_log($e->getMessage());
      return "Book could not be deleted.";
    }
  }

  function retrieveBooks(PDO $db, $userID){
    try {
      $bookSQL = "SELECT id, title, author, genre, publication_year, notes FROM collections WHERE user_id = :user_id";

      $stmt = $db->prepare($bookSQL);
      $stmt->execute([":user_id" => $userID]);
      $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
      return $rows;
    } catch (Exception $e){
      error_log($e->getMessage());
      return[];
    }
  }
}

?>