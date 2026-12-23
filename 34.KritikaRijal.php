<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Simple Interest Calculator</title>
</head>
<body>

  <h3>Simple Interest Calculator</h3>
  <form method="POST" action="">
    <label>Principal (P): <input type="number" step="any" name="principal" required></label><br><br>
    <label>Rate % per year (R): <input type="number" step="any" name="rate" required></label><br><br>
    <label>Time in years (T): <input type="number" step="any" name="time" required></label><br><br>
    <button type="submit" name="calculate">Calculate</button>
  </form>

  <?php
  // SI = (P * R * T) / 100
  function simpleInterest($p, $r, $t) {
      return ($p * $r * $t) / 100;
  }

  if (isset($_POST['calculate'])) {
      $p = $_POST['principal'];
      $r = $_POST['rate'];
      $t = $_POST['time'];

      if (!is_numeric($p) || !is_numeric($r) || !is_numeric($t) || $p < 0 || $r < 0 || $t < 0) {
          echo "<p style='color:red;'>Please enter valid, non-negative numbers.</p>";
      } else {
          $si = simpleInterest($p, $r, $t);
          echo "<p>Simple Interest = <strong>" . number_format($si, 2) . "</strong></p>";
          echo "<p>Total Amount = <strong>" . number_format($p + $si, 2) . "</strong></p>";
      }
  }
  ?>

</body>
</html>
