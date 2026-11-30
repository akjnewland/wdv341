<?php
  session_start();

  require("includes/dbConnect.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Event Submissions</title>
  <style>
  .textbox {
    margin: auto;
      margin-top:30px;
      padding: 1em;
      display: flex;
      flex-direction: column;
      width: 30%;
      border:2px solid grey;
      border-radius:12px;
      box-shadow:1px 1px 10px 2px black;
      background-color:#A7B1BE;
      color:#0B1F3A;
  }

  h3 {
    text-align: center;
    font-size:1.4em;
  }

  #returnBtn {
    padding:1em;
    background-color: #1F3B5C;
    color:white;
    border:2px outset #1F3B5C;
    border-radius: 12px;
    text-decoration:none;
    font-weight:bold;
    margin:auto;
  }

  #returnBtn:hover {
    background-color: #E6E9EF;
    color:#1F3B5C;
    border:2px outset #1F3B5C;
    font-weight:bold;
  }
</style>
</head>
  <body>


<?php
if($connectionSuccess){
  if($_SERVER["REQUEST_METHOD"] === "POST"){
    
if (!isset($_POST["token"]) || !isset($_SESSION["token"]) || !hash_equals($_SESSION["token"], $_POST["token"])){
      unset($_SESSION["token"]);
      die('<div class="textbox"><h3>Error occurred.</h3></div>');
    }

if (!empty($_POST["website"])) {
    die('<div class="textbox"><h3>Spam submission detected.</h3></div>');
  }

    $name = trim($_POST["name"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $presenter = trim($_POST["presenter"] ?? "");
    $eventDate = $_POST["event_date"] ?? "";
    $testDate = DateTime::createFromFormat('Y-m-d', $eventDate);
    $eventTime = $_POST["event_time"] ?? "";
    $testTime = DateTime::createFromFormat('H:i', $eventTime);
    $formSuccess = true;
    $errors = [];

    // Validations
    if($name === ""){
      $errors[] = "Please enter event name.";
    } 
    
    if ($description === ""){
      $errors[] = "Please enter event description.";
    } 
    
    if ($presenter === ""){
      $errors[] = "Please enter presenter name.";
    } 
    
    if ($eventDate === "") {
      $errors[] = "Please enter event date.";
    } else if ($testDate === false || $testDate->format('Y-m-d') !== $eventDate){
      $errors[] = "Please enter a valid date.";
    }
    
    if ($eventTime === ""){
      $errors[] = "Please enter event time.";
    } else if ($testTime === false || $testTime->format('H:i') !== $eventTime){
      $errors[] = "Please enter a valid time.";
    }
    

      if(count($errors) > 0){
        echo '<div class="textbox">';
      echo "<h3>Event Form Error</h3>";
      echo "<ul>";
        foreach($errors as $error){
          echo "<li>" . ($error) . "</li>";
        };
      echo "</ul>";
      echo '<a href="eventInputForm.php" id="returnBtn">Return to Event Form</a>';
      echo "</div>";
      } else {
        try {
          $sql = "
            INSERT INTO wdv341_events
            (
                name,
                description,
                presenter,
                events_date,
                events_time,
                date_inserted,
                date_updated
            )
            VALUES
            (
                :name,
                :description,
                :presenter,
                :eventDate,
                :eventTime,
                NOW(),
                NOW()
            )";

          $stmt = $pdo->prepare($sql);

          $stmt->bindParam(":name", $name);
          $stmt->bindParam(":description", $description);
          $stmt->bindParam(":presenter", $presenter);
          $stmt->bindParam(":eventDate", $eventDate);
          $stmt->bindParam(":eventTime", $eventTime);
          $stmt->execute();
        } catch(Exception $e) {
        error_log($e->getMessage());
        echo '<div class="textbox">';
        echo "<h3>Unable to submit event form. Please try again.</h3>";
        echo '<a href="eventInputForm.php" id="returnBtn">Return to Event Form</a>';
        echo '</div>';
        $formSuccess = false;
        }

        if ($formSuccess){
        echo '<h1>Event Form</h1><br>';
        echo '<div class="textbox">';
        echo '<p>Event submitted successfully.<br> Event details include: </p>';
        echo 'Event name: ' . htmlspecialchars($name) . '<br>';
        echo 'Event description: ' . htmlspecialchars($description) . '<br>';
        echo 'Event presenter: ' . htmlspecialchars($presenter) . '<br>';
        echo 'Event Date: ' . htmlspecialchars($eventDate) . '<br>';
        echo 'Event Time: ' . htmlspecialchars($eventTime) . '<br>';
        echo '</div>';
        unset($_SESSION["token"]);
      }
      }
    } else {
      echo '<div class="textbox">';
      echo "<h3>Oops! Are you trying to submit an event? Please click the button below.</h3>";
      echo '<a href="eventInputForm.php" id="returnBtn">Return to Event Form</a>';
      echo "</div>";
    }
  } else {
    echo '<div class="textbox">';
    echo "<h3>Unable to submit event form. Please try again.</h3>";
    echo '<a href="eventInputForm.php" id="returnBtn">Return to Event Form</a>';
    echo "</div>";
  }
  
  $stmt = null; // Good habit to clear out your $stmt
?>
  </body>
</html>