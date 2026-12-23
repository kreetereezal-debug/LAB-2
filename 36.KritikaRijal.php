<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title> Income Tax Calculator (FY 2083/84)</title>
<style>
  table { border-collapse: collapse; margin-top: 12px; }
  td, th { border: 1px solid #333; padding: 6px 12px; text-align: right; }
  th { background: #eee; }
  td:first-child, th:first-child { text-align: left; }
</style>
</head>
<body>

  <h3>Annual Income Tax Calculator</h3>
  <form method="POST" action="">
    <label>Annual Taxable Income (NPR): <input type="number" step="any" name="income" min="0" required></label><br><br>
    <label>Gender:
      <input type="radio" name="gender" value="male" required> Male
      <input type="radio" name="gender" value="female"> Female
    </label><br><br>
    <button type="submit" name="calc">Calculate Tax</button>
  </form>

  <?php
  if (isset($_POST['calc'])) {
      $income = $_POST['income'];
      $gender = $_POST['gender'] ?? "";

      if (!is_numeric($income) || $income < 0 || !in_array($gender, ["male", "female"])) {
          echo "<p style='color:red;'>Please enter a valid income and select gender.</p>";
      } else {
          $income = (float) $income;

          // Each slab: [label, slab width (null = no upper limit), rate]
          $slabs = [
              ["Up to 1,000,000",            1000000, 0.01],
              ["Next 500,000 (to 1,500,000)",  500000, 0.10],
              ["Next 1,000,000 (to 2,500,000)", 1000000, 0.20],
              ["Next 1,500,000 (to 4,000,000)", 1500000, 0.27],
              ["Above 4,000,000",              null,   0.29],
          ];

          $remaining = $income;
          $totalTax = 0;
          $rows = [];

          foreach ($slabs as [$label, $width, $rate]) {
              if ($remaining <= 0) break;
              $taxable = ($width === null) ? $remaining : min($remaining, $width);
              $tax = $taxable * $rate;
              $rows[] = [$label, $taxable, $rate * 100, $tax];
              $totalTax += $tax;
              $remaining -= $taxable;
          }

          $discount = 0;
          if ($gender === "female") {
              $discount = $totalTax * 0.10; // 10% discount on total tax
          }
          $taxPayable = $totalTax - $discount;
          $netIncome  = $income - $taxPayable;

          echo "<h4>Tax Report</h4>";
          echo "<p>1. Annual taxable income: <strong>NPR " . number_format($income, 2) . "</strong></p>";

          echo "<p>2. Tax calculated under each applicable slab:</p>";
          echo "<table><tr><th>Slab</th><th>Taxable Amount</th><th>Rate</th><th>Tax</th></tr>";
          foreach ($rows as [$label, $taxable, $rate, $tax]) {
              echo "<tr><td>$label</td><td>" . number_format($taxable, 2) . "</td><td>$rate%</td><td>" . number_format($tax, 2) . "</td></tr>";
          }
          echo "<tr><th colspan='3'>Tax before discount</th><th>" . number_format($totalTax, 2) . "</th></tr>";
          if ($gender === "female") {
              echo "<tr><th colspan='3'>Female discount (10%)</th><th>- " . number_format($discount, 2) . "</th></tr>";
          }
          echo "</table>";

          echo "<p>3. Total tax payable: <strong>NPR " . number_format($taxPayable, 2) . "</strong></p>";
          echo "<p>4. Net income after tax: <strong>NPR " . number_format($netIncome, 2) . "</strong></p>";
      }
  }
  ?>

</body>
</html>
