<?php
include 'config.php';

// Check if user is logged in
if (!isLoggedIn()) {
  header('Location: login.php');
  exit();
}

// Read users from database using Database class
$users = [];
try {
  $users = $db->select('users', [], 'id DESC');

  // Get skills for each user
  foreach ($users as &$user) {
    $skills = $db->getUserSkills($user['id']);
    $user['skills'] = !empty($skills) ? implode(', ', $skills) : 'None';
  }
  unset($user);
} catch (Exception $e) {
  error_log("Error fetching users: " . $e->getMessage());
  $error = "Error loading users. Please try again.";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Users List</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      line-height: 1.6;
      margin: 20px;
      background-color: #f5f5f5;
    }

    .container {
      max-width: 1200px;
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

    table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 20px;
    }

    th,
    td {
      padding: 10px;
      text-align: left;
      border-bottom: 1px solid #ddd;
    }

    th {
      background-color: #f2f2f2;
    }

    tr:hover {
      background-color: #f9f9f9;
    }

    .btn {
      padding: 5px 10px;
      border: none;
      border-radius: 4px;
      cursor: pointer;
      text-decoration: none;
      display: inline-block;
      color: white;
      margin: 2px;
    }

    .btn-view {
      background-color: #4CAF50;
    }

    .btn-edit {
      background-color: #2196F3;
    }

    .btn-delete {
      background-color: #f44336;
    }

    .no-users {
      text-align: center;
      color: #777;
      padding: 20px;
    }

    .user-avatar {
      width: 50px;
      height: 50px;
      border-radius: 50%;
      object-fit: cover;
    }

    .default-avatar {
      width: 50px;
      height: 50px;
      border-radius: 50%;
      background-color: #ddd;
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

    .error {
      color: red;
      text-align: center;
      padding: 10px;
      background: #ffebee;
      border-radius: 4px;
      margin-bottom: 20px;
    }
  </style>
</head>

<body>
  <div class="container">
    <div class="header-info">
      Welcome, <?php echo htmlspecialchars($_SESSION['first_name']); ?>!
      <a href="logout.php" class="logout-btn">Logout</a>
    </div>

    <h1>Registered Users</h1>

    <?php if (isset($error)): ?>
      <div class="error"><?php echo $error; ?></div>
    <?php endif; ?>

    <?php if (count($users) > 0): ?>
      <table>
        <thead>
          <tr>
            <th>Image</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Country</th>
            <th>Gender</th>
            <th>Skills</th>
            <th>Username</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($users as $user): ?>
            <tr>
              <td>
                <?php if (!empty($user['image_filename'])): ?>
                  <img src="images/<?php echo htmlspecialchars($user['image_filename']); ?>" alt="User Avatar" class="user-avatar">
                <?php else: ?>
                  <div class="default-avatar">
                    <?php echo strtoupper(substr($user['first_name'], 0, 1) . substr($user['last_name'], 0, 1)); ?>
                  </div>
                <?php endif; ?>
              </td>
              <td><?php echo htmlspecialchars($user['first_name']); ?></td>
              <td><?php echo htmlspecialchars($user['last_name']); ?></td>
              <td><?php echo htmlspecialchars($user['country']); ?></td>
              <td><?php echo htmlspecialchars($user['gender']); ?></td>
              <td><?php echo htmlspecialchars($user['skills']); ?></td>
              <td><?php echo htmlspecialchars($user['username']); ?></td>
              <td>
                <a href="view.php?id=<?php echo $user['id']; ?>" class="btn btn-view">View</a>
                <a href="edit.php?id=<?php echo $user['id']; ?>" class="btn btn-edit">Edit</a>
                <a href="delete.php?id=<?php echo $user['id']; ?>" class="btn btn-delete" onclick="return confirm('Are you sure you want to delete this user?')">Delete</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php else: ?>
      <p class="no-users">No users registered yet.</p>
    <?php endif; ?>

    <div style="text-align: center;">
      <a href="registration.php" style="display: inline-block; padding: 10px 20px; background-color: #4CAF50; color: white; text-decoration: none; border-radius: 4px;">Register New User</a>
    </div>
  </div>

  <script>
    // Set localStorage for authentication persistence
    localStorage.setItem('isLoggedIn', 'true');
    localStorage.setItem('username', '<?php echo $_SESSION['username']; ?>');

    // Check authentication on page load
    document.addEventListener('DOMContentLoaded', function() {
      if (localStorage.getItem('isLoggedIn') !== 'true') {
        alert('Please login first');
        window.location.href = 'login.php';
      }
    });
  </script>
</body>

</html>