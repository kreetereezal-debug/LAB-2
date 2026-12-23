<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register User</title>
</head>
<body>

  <h3>Register</h3>
  <form method="POST" action="">
    <label>Username: <input type="text" name="username"></label><br><br>
    <label>Email: <input type="text" name="email"></label><br><br>
    <label>Date of Birth: <input type="date" name="dob"></label><br><br>
    <label>Phone: <input type="text" name="phone"></label><br><br>
    <button type="submit" name="register">Register</button>
  </form>

  <?php
  if (isset($_POST['register'])) {
      $username = trim($_POST['username']);
      $email    = trim($_POST['email']);
      $dob      = trim($_POST['dob']);
      $phone    = trim($_POST['phone']);

      $errors = [];

      // a. Username minimum 8 characters
      if (strlen($username) < 8) {
          $errors[] = "Username must be at least 8 characters long.";
      }

      // b. Valid email
      if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
          $errors[] = "Please enter a valid email address.";
      }

      // c. Valid date of birth (real date, not in the future)
      $dobObj = DateTime::createFromFormat('Y-m-d', $dob);
      if (!$dobObj || $dobObj->format('Y-m-d') !== $dob) {
          $errors[] = "Please enter a valid date of birth.";
      } elseif ($dobObj > new DateTime()) {
          $errors[] = "Date of birth cannot be in the future.";
      }

      // d. Valid phone length (10 digits)
      if (!preg_match('/^\d{10}$/', $phone)) {
          $errors[] = "Phone number must be exactly 10 digits.";
      }

      if (empty($errors)) {
          echo "<p style='color:green;'>Registration successful for " . htmlspecialchars($username) . "!</p>";
          // Real app: INSERT the validated data into the database here
      } else {
          echo "<ul style='color:red;'>";
          foreach ($errors as $e) {
              echo "<li>$e</li>";
          }
          echo "</ul>";
      }
  }
  ?>

</body>
</html>
