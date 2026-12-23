<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title> Array to HTML Table</title>
<style>
  table { border-collapse: collapse; width: 400px; }
  td, th { border: 1px solid #333; padding: 8px; text-align: left; }
  th { background: #eee; width: 120px; }
</style>
</head>
<body>

  <?php
  $info = [
      'name'    => 'Ram Bahadur',
      'address' => 'Lalitpur',
      'email'   => 'info@ram.com',
      'phone'   => 98454545,
      'website' => 'www.ram.com'
  ];
  ?>

  <table>
    <?php foreach ($info as $key => $value): ?>
      <tr>
        <th><?php echo ucfirst($key); ?></th>
        <td>
          <?php
          if ($key === 'email') {
              echo "<a href='mailto:$value'>$value</a>";
          } else {
              echo htmlspecialchars($value);
          }
          ?>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>

</body>
</html>
