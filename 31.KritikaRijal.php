<?php
/* Q30: CRUD with MySQL
   Table: records (id, name, rank, status, image, created_by, updated_by, created_at, updated_at)
   Create the table first using schema.sql */

require "db_config.php";

$message = "";
$uploadDir = "uploads/records/";

// ---------- CREATE ----------
if (isset($_POST['create'])) {
    $name   = trim($_POST['name']);
    $rank   = trim($_POST['rank']);
    $status = trim($_POST['status']);
    $image  = "";

    if ($name === "") {
        $message = "Name is required.";
    } else {
        // Optional image upload (PNG/JPEG only)
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ["png", "jpg", "jpeg"]) && @getimagesize($_FILES['image']['tmp_name'])) {
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
                $image = $uploadDir . time() . "_" . basename($_FILES['image']['name']);
                move_uploaded_file($_FILES['image']['tmp_name'], $image);
            }
        }

        $createdBy = "admin";
        $stmt = $conn->prepare(
            "INSERT INTO records (name, `rank`, status, image, created_by, created_at)
             VALUES (?, ?, ?, ?, ?, NOW())"
        );
        $stmt->bind_param("sssss", $name, $rank, $status, $image, $createdBy);
        $stmt->execute();
        $stmt->close();
        $message = "Record created successfully.";
    }
}

// ---------- UPDATE ----------
if (isset($_POST['update'])) {
    $id     = (int) $_POST['id'];
    $name   = trim($_POST['name']);
    $rank   = trim($_POST['rank']);
    $status = trim($_POST['status']);
    $updatedBy = "admin";

    $stmt = $conn->prepare(
        "UPDATE records SET name = ?, `rank` = ?, status = ?, updated_by = ?, updated_at = NOW() WHERE id = ?"
    );
    $stmt->bind_param("ssssi", $name, $rank, $status, $updatedBy, $id);
    $stmt->execute();
    $stmt->close();
    $message = "Record updated successfully.";
}

// ---------- DELETE ----------
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM records WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    $message = "Record deleted successfully.";
}

// ---------- LIST ----------
$result = $conn->query("SELECT * FROM records ORDER BY id DESC");

// ---------- Record being edited (pre-fills the form) ----------
$editRecord = null;
if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM records WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $editRecord = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Q30 - MySQL CRUD</title>
<style>
  table { border-collapse: collapse; width: 100%; margin-top: 10px; }
  td, th { border: 1px solid #333; padding: 6px 10px; }
</style>
</head>
<body>

  <h3>Records</h3>
  <?php if ($message): ?><p style="color:green;"><?php echo $message; ?></p><?php endif; ?>

  <form method="POST" action="14_crud_mysql.php" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?php echo $editRecord['id'] ?? ''; ?>">
    <label>Name: <input type="text" name="name" value="<?php echo htmlspecialchars($editRecord['name'] ?? ''); ?>"></label>
    <label>Rank: <input type="text" name="rank" value="<?php echo htmlspecialchars($editRecord['rank'] ?? ''); ?>"></label>
    <label>Status:
      <select name="status">
        <option <?php echo (($editRecord['status'] ?? '') === 'active') ? 'selected' : ''; ?>>active</option>
        <option <?php echo (($editRecord['status'] ?? '') === 'inactive') ? 'selected' : ''; ?>>inactive</option>
      </select>
    </label>
    <?php if (!$editRecord): ?>
      <label>Image: <input type="file" name="image" accept="image/png, image/jpeg"></label>
      <button type="submit" name="create">Add</button>
    <?php else: ?>
      <button type="submit" name="update">Update</button>
      <a href="14_crud_mysql.php">Cancel</a>
    <?php endif; ?>
  </form>

  <table>
    <tr><th>ID</th><th>Name</th><th>Rank</th><th>Status</th><th>Image</th><th>Created</th><th>Updated</th><th>Action</th></tr>
    <?php while ($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo htmlspecialchars($row['name']); ?></td>
        <td><?php echo htmlspecialchars($row['rank']); ?></td>
        <td><?php echo htmlspecialchars($row['status']); ?></td>
        <td><?php if ($row['image']) echo "<img src='" . htmlspecialchars($row['image']) . "' width='40'>"; ?></td>
        <td><?php echo $row['created_at']; ?></td>
        <td><?php echo $row['updated_at']; ?></td>
        <td>
          <a href="?edit=<?php echo $row['id']; ?>">Edit</a> |
          <a href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete this record?');">Delete</a>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>

</body>
</html>
