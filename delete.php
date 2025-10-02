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
  // Get user image filename before deletion using Database class
  $user = $db->selectOne('users', ['id' => $user_id]);

  // Delete user using Database class (skills will be automatically deleted due to ON DELETE CASCADE)
  $db->delete('users', ['id' => $user_id]);

  // Delete user image if it exists
  if ($user && !empty($user['image_filename']) && file_exists('images/' . $user['image_filename'])) {
    unlink('images/' . $user['image_filename']);
  }
} catch (Exception $e) {
  die("Error: " . $e->getMessage());
}

// Redirect back to users page
header('Location: users.php');
exit();
