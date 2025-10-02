<?php
include 'config.php';
checkAuth(); // Check if user is logged in

// Check if user ID is provided
if (!isset($_GET['id'])) {
  header('Location: users.php');
  exit();
}

$user_id = intval($_GET['id']);

// Get user data using Database class
try {
  $user = $db->selectOne('users', ['id' => $user_id]);

  if (!$user) {
    header('Location: users.php');
    exit();
  }

  // Get user skills using Database class
  $user_skills = $db->getUserSkills($user_id);
} catch (Exception $e) {
  die("Error: " . $e->getMessage());
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $errors = [];

  // Sanitize input
  $first_name = sanitizeInput($_POST['first_name']);
  $last_name = sanitizeInput($_POST['last_name']);
  $address = sanitizeInput($_POST['address']);
  $country = sanitizeInput($_POST['country']);
  $gender = sanitizeInput($_POST['gender']);
  $skills = isset($_POST['skills']) ? $_POST['skills'] : [];
  $username = sanitizeInput($_POST['username']);
  $department = sanitizeInput($_POST['department']);
  $verification_code = sanitizeInput($_POST['verification_code']);

  // Validate fields (same validation as before)
  if (!validateName($first_name)) {
    $errors[] = "First name should contain only letters (2-50 characters)";
  }

  if (!validateName($last_name)) {
    $errors[] = "Last name should contain only letters (2-50 characters)";
  }

  if (!validateAddress($address)) {
    $errors[] = "Address should be between 10 and 255 characters";
  }

  if (empty($country)) {
    $errors[] = "Please select a country";
  }

  if (empty($gender)) {
    $errors[] = "Please select a gender";
  }

  if (empty($skills)) {
    $errors[] = "Please select at least one skill";
  }

  if (!validateUsername($username)) {
    $errors[] = "Username should be 3-20 characters (letters, numbers, underscore only)";
  }

  // Check if username already exists (excluding current user)
  if ($db->usernameExists($username, $user_id)) {
    $errors[] = "Username already exists";
  }

  if ($verification_code !== 'Sbf8S3a') {
    $errors[] = "Verification code is incorrect";
  }

  // Handle image upload
  $image_filename = $user['image_filename'];
  if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
    if (!validateImage($_FILES['image'])) {
      $errors[] = "Invalid image file. Please upload JPEG, PNG, or GIF image (max 2MB)";
    } else {
      // Create images directory if it doesn't exist
      if (!is_dir('images')) {
        mkdir('images', 0755, true);
      }

      // Generate unique filename
      $file_extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
      $new_filename = uniqid() . '_' . time() . '.' . $file_extension;
      $target_path = 'images/' . $new_filename;

      if (move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
        // Delete old image if it exists
        if (!empty($image_filename) && file_exists('images/' . $image_filename)) {
          unlink('images/' . $image_filename);
        }
        $image_filename = $new_filename;
      } else {
        $errors[] = "Failed to upload image";
      }
    }
  }

  // If there are errors, display them
  if (!empty($errors)) {
    echo "<!DOCTYPE html>
        <html>
        <head>
            <title>Error</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 50px; }
                .error-container { background: #ffebee; border: 1px solid #f44336; padding: 20px; border-radius: 5px; }
                .error { color: #d32f2f; margin: 5px 0; }
                .back-btn { background: #2196F3; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px; display: inline-block; margin-top: 20px; }
            </style>
        </head>
        <body>
            <div class='error-container'>
                <h2>Update Failed</h2>";
    foreach ($errors as $error) {
      echo "<div class='error'>• $error</div>";
    }
    echo "<a href='edit.php?id=$user_id' class='back-btn'>Go Back</a>
            </div>
        </body>
        </html>";
    exit();
  }

  // If no errors, proceed with update using Database class
  try {
    // Prepare update data
    $updateData = [
      'first_name' => $first_name,
      'last_name' => $last_name,
      'address' => $address,
      'country' => $country,
      'gender' => $gender,
      'username' => $username,
      'department' => $department,
      'verification_code' => $verification_code,
      'image_filename' => $image_filename
    ];

    // Update user
    $db->update('users', $updateData, ['id' => $user_id]);

    // Update password if provided
    if (!empty($_POST['password'])) {
      if (!validatePassword($_POST['password'])) {
        $errors[] = "Password should be at least 6 characters long, contain one uppercase letter and one number";
      } else {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $db->update('users', ['password' => $password], ['id' => $user_id]);
      }
    }

    // Update skills
    $db->deleteUserSkills($user_id);
    if (!empty($skills)) {
      $db->insertUserSkills($user_id, $skills);
    }

    header('Location: users.php');
    exit();
  } catch (Exception $e) {
    die("Error: " . $e->getMessage());
  }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit User</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      line-height: 1.6;
      margin: 20px;
      background-color: #f5f5f5;
    }

    .container {
      max-width: 600px;
      margin: 0 auto;
      background: white;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    h1 {
      text-align: center;
      color: #333;
    }

    .form-group {
      margin-bottom: 15px;
    }

    label {
      display: block;
      margin-bottom: 5px;
      font-weight: bold;
    }

    input[type="text"],
    input[type="password"],
    input[type="file"],
    select,
    textarea {
      width: 100%;
      padding: 8px;
      border: 1px solid #ddd;
      border-radius: 4px;
      box-sizing: border-box;
    }

    .skills-group {
      margin-top: 5px;
    }

    .verification-code {
      background-color: #f0f0f0;
      padding: 10px;
      border-radius: 4px;
      margin-bottom: 10px;
      font-family: monospace;
      font-size: 18px;
      text-align: center;
      letter-spacing: 2px;
    }

    .buttons {
      margin-top: 20px;
      text-align: center;
    }

    input[type="submit"],
    input[type="reset"] {
      padding: 10px 20px;
      margin: 0 5px;
      border: none;
      border-radius: 4px;
      cursor: pointer;
    }

    .required {
      color: red;
    }

    .current-image {
      max-width: 200px;
      max-height: 200px;
      margin-bottom: 10px;
    }

    .header-info {
      text-align: right;
      margin-bottom: 20px;
      padding: 10px;
      background-color: #f8f9fa;
      border-radius: 4px;
    }

    .logout-btn {
      background-color: #f44336;
      color: white;
      padding: 5px 10px;
      text-decoration: none;
      border-radius: 4px;
      margin-left: 10px;
    }
  </style>
</head>

<body>
  <div class="container">
    <div class="header-info">
      Welcome, <?php echo htmlspecialchars($_SESSION['first_name']); ?>!
      <a href="logout.php" class="logout-btn">Logout</a>
    </div>

    <h1>Edit User</h1>
    <form action="edit.php?id=<?php echo $user_id; ?>" method="POST" enctype="multipart/form-data">
      <div class="form-group">
        <label>Current Image:</label>
        <?php if (!empty($user['image_filename'])): ?>
          <img src="images/<?php echo htmlspecialchars($user['image_filename']); ?>" alt="Current Image" class="current-image">
        <?php else: ?>
          <div>No image uploaded</div>
        <?php endif; ?>
      </div>

      <div class="form-group">
        <label for="image">New Profile Image</label>
        <input type="file" id="image" name="image" accept="image/*">
        <small>Leave blank to keep current image</small>
      </div>

      <div class="form-group">
        <label for="first_name">First Name <span class="required">*</span></label>
        <input type="text" id="first_name" name="first_name" value="<?php echo htmlspecialchars($user['first_name']); ?>" required>
      </div>

      <div class="form-group">
        <label for="last_name">Last Name <span class="required">*</span></label>
        <input type="text" id="last_name" name="last_name" value="<?php echo htmlspecialchars($user['last_name']); ?>" required>
      </div>

      <div class="form-group">
        <label for="address">Address <span class="required">*</span></label>
        <textarea id="address" name="address" rows="3" required><?php echo htmlspecialchars($user['address']); ?></textarea>
      </div>

      <div class="form-group">
        <label for="country">Country <span class="required">*</span></label>
        <select id="country" name="country" required>
          <option value="">Select Country</option>
          <option value="USA" <?php echo $user['country'] == 'USA' ? 'selected' : ''; ?>>United States</option>
          <option value="UK" <?php echo $user['country'] == 'UK' ? 'selected' : ''; ?>>United Kingdom</option>
          <option value="Canada" <?php echo $user['country'] == 'Canada' ? 'selected' : ''; ?>>Canada</option>
          <option value="Australia" <?php echo $user['country'] == 'Australia' ? 'selected' : ''; ?>>Australia</option>
          <option value="Germany" <?php echo $user['country'] == 'Germany' ? 'selected' : ''; ?>>Germany</option>
          <option value="France" <?php echo $user['country'] == 'France' ? 'selected' : ''; ?>>France</option>
          <option value="Japan" <?php echo $user['country'] == 'Japan' ? 'selected' : ''; ?>>Japan</option>
        </select>
      </div>

      <div class="form-group">
        <label>Gender <span class="required">*</span></label>
        <div>
          <input type="radio" id="male" name="gender" value="Male" <?php echo $user['gender'] == 'Male' ? 'checked' : ''; ?> required>
          <label for="male" style="display: inline; font-weight: normal;">Male</label>

          <input type="radio" id="female" name="gender" value="Female" <?php echo $user['gender'] == 'Female' ? 'checked' : ''; ?>>
          <label for="female" style="display: inline; font-weight: normal;">Female</label>
        </div>
      </div>

      <div class="form-group">
        <label>Skills <span class="required">*</span></label>
        <div class="skills-group">
          <input type="checkbox" id="php" name="skills[]" value="PHP" <?php echo in_array('PHP', $user_skills) ? 'checked' : ''; ?>>
          <label for="php" style="display: inline; font-weight: normal;">PHP</label><br>

          <input type="checkbox" id="j2se" name="skills[]" value="J2SE" <?php echo in_array('J2SE', $user_skills) ? 'checked' : ''; ?>>
          <label for="j2se" style="display: inline; font-weight: normal;">J2SE</label><br>

          <input type="checkbox" id="mysql" name="skills[]" value="MySQL" <?php echo in_array('MySQL', $user_skills) ? 'checked' : ''; ?>>
          <label for="mysql" style="display: inline; font-weight: normal;">MySQL</label><br>

          <input type="checkbox" id="postgresql" name="skills[]" value="PostgreSQL" <?php echo in_array('PostgreSQL', $user_skills) ? 'checked' : ''; ?>>
          <label for="postgresql" style="display: inline; font-weight: normal;">PostgreSQL</label>
        </div>
      </div>

      <div class="form-group">
        <label for="username">Username <span class="required">*</span></label>
        <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required>
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Leave blank to keep current password">
        <small style="color: #666;">Leave blank to keep current password</small>
      </div>

      <div class="form-group">
        <label for="department">Department</label>
        <input type="text" id="department" name="department" value="OpenSource" readonly>
      </div>

      <div class="form-group">
        <div class="verification-code">Sbf8S3a</div>
        <label for="verification_code">Please insert the code in the below box <span class="required">*</span></label>
        <input type="text" id="verification_code" name="verification_code" value="<?php echo htmlspecialchars($user['verification_code']); ?>" required>
      </div>

      <div class="buttons">
        <input type="submit" value="Update">
        <input type="reset" value="Reset">
        <a href="users.php" style="padding: 10px 20px; background-color: #2196F3; color: white; text-decoration: none; border-radius: 4px;">Cancel</a>
      </div>
    </form>
  </div>


  <script>
    // Check localStorage authentication
    if (localStorage.getItem('isLoggedIn') !== 'true') {
      alert('Please login first');
      window.location.href = 'login.php';
    }
  </script>
</body>

</html>