<?php
include 'config.php';
checkAuth(); // Check if user is logged in

// Check if user ID is provided
if (!isset($_GET['id'])) {
  header('Location: users.php');
  exit();
}

$user_id = intval($_GET['id']);

try {
  // Get user data using Database class
  $user = $db->selectOne('users', ['id' => $user_id]);

  if (!$user) {
    header('Location: users.php');
    exit();
  }

  // Get user skills using Database class
  $skills = $db->getUserSkills($user_id);
  $user['skills'] = !empty($skills) ? implode(', ', $skills) : 'None';
} catch (Exception $e) {
  die("Error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>User Details</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      line-height: 1.6;
      margin: 20px;
      background-color: #f5f5f5;
    }

    .container {
      max-width: 800px;
      margin: 0 auto;
      background: white;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    h1 {
      text-align: center;
      color: #333;
      margin-bottom: 20px;
    }

    .user-details {
      margin-bottom: 20px;
    }

    .detail-row {
      display: flex;
      margin-bottom: 10px;
      border-bottom: 1px solid #eee;
      padding-bottom: 10px;
    }

    .detail-label {
      font-weight: bold;
      width: 150px;
    }

    .detail-value {
      flex: 1;
    }

    .btn {
      padding: 8px 16px;
      border: none;
      border-radius: 4px;
      cursor: pointer;
      text-decoration: none;
      display: inline-block;
      color: white;
    }

    .btn-back {
      background-color: #2196F3;
    }

    .user-image {
      max-width: 200px;
      max-height: 200px;
      border-radius: 8px;
    }

    .default-image {
      width: 200px;
      height: 200px;
      background-color: #ddd;
      border-radius: 8px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #666;
      font-weight: bold;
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

    <h1>User Details</h1>

    <div class="user-details">
      <div class="detail-row">
        <div class="detail-label">Profile Image:</div>
        <div class="detail-value">
          <?php if (!empty($user['image_filename'])): ?>
            <img src="images/<?php echo htmlspecialchars($user['image_filename']); ?>" alt="User Image" class="user-image">
          <?php else: ?>
            <div class="default-image">
              No Image
            </div>
          <?php endif; ?>
        </div>
      </div>
      <div class="detail-row">
        <div class="detail-label">First Name:</div>
        <div class="detail-value"><?php echo htmlspecialchars($user['first_name']); ?></div>
      </div>
      <div class="detail-row">
        <div class="detail-label">Last Name:</div>
        <div class="detail-value"><?php echo htmlspecialchars($user['last_name']); ?></div>
      </div>
      <div class="detail-row">
        <div class="detail-label">Address:</div>
        <div class="detail-value"><?php echo htmlspecialchars($user['address']); ?></div>
      </div>
      <div class="detail-row">
        <div class="detail-label">Country:</div>
        <div class="detail-value"><?php echo htmlspecialchars($user['country']); ?></div>
      </div>
      <div class="detail-row">
        <div class="detail-label">Gender:</div>
        <div class="detail-value"><?php echo htmlspecialchars($user['gender']); ?></div>
      </div>
      <div class="detail-row">
        <div class="detail-label">Skills:</div>
        <div class="detail-value"><?php echo htmlspecialchars($user['skills']); ?></div>
      </div>
      <div class="detail-row">
        <div class="detail-label">Username:</div>
        <div class="detail-value"><?php echo htmlspecialchars($user['username']); ?></div>
      </div>
      <div class="detail-row">
        <div class="detail-label">Department:</div>
        <div class="detail-value"><?php echo htmlspecialchars($user['department']); ?></div>
      </div>
      <div class="detail-row">
        <div class="detail-label">Verification Code:</div>
        <div class="detail-value"><?php echo htmlspecialchars($user['verification_code']); ?></div>
      </div>
    </div>

    <div style="text-align: center;">
      <a href="users.php" class="btn btn-back">Back to Users List</a>
    </div>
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