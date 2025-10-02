<?php
// Start session only if not already started
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}



class Database
{


  private $host = 'localhost';
  private $dbname = 'user_management';
  private $username = 'ahmed';
  private $password = 'ahmed';
  private $pdo;
  private $error;

  public function __construct()
  {
    try {
      $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset=utf8";
      $this->pdo = new PDO($dsn, $this->username, $this->password);
      $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
      $this->error = "Database connection failed: " . $e->getMessage();
      error_log($this->error);
    }
  }


  public function getPdo()
  {
    return $this->pdo;
  }


  public function hasError()
  {
    return $this->error !== null;
  }


  public function getError()
  {
    return $this->error;
  }

  public function insert($table, $data)
  {
    try {
      $columns = implode(', ', array_keys($data));
      $placeholders = ':' . implode(', :', array_keys($data));

      $sql = "INSERT INTO $table ($columns) VALUES ($placeholders)";
      $stmt = $this->pdo->prepare($sql);

      $stmt->execute($data);
      return $this->pdo->lastInsertId();
    } catch (PDOException $e) {
      error_log("Insert error: " . $e->getMessage());
      return false;
    }
  }


  public function select($table, $conditions = [], $order = '', $limit = '')
  {
    try {
      $sql = "SELECT * FROM $table";

      if (!empty($conditions)) {
        $whereClause = [];
        foreach ($conditions as $column => $value) {
          $whereClause[] = "$column = :$column";
        }
        $sql .= " WHERE " . implode(' AND ', $whereClause);
      }

      if (!empty($order)) {
        $sql .= " ORDER BY $order";
      }

      if (!empty($limit)) {
        $sql .= " LIMIT $limit";
      }

      $stmt = $this->pdo->prepare($sql);
      $stmt->execute($conditions);

      return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
      error_log("Select error: " . $e->getMessage());
      return [];
    }
  }


  public function selectOne($table, $conditions = [])
  {
    $results = $this->select($table, $conditions, '', '1');
    return !empty($results) ? $results[0] : null;
  }

  
  public function update($table, $data, $conditions)
  {
    try {
      $setClause = [];
      foreach ($data as $column => $value) {
        $setClause[] = "$column = :$column";
      }

      $whereClause = [];
      foreach ($conditions as $column => $value) {
        $whereClause[] = "$column = :where_$column";
        $conditions["where_$column"] = $value;
        unset($conditions[$column]);
      }

      $sql = "UPDATE $table SET " . implode(', ', $setClause) .
        " WHERE " . implode(' AND ', $whereClause);

      $stmt = $this->pdo->prepare($sql);

      $params = array_merge($data, $conditions);
      return $stmt->execute($params);
    } catch (PDOException $e) {
      error_log("Update error: " . $e->getMessage());
      return false;
    }
  }

  public function delete($table, $conditions)
  {
    try {
      $whereClause = [];
      foreach ($conditions as $column => $value) {
        $whereClause[] = "$column = :$column";
      }

      $sql = "DELETE FROM $table WHERE " . implode(' AND ', $whereClause);
      $stmt = $this->pdo->prepare($sql);

      return $stmt->execute($conditions);
    } catch (PDOException $e) {
      error_log("Delete error: " . $e->getMessage());
      return false;
    }
  }


  public function query($sql, $params = [])
  {
    try {
      $stmt = $this->pdo->prepare($sql);
      $stmt->execute($params);
      return $stmt;
    } catch (PDOException $e) {
      error_log("Query error: " . $e->getMessage());
      return false;
    }
  }

  public function usernameExists($username, $excludeId = null)
  {
    $conditions = ['username' => $username];
    if ($excludeId) {
      $user = $this->selectOne('users', $conditions);
      return $user && $user['id'] != $excludeId;
    }
    return $this->selectOne('users', $conditions) !== null;
  }

  public function getUserSkills($userId)
  {
    $skills = $this->select('user_skills', ['user_id' => $userId]);
    return array_column($skills, 'skill');
  }

  public function insertUserSkills($userId, $skills)
  {
    foreach ($skills as $skill) {
      $this->insert('user_skills', [
        'user_id' => $userId,
        'skill' => $skill
      ]);
    }
  }


  public function deleteUserSkills($userId)
  {
    return $this->delete('user_skills', ['user_id' => $userId]);
  }
}

try {
  $db = new Database();
  if ($db->hasError()) {
    die("Database connection error: " . $db->getError());
  }
} catch (Exception $e) {
  die("Database initialization failed: " . $e->getMessage());
}

function validateName($name)
{
  return preg_match('/^[a-zA-Z\s]{2,50}$/', $name);
}

function validateAddress($address)
{
  return strlen(trim($address)) >= 10 && strlen(trim($address)) <= 255;
}

function validateUsername($username)
{
  return preg_match('/^[a-zA-Z0-9_]{3,20}$/', $username);
}

function validatePassword($password)
{
  return strlen($password) >= 6 && preg_match('/[A-Z]/', $password) && preg_match('/[0-9]/', $password);
}

function validateImage($file)
{
  if ($file['error'] === UPLOAD_ERR_NO_FILE) {
    return true;
  }

  $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
  $max_size = 2 * 1024 * 1024; 

  if ($file['error'] !== UPLOAD_ERR_OK) {
    return false;
  }

  if (!in_array($file['type'], $allowed_types)) {
    return false;
  }

  if ($file['size'] > $max_size) {
    return false;
  }

  return true;
}

function sanitizeInput($data)
{
  $data = trim($data);
  $data = stripslashes($data);
  $data = htmlspecialchars($data);
  return $data;
}

function checkAuth()
{
  if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
  }
}

function isLoggedIn()
{
  return isset($_SESSION['user_id']);
}
