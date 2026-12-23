<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title> Send Email Notification</title>
</head>
<body>

  <h3>Send Email Notification</h3>
  <form method="POST" action="">
    <label>To (email): <input type="text" name="to" required></label><br><br>
    <label>Subject: <input type="text" name="subject" required></label><br><br>
    <label>Message:<br><textarea name="message" rows="5" cols="40" required></textarea></label><br><br>
    <button type="submit" name="send">Send</button>
  </form>

  <?php
  if (isset($_POST['send'])) {
      $to      = trim($_POST['to']);
      $subject = trim($_POST['subject']);
      $message = trim($_POST['message']);

      if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
          echo "<p style='color:red;'>Please enter a valid email address.</p>";
      } else {
          $headers  = "From: noreply@example.com\r\n";
          $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

          // mail() needs a configured mail server (sendmail/SMTP in php.ini)
          if (mail($to, $subject, $message, $headers)) {
              echo "<p style='color:green;'>Email notification sent to $to.</p>";
          } else {
              echo "<p style='color:red;'>Failed to send email. Check your mail server configuration.</p>";
          }
      }
  }
  ?>

</body>
</html>
