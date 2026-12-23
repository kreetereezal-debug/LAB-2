<?php
$errors = [];
$old = [];
$courses = ["BCA", "BIT", "BSc CSIT", "BBA"];

if (isset($_POST['submit'])) {
    $old = array_map('trim', array_map(fn($v) => is_string($v) ? $v : "", $_POST));

    $name     = $old['name'] ?? "";
    $address  = $old['address'] ?? "";
    $username = $old['username'] ?? "";
    $email    = $old['email'] ?? "";
    $password = $_POST['password'] ?? "";
    $website  = $old['website'] ?? "";
    $phone    = $old['phone'] ?? "";
    $gender   = $old['gender'] ?? "";
    $course   = $old['course'] ?? "";

    // Name: not empty, only letters and spaces
    if ($name === "") {
        $errors['name'] = "Name is required.";
    } elseif (!preg_match('/^[A-Za-z ]+$/', $name)) {
        $errors['name'] = "Name can only contain letters and spaces.";
    }

    // Address: not empty
    if ($address === "") {
        $errors['address'] = "Address is required.";
    }

    // Username: letters, numbers, underscore only
    if ($username === "") {
        $errors['username'] = "Username is required.";
    } elseif (!preg_match('/^[A-Za-z0-9_]+$/', $username)) {
        $errors['username'] = "Username can only contain letters, numbers and underscores.";
    }

    // Email: valid format
    if ($email === "") {
        $errors['email'] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Invalid email format.";
    }

    // Password: 8+ chars, upper, lower, digit, special
    if ($password === "") {
        $errors['password'] = "Password is required.";
    } elseif (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9]).{8,}$/', $password)) {
        $errors['password'] = "Password needs 8+ characters with uppercase, lowercase, digit and special character.";
    }

    // Website: valid URL
    if (!filter_var($website, FILTER_VALIDATE_URL)) {
        $errors['website'] = "Enter a valid website URL (e.g. https://example.com).";
    }

    // Phone: digits only, starts with 96/97/98
    if ($phone === "") {
        $errors['phone'] = "Phone is required.";
    } elseif (!preg_match('/^(96|97|98)\d{8}$/', $phone)) {
        $errors['phone'] = "Phone must be 10 digits and start with 96, 97 or 98.";
    }

    // Gender: must pick a valid option
    if (!in_array($gender, ["Male", "Female", "Other"])) {
        $errors['gender'] = "Please select a gender.";
    }

    // Course: must be from the dropdown list
    if (!in_array($course, $courses)) {
        $errors['course'] = "Please select a valid course.";
    }
}

function err($errors, $key) {
    return isset($errors[$key]) ? "<span style='color:red;font-size:0.85rem;'>{$errors[$key]}</span>" : "";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Server-side Form Validation</title>
<style>
  body { font-family: Arial, sans-serif; }
  form { max-width: 420px; margin: 20px auto; }
  label { display: block; margin-top: 10px; font-weight: bold; }
  input[type=text], input[type=password], select { width: 100%; padding: 6px; box-sizing: border-box; }
  button { margin-top: 16px; padding: 8px 20px; }
</style>
</head>
<body>

  <?php if (isset($_POST['submit']) && empty($errors)): ?>
    <p style="color:green; text-align:center;">All fields are valid. Form submitted successfully!</p>
  <?php endif; ?>

  <form method="POST" action="" novalidate>
    <label>Name</label>
    <input type="text" name="name" value="<?php echo htmlspecialchars($old['name'] ?? ''); ?>">
    <?php echo err($errors, 'name'); ?>

    <label>Address</label>
    <input type="text" name="address" value="<?php echo htmlspecialchars($old['address'] ?? ''); ?>">
    <?php echo err($errors, 'address'); ?>

    <label>Username</label>
    <input type="text" name="username" value="<?php echo htmlspecialchars($old['username'] ?? ''); ?>">
    <?php echo err($errors, 'username'); ?>

    <label>Email</label>
    <input type="text" name="email" value="<?php echo htmlspecialchars($old['email'] ?? ''); ?>">
    <?php echo err($errors, 'email'); ?>

    <label>Password</label>
    <input type="password" name="password">
    <?php echo err($errors, 'password'); ?>

    <label>Website</label>
    <input type="text" name="website" value="<?php echo htmlspecialchars($old['website'] ?? ''); ?>">
    <?php echo err($errors, 'website'); ?>

    <label>Phone</label>
    <input type="text" name="phone" value="<?php echo htmlspecialchars($old['phone'] ?? ''); ?>">
    <?php echo err($errors, 'phone'); ?>

    <label>Gender</label>
    <?php foreach (["Male", "Female", "Other"] as $g): ?>
      <label style="display:inline; font-weight:normal;">
        <input type="radio" name="gender" value="<?php echo $g; ?>" <?php echo (($old['gender'] ?? '') === $g) ? 'checked' : ''; ?>> <?php echo $g; ?>
      </label>
    <?php endforeach; ?>
    <br><?php echo err($errors, 'gender'); ?>

    <label>Course</label>
    <select name="course">
      <option value="">-- Select Course --</option>
      <?php foreach ($courses as $c): ?>
        <option value="<?php echo $c; ?>" <?php echo (($old['course'] ?? '') === $c) ? 'selected' : ''; ?>><?php echo $c; ?></option>
      <?php endforeach; ?>
    </select>
    <?php echo err($errors, 'course'); ?>

    <button type="submit" name="submit">Submit</button>
  </form>

</body>
</html>
