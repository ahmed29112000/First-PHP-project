<?php
include 'config.php';

// Redirect if already logged in
if (isLoggedIn()) {
  header('Location: users.php');
  exit();
}

$errors = [];

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = sanitizeInput($_POST['username']);
  $password = $_POST['password'];

  if (empty($username)) {
    $errors[] = "Username is required";
  }

  if (empty($password)) {
    $errors[] = "Password is required";
  }

  if (empty($errors)) {
    // Use Database class to find user
    $user = $db->selectOne('users', ['username' => $username]);

    if ($user && password_verify($password, $user['password'])) {
      // Login successful - set session variables
      $_SESSION['user_id'] = $user['id'];
      $_SESSION['username'] = $user['username'];
      $_SESSION['first_name'] = $user['first_name'];

      // Set localStorage via JavaScript and redirect
      echo '<!DOCTYPE html>
            <html>
            <head>
                <script>
                    localStorage.setItem("isLoggedIn", "true");
                    localStorage.setItem("username", "' . $user['username'] . '");
                    window.location.href = "users.php";
                </script>
            </head>
            <body>
                Login successful. Redirecting...
            </body>
            </html>';
      exit();
    } else {
      $errors[] = "Invalid username or password";
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f5f5f5;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }

    .login-container {
      background: white;
      padding: 40px;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
      width: 100%;
      max-width: 400px;
    }

    h1 {
      text-align: center;
      color: #333;
      margin-bottom: 30px;
    }

    .form-group {
      margin-bottom: 20px;
    }

    label {
      display: block;
      margin-bottom: 5px;
      font-weight: bold;
    }

    input[type="text"],
    input[type="password"] {
      width: 100%;
      padding: 10px;
      border: 1px solid #ddd;
      border-radius: 4px;
      box-sizing: border-box;
    }

    .btn-login {
      width: 100%;
      padding: 10px;
      background-color: #4CAF50;
      color: white;
      border: none;
      border-radius: 4px;
      cursor: pointer;
      font-size: 16px;
    }

    .btn-login:hover {
      background-color: #45a049;
    }

    .error {
      color: red;
      text-align: center;
      margin-bottom: 15px;
      background: #ffebee;
      padding: 10px;
      border-radius: 4px;
      border: 1px solid #f44336;
    }

    .register-link {
      text-align: center;
      margin-top: 20px;
    }
  </style>
</head>

<body>
  <div class="login-container">
    <h1>Login</h1>

    <?php if (!empty($errors)): ?>
      <div class="error">
        <?php foreach ($errors as $error): ?>
          <div><?php echo htmlspecialchars($error); ?></div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <form action="login.php" method="POST" id="loginForm">
      <div class="form-group">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>" required>
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>
      </div>

      <button type="submit" class="btn-login">Login</button>
    </form>

    <div class="register-link">
      <p>Don't have an account? <a href="registration.php">Register here</a></p>
    </div>
  </div>

  <script>
    // Check if user is already logged in (via localStorage)
    document.addEventListener('DOMContentLoaded', function() {
      if (localStorage.getItem('isLoggedIn') === 'true') {
        window.location.href = 'users.php';
      }
    });

    // Handle form submission
    document.getElementById('loginForm').addEventListener('submit', function(e) {
      // Client-side validation
      const username = document.getElementById('username').value.trim();
      const password = document.getElementById('password').value;

      if (!username || !password) {
        e.preventDefault();
        alert('Please fill in all fields');
        return false;
      }

      // Set localStorage on successful form submission
      localStorage.setItem('isLoggedIn', 'true');
      localStorage.setItem('username', username);
      return true;
    });
  </script>
</body>

</html>