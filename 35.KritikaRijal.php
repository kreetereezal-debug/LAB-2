<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>File Handling Operations</title>
<style>
  fieldset { margin-bottom: 14px; }
  pre { background: #f4f4f4; padding: 8px; }
</style>
</head>
<body>

  <h3>File Handling Operations</h3>
  <form method="POST" action="">
    <label>Filename: <input type="text" name="filename" placeholder="sample.txt" required></label><br><br>
    <label>Text to write: <input type="text" name="content"></label><br><br>
    <label>New filename (rename): <input type="text" name="newname"></label><br><br>
    <label>New permission (e.g. 0644): <input type="text" name="perm"></label><br><br>

    <button name="op" value="check">Check File</button>
    <button name="op" value="write">Write File</button>
    <button name="op" value="read">Read File</button>
    <button name="op" value="rename">Rename File</button>
    <button name="op" value="getperm">Check Permissions</button>
    <button name="op" value="chmod">Change Permissions</button>
  </form>

  <?php
  if (isset($_POST['op'])) {
      // basename() prevents path traversal such as ../../etc/passwd
      $filename = basename(trim($_POST['filename']));
      $op = $_POST['op'];

      switch ($op) {
          // a. Check File
          case 'check':
              echo file_exists($filename)
                  ? "<p style='color:green;'>File '$filename' exists.</p>"
                  : "<p style='color:red;'>File '$filename' does not exist.</p>";
              break;

          // b. Open File (write mode 'a' appends/creates), c. Write File, e. Close File
          case 'write':
              $handle = fopen($filename, "a");
              if ($handle) {
                  fwrite($handle, $_POST['content'] . PHP_EOL);
                  fclose($handle);
                  echo "<p style='color:green;'>Text written to '$filename' and file closed.</p>";
              } else {
                  echo "<p style='color:red;'>Could not open file.</p>";
              }
              break;

          // d. Read File, e. Close File
          case 'read':
              if (!file_exists($filename)) {
                  echo "<p style='color:red;'>File does not exist.</p>";
                  break;
              }
              $handle = fopen($filename, "r");
              $size = filesize($filename);
              $data = $size > 0 ? fread($handle, $size) : "(file is empty)";
              fclose($handle);
              echo "<pre>" . htmlspecialchars($data) . "</pre>";
              break;

          // f. Rename File
          case 'rename':
              $newname = basename(trim($_POST['newname']));
              if ($newname === "") {
                  echo "<p style='color:red;'>Enter a new filename.</p>";
              } elseif (file_exists($filename) && rename($filename, $newname)) {
                  echo "<p style='color:green;'>Renamed '$filename' to '$newname'.</p>";
              } else {
                  echo "<p style='color:red;'>Rename failed.</p>";
              }
              break;

          // g. Check Permissions
          case 'getperm':
              if (file_exists($filename)) {
                  $perm = substr(sprintf('%o', fileperms($filename)), -4);
                  echo "<p>Permissions of '$filename': <strong>$perm</strong></p>";
              } else {
                  echo "<p style='color:red;'>File does not exist.</p>";
              }
              break;

          // h. Change Permissions
          case 'chmod':
              $perm = trim($_POST['perm']);
              if (!file_exists($filename)) {
                  echo "<p style='color:red;'>File does not exist.</p>";
              } elseif (!preg_match('/^0?[0-7]{3}$/', $perm)) {
                  echo "<p style='color:red;'>Enter a valid octal permission like 0644.</p>";
              } else {
                  chmod($filename, octdec($perm));
                  clearstatcache(); // refresh cached file info before reading permissions again
                  $new = substr(sprintf('%o', fileperms($filename)), -4);
                  echo "<p style='color:green;'>Permissions updated. New permissions: <strong>$new</strong></p>";
              }
              break;
      }
  }
  ?>

</body>
</html>
