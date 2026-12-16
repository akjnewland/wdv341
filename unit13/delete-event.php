<?php 
require("includes/dbConnect-local.php");

if (isset($_GET["id"])){
  $eventID = $_GET["id"];
  $eventSQL = "DELETE * FROM wdv341_events WHERE eventID = :eventID";
  $stmt = $pdo->prepare($eventSQL);
  $stmt->bindParam(1, $eventID);
  $stmt->execute();
  if($stmt->execute()){
    header("Location: events.php?message=deleted");
  } else {
    header("Location: events.php?message=error");
  }
  exit();
}
?>