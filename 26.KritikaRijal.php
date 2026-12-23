<?php
/* Q26: Login form with SESSION and COOKIE */
session_start();

$validUsername = "admin";
$validPassword = "Admin@123";
$message = "";

if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if ($username === $validUsername && $password === $validPassword) {
        // Session stores the login state
        $_SESSION['loggedIn'] = true;
        $_SESSION['username'] = $username;

        // Cookie remembers the username for 7 days
        setcookie("remembered_user", $username, time() + (7 * 24 * 60 * 60), "/");

        $message = "<p style='color:green;'>Login successful! Welcome, " . htmlspecialchars($username) . ".</p>";
    } else {
        $message = "<p style='color:red;'>Invalid username or password.</p>";
    }
}

if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    setcookie("remembered_user", "", time() - 3600, "/");
    header("Location: 10_login_session_cookie.php");
    exit;
}

$rememberedUser = $_COOKIE['remembered_user'] ?? "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login with Session and Cookie</title>
</head>
<body>

  <?php if (!empty($_SESSION['loggedIn'])): ?>
    <h3>Welcome back, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h3>
    <p>You are logged in via session.</p>
    <a href="?logout=1">Logout</a>
  <?php else: ?>
    <h3>Login</h3>
    <?php echo $message; ?>
    <form method="POST" action="">
      <label>Username: <input type="text" name="username" value="<?php echo htmlspecialchars($rememberedUser); ?>"></label><br><br>
      <label>Password: <input type="password" name="password"></label><br><br>
      <button type="submit" name="login">Login</button>
    </form>
  <?php endif; ?>

</body>
</html>
