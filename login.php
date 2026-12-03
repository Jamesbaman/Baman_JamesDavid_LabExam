<?php
require 'includes/config.php';
if (!empty($_SESSION['user'])) { header('Location: dashboard.php'); exit; }

$errors = [];
$email = '';
$success = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $success = '';

    if (!csrf_ok()) $errors['form'] = 'Session expired. Please try again.';
    if ($email === '') $errors['email'] = 'Email address is required.';
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Please enter a valid email address.';
    if ($password === '') $errors['password'] = 'Password is required.';

    if (!$errors) {
        $user = find_user($email);
        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user'] = ['name' => $user['name'], 'email' => $user['email']];
            header('Location: dashboard.php');
            exit;
        }
        $errors['form'] = 'Incorrect email or password.';
    }
}
$page = 'login';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login | groove</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth login">
<main class="split">
  <section class="panel form-side">
    <div class="form-wrap">
      <div class="logo">groove</div>
      <span class="bar"></span>
      <h1>Welcome!</h1>
      <p class="sub">Groove to your next jam at record low prices. ;)</p>

      <?php if ($success): ?><div class="alert ok"><?= e($success) ?></div><?php endif; ?>
      <?php if (!empty($errors['form'])): ?><div class="alert err"><?= e($errors['form']) ?></div><?php endif; ?>

      <form method="post" novalidate data-validate>
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <div class="field">
          <label for="email">Email address:</label>
          <input type="email" id="email" name="email" placeholder="you@example.com" value="<?= e($email) ?>" class="<?= isset($errors['email']) ? 'invalid' : '' ?>">
          <small class="error"><?= e($errors['email'] ?? '') ?></small>
        </div>
        <div class="field">
          <label for="password">Password:</label>
          <div class="pw">
            <input type="password" id="password" name="password" placeholder="Enter your password" class="<?= isset($errors['password']) ? 'invalid' : '' ?>">
            <button type="button" class="eye" aria-label="Show password">&#128065;</button>
          </div>
          <small class="error"><?= e($errors['password'] ?? '') ?></small>
        </div>
        <a class="forgot" href="#">Forgot password?</a>
        <button type="submit" class="btn">Login</button>
      </form>
      <p class="switch">New to the club? <a href="register.php">Create an account</a></p>
    </div>
  </section>
  <section class="panel art-side">
    <div class="art">
      <img class="record-blue" src="assets/images/oral-blue-vinyl.png" alt="">
      <img class="album" src="assets/images/fiona-apple-vinyl.png" alt="">
      <div class="purple-record"><img src="assets/images/guts-purple-vinyl.png" alt=""></div>
      <span class="spark star-1" aria-hidden="true">&#10022;</span>
      <span class="spark star-2" aria-hidden="true">&#10022;</span>
      <span class="spark star-3" aria-hidden="true">&#10022;</span>
      <span class="spark star-4" aria-hidden="true">&#10022;</span>
      <span class="spark star-5" aria-hidden="true">&#10022;</span>
      <span class="spark star-6" aria-hidden="true">&#10022;</span>
      <span class="spark star-7" aria-hidden="true">&#10022;</span>
      <span class="spark star-8" aria-hidden="true">&#10022;</span>
      <span class="spark star-9" aria-hidden="true">&#10022;</span>
      <span class="spark star-10" aria-hidden="true">&#10022;</span>
      <span class="spark star-11" aria-hidden="true">&#10022;</span>
      <span class="spark star-12" aria-hidden="true">&#10022;</span>
      <span class="spark star-13" aria-hidden="true">&#10022;</span>
      <span class="orbit circle-1" aria-hidden="true"></span>
      <span class="orbit circle-2" aria-hidden="true"></span>
      <span class="orbit circle-3" aria-hidden="true"></span>
      <span class="orbit circle-4" aria-hidden="true"></span>
      <span class="orbit circle-5" aria-hidden="true"></span>
      <span class="orbit circle-6" aria-hidden="true"></span>
      <span class="orbit circle-7" aria-hidden="true"></span>
      <span class="orbit circle-8" aria-hidden="true"></span>
      <span class="orbit circle-9" aria-hidden="true"></span>
      <span class="orbit circle-10" aria-hidden="true"></span>
      <span class="orbit circle-11" aria-hidden="true"></span>
    </div>
  </section>
</main>
<script src="assets/js/app.js"></script>
</body>
</html>
