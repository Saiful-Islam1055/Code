<?php
include "includes/header.php";
if (session_status() === PHP_SESSION_NONE) { session_start(); }

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim($_POST['username'] ?? '');
  $password = $_POST['password'] ?? '';
  if ($username !== '' && $password !== '') {
    $_SESSION['user'] = ['username'=>$username, 'first_name'=>$username];
    $msg = 'Logged in.';
  } else {
    $msg = 'Please enter username and password.';
  }
}
?>

<h2>Login</h2>

<?php if ($msg): ?>
  <p class="card" style="background:#e6ffef;border-color:#c7f3d4;"><?php echo htmlspecialchars($msg); ?></p>
<?php endif; ?>

<div class="card auth-card">
  <form method="post" novalidate>
    <div class="form-group">
      <label for="u">Username</label>
      <input id="u" name="username" type="text" required>
    </div>

    <div class="form-group">
      <label for="p">Password</label>
      <input id="p" name="password" type="password" required>
    </div>

    <button type="submit">Login</button>
  </form>
</div>

<?php include "includes/footer.php"; ?>
