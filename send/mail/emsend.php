<?php
// Error logging to file instead of displaying
error_reporting(E_ALL);
ini_set('log_errors', 1);
ini_set('display_errors', 0);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require("PHPMailer-master/src/Exception.php");
require("PHPMailer-master/src/PHPMailer.php");
require("PHPMailer-master/src/SMTP.php");

// Load email configuration
require_once('../server/email_config.php');

// Check if the form has been submitted
if(isset($_POST['submit'])) {
  
  // Retrieve form values
  $name = $_POST['name'];
$email_list = $_POST['email'];
  $subject = $_POST['subject'];
  $message = $_POST['message'];
  
  // Retrieve uploaded letter file
  $letter_file = $_FILES['letter_file']['tmp_name'];
  $letter_content = file_get_contents($letter_file);
  
  // Create a new PHPMailer instance
  $mail = new PHPMailer(true);
  
  // SMTP configuration
  $mail->isSMTP();
  $mail->Host = SMTP_HOST;
  $mail->SMTPAuth = SMTP_AUTH;
  $mail->Username = SMTP_USERNAME;
  $mail->Password = SMTP_PASSWORD;
  $mail->SMTPSecure = SMTP_SECURE;
  $mail->Port = SMTP_PORT;
  
  // Set email parameters
 $mail->setFrom($email_list, $name);
  $mail->addAddress($email_list);
  $mail->isHTML(true);
  $mail->Subject = $subject;
  $mail->Body = $message;
  $mail->addStringAttachment($letter_content, 'letter.html');
  
 // Split email addresses by new lines
  $emails = preg_split('/[\r\n]+/', $email_list);
  
  // Add each email as a recipient
  foreach ($emails as $email) {
    $mail->addAddress(trim($email));
  }
  
  // Send the email
  try {
    $mail->send();
    echo 'Message sent successfully!';
  } catch (Exception $e) {
    echo 'Message could not be sent. Error: ', $mail->ErrorInfo;
  }
}

?>

<html>
  <head>
    <script>
      function previewFile() {
        var preview = document.getElementById('letter_preview');
        var file = document.getElementById('letter_file').files[0];
        var reader = new FileReader();
  
        reader.onloadend = function() {
          preview.innerHTML = reader.result;
        }
  
        if (file) {
          reader.readAsText(file);
        } else {
          preview.innerHTML = "No file selected.";
        }
      }
    </script>
  </head>
  <body>
    <form action="" method="post" enctype="multipart/form-data">
      <label for="name">Name:</label>
      <input type="text" name="name" id="name" required>
      <br>
      <br>
      <label for="email">Email:</label>
      <textarea name="email" id="email" rows="5" required></textarea>
      <br>
      <label for="subject">Subject</label>
      <input type="text" name="subject" id="subject" required>
      <br>
      <br>
      <label for="message">Message:</label>
      <textarea name="message" id="message" rows="5" required></textarea>
      <br>
      <br>
      <label for="letter_file">Letter:</label>
      <input type="file" name="letter_file" id="letter_file" onchange="previewFile()">
      <br>
      <br>
      <button type="submit" name="submit">Send Email</button>
    </form>
  
    <div id="preview_section">
      <h2>Preview:</h2>
      <p id="letter_preview"></p>
    </div>
  </body>
</html>