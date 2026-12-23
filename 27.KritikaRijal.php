<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Upload CV</title>
</head>
<body>

  <h3>Upload Your CV (PDF or DOC/DOCX, under 1 MB)</h3>
  <form method="POST" action="" enctype="multipart/form-data">
    <input type="file" name="cv">
    <button type="submit" name="uploadCv">Upload</button>
  </form>

  <?php
  if (isset($_POST['uploadCv'])) {
      $maxSize = 1 * 1024 * 1024; // 1 MB

      if (!isset($_FILES['cv']) || $_FILES['cv']['error'] !== UPLOAD_ERR_OK) {
          echo "<p style='color:red;'>Please choose a file (upload error).</p>";
      } else {
          $fileName = basename($_FILES['cv']['name']);
          $fileSize = $_FILES['cv']['size'];
          $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

          if (!in_array($ext, ["pdf", "doc", "docx"])) {
              echo "<p style='color:red;'>Only PDF and DOC/DOCX files are allowed.</p>";
          } elseif ($fileSize >= $maxSize) {
              echo "<p style='color:red;'>File size must be less than 1 MB.</p>";
          } else {
              $uploadDir = "uploads/cv/";
              if (!is_dir($uploadDir)) {
                  mkdir($uploadDir, 0755, true);
              }
              $targetPath = $uploadDir . time() . "_" . $fileName;

              if (move_uploaded_file($_FILES['cv']['tmp_name'], $targetPath)) {
                  echo "<p style='color:green;'>CV uploaded successfully: " . htmlspecialchars($fileName) . "</p>";
              } else {
                  echo "<p style='color:red;'>Failed to upload file.</p>";
              }
          }
      }
  }
  ?>

</body>
</html>
