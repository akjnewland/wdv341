<?php
session_start();
  if (empty($_SESSION["token"])) {
    $_SESSION["token"] = bin2hex(random_bytes(32));
  }
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Event Input Form</title>
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    h2 {
      text-align:center;
      border-bottom:1px solid grey;
      color:#1F3B5C;
    }

    form {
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

    form label {
      font-weight: bold;
      margin-top: 2em;
      padding-bottom:4px;
    }

    form input, textarea {
      border:unset;
      background-color:#E6E9EF;
    }

    #event_time, #event_date {
      width:40%;
      padding:4px;
    }

    #submitBtn {
      margin-top: 2em;
      padding: 1em;
      border-radius: 12px;
      background-color:#2B2F36;
      color:#E6E9EF;
      font-weight:bold;
    }

    #submitBtn:hover {
      background-color:#E6E9EF;
      color:#2B2F36;
      font-weight:bold;
    }

    input[placeholder], textarea {
      padding:4px;
    }
  </style>
</head>

<body>
  <form action="insertEvent.php" method="POST">
    <h2>Event Submission Form</h2>
    
    <label for="name">Event Name</label>
    <input type="text" name="name" id="name" placeholder="Enter event name..." required>


    <label for="description">Event Description</label>
    <textarea name="description" id="description" placeholder="Enter event description..." rows="8" required></textarea>


    <label for="presenter">Event Presenter</label>
    <input type="text" name="presenter" id="presenter" placeholder="Name of event presenter..." required>


    <label for="event_date">Event Date</label>
    <input type="date" name="event_date" id="event_date" required>


    <label for="event_time">Event Time</label>
    <input type="time" name="event_time" id="event_time" required>

    <div style="display:none;">
      <label for="website">Website</label>
      <input type="text" id="website" name="website">
    </div>

    <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">

    <div>
      <button type="submit" id="submitBtn">Submit Form</button>
    </div>
  </form>

</body>

</html>