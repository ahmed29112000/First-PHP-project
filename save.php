<?php
include 'config.php';

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // Initialize errors array
  $errors = [];

  // Sanitize and validate input data
  $first_name = sanitizeInput($_POST['first_name']);
  $last_name = sanitizeInput($_POST['last_name']);
  $address = sanitizeInput($_POST['address']);
  $country = sanitizeInput($_POST['country']);
  $gender = isset($_POST['gender']) ? sanitizeInput($_POST['gender']) : '';
  $skills = isset($_POST['skills']) ? $_POST['skills'] : [];
  $username = sanitizeInput($_POST['username']);
  $password = $_POST['password'];
  $confirm_password = $_POST['confirm_password'];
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

  if (!validatePassword($password)) {
    $errors[] = "Password should be at least 6 characters long, contain one uppercase letter and one number";
  }

  if ($password !== $confirm_password) {
    $errors[] = "Passwords do not match";
  }

  if ($verification_code !== 'Sbf8S3a') {
    $errors[] = "Verification code is incorrect";
  }

  // Check if username already exists using Database class
  if ($db->usernameExists($username)) {
    $errors[] = "Username already exists";
  }

  // Validate and handle image upload
  $image_filename = null;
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
      $image_filename = uniqid() . '_' . time() . '.' . $file_extension;
      $target_path = 'images/' . $image_filename;

      if (!move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
        $errors[] = "Failed to upload image";
      }
    }
  }

  // If there are errors, display them and stop processing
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
                <h2>Registration Failed</h2>";
    foreach ($errors as $error) {
      echo "<div class='error'>• $error</div>";
    }
    echo "<a href='registration.php' class='back-btn'>Go Back</a>
            </div>
        </body>
        </html>";
    exit();
  }

  // If no errors, proceed with database insertion using Database class
  try {
    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Prepare user data
    $userData = [
      'first_name' => $first_name,
      'last_name' => $last_name,
      'address' => $address,
      'country' => $country,
      'gender' => $gender,
      'username' => $username,
      'password' => $hashed_password,
      'department' => $department,
      'verification_code' => $verification_code,
      'image_filename' => $image_filename
    ];

    // Insert user into database
    $user_id = $db->insert('users', $userData);

    if (!$user_id) {
      throw new Exception("Failed to insert user");
    }

    // Insert skills into user_skills table
    if (!empty($skills)) {
      $db->insertUserSkills($user_id, $skills);
    }

    // Auto-login after registration
    $_SESSION['user_id'] = $user_id;
    $_SESSION['username'] = $username;
    $_SESSION['first_name'] = $first_name;

    // Redirect to users page with JavaScript to set localStorage
    echo '<!DOCTYPE html>
        <html>
        <head>
            <script>
                localStorage.setItem("isLoggedIn", "true");
                localStorage.setItem("username", "' . $username . '");
                window.location.href = "users.php";
            </script>
        </head>
        <body>
            Registration successful. Redirecting to users page...
        </body>
        </html>';
    exit();
  } catch (Exception $e) {
    // Log the error and show user-friendly message
    error_log("Registration error: " . $e->getMessage());
    echo "<!DOCTYPE html>
        <html>
        <head>
            <title>Error</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 50px; }
                .error-container { background: #ffebee; border: 1px solid #f44336; padding: 20px; border-radius: 5px; }
                .back-btn { background: #2196F3; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px; display: inline-block; margin-top: 20px; }
            </style>
        </head>
        <body>
            <div class='error-container'>
                <h2>Registration Failed</h2>
                <div class='error'>An error occurred during registration. Please try again.</div>
                <a href='registration.php' class='back-btn'>Go Back</a>
            </div>
        </body>
        </html>";
    exit();
  }
} else {
  // If someone tries to access this page directly
  header('Location: registration.php');
  exit();
}
