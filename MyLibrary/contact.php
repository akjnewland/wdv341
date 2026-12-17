<?php 
session_start();

if (empty($_SESSION["token"])) {
  $_SESSION["token"] = bin2hex(random_bytes(32));
}

require __DIR__ . '/includes/phpmailerpass.php';

//PHP Mailer use statements
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Honeypot check
if (!empty($_POST["website"])) {
    exit("Spam submission detected.");
}

// Variables bank
$contactUsername = trim($_POST["contactUsername"] ?? "");
$contactEmail = trim($_POST["contactEmail"] ?? "");
$contactMsg = trim($_POST["contactMsg"] ?? "");
$message_content = ($contactMsg != '') ? $contactMsg : "No message submitted.";
$dateReceived = new DateTime('now', new DateTimeZone('UTC'));
$localTime = clone $dateReceived;
$localTime->setTimezone(new DateTimeZone('America/Chicago'));
$timeStamp = $localTime->format('m/d/Y \a\t g:i A');
$message = "";
$errors = [];


if($_SERVER['REQUEST_METHOD'] === 'POST'){
  $tokenVar1 = $_POST['token'] ?? "";
  $tokenVar2 = $_SESSION['token'] ?? "";
  $tokenCheck = hash_equals($tokenVar1, $tokenVar2);  

  if (!empty($_POST["website"])){
      // header("Location: http://localhost/WDV341/MyLibrary/login.php");
      header("Location: http://www.austinnewland.org/wdv341/MyLibrary/login.php");
      die();
    } else if (!$tokenCheck){
      // header("Location: http://localhost/WDV341/MyLibrary/signup.php");
      header("Location: http://www.austinnewland.org/wdv341/MyLibrary/signup.php");
      die();
    } else {
  if($contactUsername === ""){
    $errors[] = "Please enter your first name.";
  };

  if(!filter_var($contactEmail, FILTER_VALIDATE_EMAIL)){
    $errors[] = "Please enter a valid email address.";
  };

  if (strlen($contactMsg) > 200){
    $message = "Message limited to 200 characters.";
  }

  // Errors
  if(count($errors) > 0){
  $errors[] = "There was an error submitting your message.";
  } else {
    $message = 'Thanks for contacting us. '; 
    
    if($contactMsg !== '') {
    $message .= 'We have received your message. ';
    }

    $message .= 'We will reply to this email: ' . $contactEmail . '. ';
    $message .= 'Happy reading!';

  require __DIR__ . '/PHPMailer/src/Exception.php';
  require __DIR__ .  '/PHPMailer/src/PHPMailer.php';
  require __DIR__ . '/PHPMailer/src/SMTP.php';

  $mail = new PHPMailer(true);

  // Email Content
  $myLibrary_subject = 'MyLibrary Contact Request';
  
  $myLibrary_html_body = 
  '<h1>MyLibrary Contact Request</h1>' .
  '<p>The following information has been submitted as of ' . 
  $timeStamp . ':</p><br>' .
  '<ul>' . 
  '<li>Username: ' . 
  htmlspecialchars($contactUsername) . '</li>' . 
  '<li>Email: ' . htmlspecialchars($contactEmail) . '</li>' . 
  '<li>Message: ' . htmlspecialchars($message_content) . '</li>' .
  '</ul>';
  
  $myLibrary_plain_body = 'MyLibrary Contact Request!' . 
  ' The following information has been submitted as of ' . 
  $timeStamp . ':' . "\n" .
  'Name: ' . $contactUsername . 
  'Email: ' . $contactEmail .
  'Message: ' . $message_content . "\n";

  // if($contactMsg !== ''){
  //   $html_message = '<p>Your message includes the following comment: ' . htmlspecialchars($contactMsg) . '</p>';
  // }

  $contact_subject = 'MyLibrary Contact Request';
  
  $contact_html_body = 
  '<div style="background-color:#F5F5F0; border:1px solid #888;">' .
  '<h1 style="color:rgb(114, 7, 7);text-align:center;">MyLibrary Contact Request</h1>' .
  '<p>' . htmlspecialchars($contactUsername) .
  ',<br><br> Thank you for reaching out to <strong>MyLibrary.</strong></p>' .
  '<p> Your message was received as of ' . $timeStamp . '.</p>' .
  '<p> We will respond within <strong>3-5 business days</strong>.</p>' . 
  '<p> Read on! </p>' .  '</div>' .
  '<div style="font-style:italic; font-size:0.8em; text-align:center; margin-top:2em;">Copyright 2026 MyLibrary.</div>';
  
  $contact_plain_body = $contactUsername .
  ', thank you for reaching out to MyLibrary. \n
  Your message was received as of ' . $timeStamp . '. ' .
  'We will respond within 3-5 business days.
  Read on!
  - The MyLibrary Team';


  try {
    $mail->SMTPDebug = 0; // set to 2 for verbose debug print to page.
    $mail->isSMTP(); // Use SMTP to send.
    $mail->Host = 'smtp.gmail.com'; // Heartland web server.
    $mail->SMTPAuth = true; // Enable SMTP authentication.
    $mail->Username = 'newland.austink@gmail.com';// Your full Gmail address.
    $mail->Password = $gmailKey; // Your 16-character App Password.
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // Enable TLS encryption.
    $mail->Port = 587; // TCP port for TLS.

    // Recipients
    $mail->setFrom('newland.austink@gmail.com', 'Austin N'); // Sender's email and name.
    $mail->addAddress('anewland@dmacc.edu', 'Austin N'); // Recipient's email and name.
    // Optional: Add a CC or BCC recipient
    // $mail->addCC('cc_recipient@example.com');
    // $mail->addBCC('bcc_recipient@example.com');

    // Content
    $mail->isHTML(true); // Set email format to HTML.
    $mail->Subject = $myLibrary_subject; // Email subject.
    $mail->Body = $myLibrary_html_body; // HTML body.
    $mail->AltBody = $myLibrary_plain_body; // Plain text for non-HTML clients.
    // Optional: Add an attachment
    // $mail->addAttachment('/path/to/your/file.pdf', 'filename.pdf');.

    $mail->send();

    $mail->clearAddresses();
    
    $mail->isHTML(true); // Set email format to HTML.
    $mail->addAddress($contactEmail);
    $mail->Subject = $contact_subject; // Email subject.
    $mail->Body = $contact_html_body; // HTML body.
    $mail->AltBody = $contact_plain_body; // Plain text for non-HTML clients.
    
    $mail->send();
  
    } catch (Exception $e) {
      $message = 'Message could not be sent.' . $e->getMessage();
      error_log($e->getMessage());
    }
  }
  }
};
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MyLibrary | Contact Us</title>
  <link rel="stylesheet" href="styles/contact-stylesheet.css" type="text/css">
  <script src="scripts/script.js" defer></script>
</head>

<body>
  <div class="bg-blur"></div>
  <header>
    <div class="header-contents">
      <h1>MyLibrary</h1>
    </div>
    <?php 
    if($message !== "") {
      echo '<div id="contact-errs-note"><span id="contactErrs">' . htmlspecialchars($message) . '</span></div>';
    }
    ?>
  </header>

  <main>
    <div class="center-box">
      <form action="" method="POST"> <!-- self-posting -->
        <h2>Contact Website Administrator</h2>
        <label for="contactUsername">Username</label>
        <input type="text" name="contactUsername" id="contactUsername" placeholder="Enter your username..." required>

        <label for="contactEmail">Email</label>
        <input type="email" name="contactEmail" id="contactEmail" placeholder="Enter your email address..." required>

        <label for="contactMsg">Message</label>
          <textarea name="contactMsg" id="contactMsg" max-length="200" required></textarea>

        <div style="display:none;">
          <label for="website">Website</label>
          <input type="text" id="website" name="website">
        </div>

        <button type="submit" id="contactBtn" name="contactForm">Send Message</button>

        <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
      </form>

      <hr>

      <div class="signup-box">
      <h3>Back to Login Page</h3>
      <!-- <a href="login.php" id="loginRedirect">Login</a> -->
      <a href="http://www.austinnewland.org/wdv341/MyLibrary/login.php" id="backToLoginRedirect">Login</a>
    </div> <!-- signup closer -->

      <?php 
        if (!empty($errors)){
          echo '<div class="errors-box">';
          foreach($errors as $error){
          echo '<p>' . htmlspecialchars($error) . '</p>';
        }
        echo '</div>';
        }
      ?>
    </div> <!-- center-box closer -->
  </main>

  <footer>
    <p>© <?= date("Y") ?> Austin Newland. All Rights Reserved.</p>
  </footer>
</body>

</html>