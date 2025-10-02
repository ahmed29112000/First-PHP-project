<?php
include 'config.php';

// Clear session
session_unset();
session_destroy();

// Clear localStorage via JavaScript and redirect
echo '
<!DOCTYPE html>
<html>
<head>
    <script>
        localStorage.removeItem("isLoggedIn");
        localStorage.removeItem("username");
        window.location.href = "login.php";
    </script>
</head>
<body>
    Logging out...
</body>
</html>';
