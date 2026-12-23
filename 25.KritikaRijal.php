<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login Form Validation</title>
</head>
<body>

  <h3>Login</h3>
  <form method="POST" action="">
    <label>Username: <input type="text" name="username"></label><br><br>
    <label>Password: <input type="password" name="password"></label><br><br>
    <button type="submit" name="login">Login</button>
  </form>

  <?php
  // Hard-coded credentials for demo purposes only
  $validUsername = "admin";
  $validPassword = "Admin@123";

  if (isset($_POST['login'])) {
      $username = trim($_POST['username']);
      $password = trim($_POST['password']);

      if ($username === "" || $password === "") {
          echo "<p style='color:red;'>Username and password are required.</p>";
      } elseif ($username === $validUsername && $password === $validPassword) {
          echo "<p style='color:green;'>Login successful! Welcome, " . htmlspecialchars($username) . ".</p>";
      } else {
          echo "<p style='color:red;'>Invalid username or password.</p>";
      }
  }
  ?>

</body>
</html>
