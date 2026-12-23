<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Mark Sheet Generator</title>
<style>
  table { border-collapse: collapse; width: 450px; margin-top: 12px; }
  td, th { border: 1px solid #333; padding: 6px 10px; }
  th { background: #eee; }
  .pass { color: green; font-weight: bold; }
  .fail { color: red; font-weight: bold; }
</style>
</head>
<body>

  <h3>Enter Marks</h3>
  <form method="POST" action="">
    <label>Student Name: <input type="text" name="name" required></label><br><br>
    <label>Web Tech II: <input type="number" name="marks[Web Tech II]" min="0" max="100" required></label><br><br>
    <label>DBMS: <input type="number" name="marks[DBMS]" min="0" max="100" required></label><br><br>
    <label>Economics: <input type="number" name="marks[Economics]" min="0" max="100" required></label><br><br>
    <label>DSA: <input type="number" name="marks[DSA]" min="0" max="100" required></label><br><br>
    <label>Account: <input type="number" name="marks[Account]" min="0" max="100" required></label><br><br>
    <button type="submit" name="generate">Generate Mark Sheet</button>
  </form>

  <?php
  if (isset($_POST['generate'])) {
      $name  = htmlspecialchars(trim($_POST['name']));
      $marks = $_POST['marks'];
      $passMark = 32;

      $total = 0;
      $isPass = true;
      $valid = true;

      foreach ($marks as $subject => $m) {
          if (!is_numeric($m) || $m < 0 || $m > 100) {
              $valid = false;
              break;
          }
          $total += $m;
          if ($m < $passMark) $isPass = false;
      }

      if (!$valid) {
          echo "<p style='color:red;'>All marks must be numbers between 0 and 100.</p>";
      } else {
          $count = count($marks);
          $percentage = $total / $count;

          echo "<h3>Mark Sheet - $name</h3>";
          echo "<table><tr><th>Subject</th><th>Marks</th></tr>";
          foreach ($marks as $subject => $m) {
              echo "<tr><td>" . htmlspecialchars($subject) . "</td><td>$m</td></tr>";
          }
          echo "<tr><th>Total</th><th>$total / " . ($count * 100) . "</th></tr>";
          echo "<tr><th>Percentage</th><th>" . number_format($percentage, 2) . "%</th></tr>";
          echo "<tr><th>Result</th><th class='" . ($isPass ? "pass" : "fail") . "'>" . ($isPass ? "Pass" : "Fail") . "</th></tr>";
          echo "</table>";
      }
  }
  ?>

</body>
</html>
