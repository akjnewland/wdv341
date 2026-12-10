<?php 
class Book {
  public $user_id;
  public $title;
  public $author;
  public $genre;
  public $publication_year;
  public $notes;


function addBook(PDO $db) {
  $message = "";

  if($this->title === ""){
    return $message = 'Please enter a title.';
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
      } catch (Exception $e){
        error_log($e->getMessage());
        return $message = 'Book could not be submitted to collection. Please try again.';
      }
    }
  }
}

?>