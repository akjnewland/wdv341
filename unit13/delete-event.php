<?php 
require("includes/dbConnect-local.php");

if (isset($_GET["id"])){
  $eventID = $_GET["id"];
  $eventSQL = "DELETE FROM wdv341_events WHERE id = :id";
  $stmt = $pdo->prepare($eventSQL);
  $stmt->bindParam(":id", $eventID);
  if($stmt->execute()){
    header("Location: events.php?message=deleted");
  } else {
    header("Location: events.php?message=error");
  }
  exit();
}
?>