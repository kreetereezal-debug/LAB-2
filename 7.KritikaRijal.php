<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title> Football Team Points Calculator</title>
</head>
<body>

  <h3>Football Team Points Calculator</h3>
  <form method="POST" action="">
    <label>Wins: <input type="number" name="wins" min="0" required></label><br><br>
    <label>Draws: <input type="number" name="draws" min="0" required></label><br><br>
    <label>Losses: <input type="number" name="losses" min="0" required></label><br><br>
    <button type="submit" name="submit">Calculate</button>
  </form>

  <?php
  // Q7: User-defined function to calculate total points
  function calculateTotalPoints($wins, $draws, $losses) {
      return ($wins * 3) + ($draws * 1) + ($losses * 0);
  }

  if (isset($_POST['submit'])) {
      $wins   = $_POST['wins'];
      $draws  = $_POST['draws'];
      $losses = $_POST['losses'];

      // Input validation - must be non-negative integers
      if (!is_numeric($wins) || !is_numeric($draws) || !is_numeric($losses) ||
          $wins < 0 || $draws < 0 || $losses < 0) {
          echo "<p style='color:red;'>Please enter valid, non-negative numbers for wins, draws, and losses.</p>";
      } else {
          $wins   = (int) $wins;
          $draws  = (int) $draws;
          $losses = (int) $losses;

          $totalGames  = $wins + $draws + $losses;
          $totalPoints = calculateTotalPoints($wins, $draws, $losses);

          echo "<h4>Results</h4>";
          echo "<p>Total games played: $totalGames</p>";
          echo "<p>Total points obtained: $totalPoints</p>";
      }
  }
  ?>

</body>
</html>
