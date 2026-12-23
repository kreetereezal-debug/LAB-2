<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>QUpload Profile Image</title>
</head>
<body>

  <h3>Upload Profile Image (PNG or JPEG, under 500 KB)</h3>
  <form method="POST" action="" enctype="multipart/form-data">
    <input type="file" name="profileImage" accept="image/png, image/jpeg">
    <button type="submit" name="uploadImage">Upload</button>
  </form>

  <?php
  if (isset($_POST['uploadImage'])) {
      $maxSize = 500 * 1024; // 500 KB

      if (!isset($_FILES['profileImage']) || $_FILES['profileImage']['error'] !== UPLOAD_ERR_OK) {
          echo "<p style='color:red;'>Please choose a file (upload error).</p>";
      } else {
          $fileName = basename($_FILES['profileImage']['name']);
          $fileSize = $_FILES['profileImage']['size'];
          $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

          // Verify real image type, not just the extension
          $imageInfo = @getimagesize($_FILES['profileImage']['tmp_name']);
          $realTypeOk = $imageInfo !== false && in_array($imageInfo[2], [IMAGETYPE_PNG, IMAGETYPE_JPEG]);

          if (!in_array($ext, ["png", "jpg", "jpeg"]) || !$realTypeOk) {
              echo "<p style='color:red;'>Only PNG and JPEG image files are allowed.</p>";
          } elseif ($fileSize >= $maxSize) {
              echo "<p style='color:red;'>File size must be less than 500 KB.</p>";
          } else {
              $uploadDir = "uploads/profile/";
              if (!is_dir($uploadDir)) {
                  mkdir($uploadDir, 0755, true);
              }
              $targetPath = $uploadDir . time() . "_" . $fileName;

              if (move_uploaded_file($_FILES['profileImage']['tmp_name'], $targetPath)) {
                  echo "<p style='color:green;'>Profile image uploaded successfully.</p>";
                  echo "<img src='" . htmlspecialchars($targetPath) . "' width='150'>";
              } else {
                  echo "<p style='color:red;'>Failed to upload file.</p>";
              }
          }
      }
  }
  ?>

</body>
</html>
