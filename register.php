<?php
$error = '';
require_once 'includes/functions.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    global $conn;
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm'];
    if (!$username || !$email || !$password || !$confirm) {
        $error = 'All fields are required.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        $stmt = $conn->prepare('SELECT id FROM users WHERE username = ? OR email = ?');
        $stmt->bind_param('ss', $username, $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $error = 'Username or email already exists.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $role = isset($_POST['role']) && $_POST['role'] === 'admin' ? 1 : 0;
            $stmt2 = $conn->prepare('INSERT INTO users (username, email, password, is_admin) VALUES (?, ?, ?, ?)');
            $stmt2->bind_param('sssi', $username, $email, $hash, $role);
            $stmt2->execute();
            redirect('login.php');
        }
    }
<?php
require_once 'includes/functions.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    global $conn;
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm'];
    if (!$username || !$email || !$password || !$confirm) {
        $error = 'All fields are required.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        $stmt = $conn->prepare('SELECT id FROM users WHERE username = ? OR email = ?');
        $stmt->bind_param('ss', $username, $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $error = 'Username or email already exists.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $role = isset($_POST['role']) && $_POST['role'] === 'admin' ? 1 : 0;
            $stmt2 = $conn->prepare('INSERT INTO users (username, email, password, is_admin) VALUES (?, ?, ?, ?)');
            $stmt2->bind_param('sssi', $username, $email, $hash, $role);
            $stmt2->execute();
            redirect('login.php');
        }
    }
}
require_once 'includes/header.php';
?>
<h2>Register</h2>
<?php if ($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
<form method="post" class="mb-3" style="max-width:400px;">
  <div class="mb-3">
    <label for="username" class="form-label">Username</label>
    <input type="text" name="username" id="username" class="form-control" required>
  </div>
  <div class="mb-3">
    <label for="email" class="form-label">Email</label>
    <input type="email" name="email" id="email" class="form-control" required>
  </div>
  <div class="mb-3">
    <label for="password" class="form-label">Password</label>
    <input type="password" name="password" id="password" class="form-control" required>
  </div>
  <div class="mb-3">
    <label for="confirm" class="form-label">Confirm Password</label>
    <input type="password" name="confirm" id="confirm" class="form-control" required>
  </div>
  <div class="mb-3">
    <label for="role" class="form-label">Register as</label>
    <select name="role" id="role" class="form-select" required>
      <option value="user">User</option>
      <option value="admin">Admin</option>
    </select>
  </div>
  <button type="submit" class="btn btn-primary">Register</button>
  <a href="login.php" class="btn btn-link">Login</a>
</form>
<?php require_once 'includes/footer.php'; ?> 