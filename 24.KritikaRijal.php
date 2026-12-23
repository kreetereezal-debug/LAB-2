<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Mark Ledger</title>
<style>
  table { border-collapse: collapse; width: 100%; }
  th, td { border: 1px solid #333; padding: 6px 10px; text-align: center; }
  th { background: #333; color: white; }
  .pass { background: #7CFC90; }
  .fail { background: #FF6B6B; }
  .alt-dark { background: #222; color: white; }
  .alt-light { background: #bbb; }
</style>
</head>
<body>

  <?php
  // Multidimensional array holding student data
  $students = [
      ["sn" => 1, "name" => "Rajesh", "roll" => 25, "webtech" => 56, "dbms" => 89, "economics" => 57, "dsa" => 64, "account" => 98],
      ["sn" => 2, "name" => "Hari",   "roll" => 5,  "webtech" => 56, "dbms" => 89, "economics" => 57, "dsa" => 64, "account" => 98],
      ["sn" => 3, "name" => "Shyam",  "roll" => 6,  "webtech" => 54, "dbms" => 79, "economics" => 57, "dsa" => 69, "account" => 98],
      ["sn" => 4, "name" => "Rita",   "roll" => 10, "webtech" => 16, "dbms" => 89, "economics" => 50, "dsa" => 64, "account" => 98],
      ["sn" => 5, "name" => "Gita",   "roll" => 4,  "webtech" => 56, "dbms" => 89, "economics" => 57, "dsa" => 69, "account" => 98],
      ["sn" => 6, "name" => "Sita",   "roll" => 24, "webtech" => 56, "dbms" => 9,  "economics" => 57, "dsa" => 24, "account" => 98],
  ];

  $passMark = 32; // minimum mark per subject
  $subjects = ["webtech", "dbms", "economics", "dsa", "account"];

  function renderLedger($students, $subjects, $passMark, $alternate) {
      echo "<table><tr><th>SN</th><th>Name</th><th>Roll</th><th>Web Tech II</th><th>DBMS</th>
            <th>Economics</th><th>DSA</th><th>Account</th><th>Total</th><th>Result</th></tr>";
      foreach ($students as $i => $s) {
          $total = 0;
          $isPass = true;
          foreach ($subjects as $subj) {
              $total += $s[$subj];
              if ($s[$subj] < $passMark) $isPass = false;
          }
          // Colour by result, or alternate row colours in the second table
          $rowClass = $alternate ? ($i % 2 === 0 ? "alt-dark" : "alt-light") : ($isPass ? "pass" : "fail");
          echo "<tr class='$rowClass'>
                  <td>{$s['sn']}</td><td>{$s['name']}</td><td>{$s['roll']}</td>
                  <td>{$s['webtech']}</td><td>{$s['dbms']}</td><td>{$s['economics']}</td>
                  <td>{$s['dsa']}</td><td>{$s['account']}</td><td>$total</td>
                  <td>" . ($isPass ? "Pass" : "Fail") . "</td>
                </tr>";
      }
      echo "</table>";
  }
  ?>

  <h3>Mark Ledger</h3>
  <?php renderLedger($students, $subjects, $passMark, false); ?>

  <h3>Alternate color</h3>
  <?php renderLedger($students, $subjects, $passMark, true); ?>

</body>
</html>
