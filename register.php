<?php
require 'includes/config.php';
if (!empty($_SESSION['user'])) { header('Location: dashboard.php'); exit; }

$errors = [];
$name = $email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';

    if (!csrf_ok()) $errors['form'] = 'Session expired. Please try again.';

    if ($name === '') $errors['name'] = 'Full name is required.';
    elseif (!preg_match("/^[\p{L} .'-]{2,60}$/u", $name)) $errors['name'] = 'Name may only contain letters, spaces, . \' and -.';

    if ($email === '') $errors['email'] = 'Email address is required.';
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Please enter a valid email address.';
    elseif (find_user($email)) $errors['email'] = 'That email is already registered.';

    if ($password === '') $errors['password'] = 'Password is required.';
    elseif (strlen($password) < 8) $errors['password'] = 'Password must be at least 8 characters.';
    elseif (!preg_match('/[A-Za-z]/', $password) || !preg_match('/\d/', $password)) $errors['password'] = 'Password must include a letter and a number.';

    if ($confirm === '') $errors['confirm'] = 'Please confirm your password.';
    elseif ($password !== $confirm) $errors['confirm'] = 'Passwords do not match.';

    if (!$errors) {
        $users = load_users();
        $users[] = [
            'name' => $name,
            'email' => strtolower($email),
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'created' => date('c'),
        ];
        save_users($users);
        $_SESSION['flash'] = 'Account created! Log in to start digging.';
        header('Location: login.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Register | groove</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth register">
<main class="split">
  <section class="panel art-side">
    <div class="brand-block">
      <div class="logo light">groove</div>
      <small class="tag">FOR THE LOVE OF THE RECORD.</small>
      <h2>Good records.<br>Great company.</h2>
      <p>Find your sound. Build your collection.<br>Make yourself at home.</p>
    </div>
    <div class="art small">
      <img class="register-vinyl" src="assets/images/jane-vinyl.png" alt="">
      <div class="register-decorations" aria-hidden="true">
        <svg class="register-star star-1" viewBox="0 0 20 20"><path d="M10 1 C9.1 7.1 7.1 9.1 1 10 C7.1 10.9 9.1 12.9 10 19 C10.9 12.9 12.9 10.9 19 10 C12.9 9.1 10.9 7.1 10 1 Z"/></svg>
        <svg class="register-star star-2" viewBox="0 0 20 20"><path d="M10 1 C9.1 7.1 7.1 9.1 1 10 C7.1 10.9 9.1 12.9 10 19 C10.9 12.9 12.9 10.9 19 10 C12.9 9.1 10.9 7.1 10 1 Z"/></svg>
        <svg class="register-star star-3" viewBox="0 0 20 20"><path d="M10 1 C9.1 7.1 7.1 9.1 1 10 C7.1 10.9 9.1 12.9 10 19 C10.9 12.9 12.9 10.9 19 10 C12.9 9.1 10.9 7.1 10 1 Z"/></svg>
        <svg class="register-star star-4" viewBox="0 0 20 20"><path d="M10 1 C9.1 7.1 7.1 9.1 1 10 C7.1 10.9 9.1 12.9 10 19 C10.9 12.9 12.9 10.9 19 10 C12.9 9.1 10.9 7.1 10 1 Z"/></svg>
        <span class="register-circle circle-1"></span>
        <span class="register-circle circle-2"></span>
        <span class="register-circle circle-3"></span>
        <svg class="register-triangle triangle-1" viewBox="0 0 24 22"><path d="M12 1.5 22.5 20.5H1.5Z"/></svg>
        <svg class="register-triangle triangle-2" viewBox="0 0 24 22"><path d="M12 1.5 22.5 20.5H1.5Z"/></svg>
        <svg class="register-triangle triangle-3" viewBox="0 0 24 22"><path d="M12 1.5 22.5 20.5H1.5Z"/></svg>
      </div>
    </div>
    <p class="foot">A new favorite is always one spin away.</p>
  </section>
  <section class="panel form-side">
    <div class="form-wrap">
      <small class="step">01 / YOUR ACCOUNT</small>
      <h1>Join the groove.</h1>
      <p class="sub">A home for your next favorite record.</p>

      <?php if (!empty($errors['form'])): ?><div class="alert err"><?= e($errors['form']) ?></div><?php endif; ?>

      <form method="post" novalidate data-validate>
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <div class="field">
          <label for="name">Full name</label>
          <input type="text" id="name" name="name" placeholder="Your name" value="<?= e($name) ?>" class="<?= isset($errors['name']) ? 'invalid' : '' ?>">
          <small class="error"><?= e($errors['name'] ?? '') ?></small>
        </div>
        <div class="field">
          <label for="email">Email address</label>
          <input type="email" id="email" name="email" placeholder="you@example.com" value="<?= e($email) ?>" class="<?= isset($errors['email']) ? 'invalid' : '' ?>">
          <small class="error"><?= e($errors['email'] ?? '') ?></small>
        </div>
        <div class="field">
          <label for="password">Password</label>
          <div class="pw">
            <input type="password" id="password" name="password" placeholder="Create a password" class="<?= isset($errors['password']) ? 'invalid' : '' ?>">
            <button type="button" class="eye" aria-label="Show password">&#128065;</button>
          </div>
          <small class="error"><?= e($errors['password'] ?? '') ?></small>
        </div>
        <div class="field">
          <label for="confirm">Confirm password</label>
          <div class="pw">
            <input type="password" id="confirm" name="confirm" placeholder="Re-enter your password" class="<?= isset($errors['confirm']) ? 'invalid' : '' ?>">
            <button type="button" class="eye" aria-label="Show password">&#128065;</button>
          </div>
          <small class="error"><?= e($errors['confirm'] ?? '') ?></small>
          <small class="hint">Use at least 8 characters, with a letter and a number.</small>
        </div>
        <p class="terms">By joining, you agree to our Terms of service and Privacy policy.</p>
        <button type="submit" class="btn">Create account</button>
      </form>
      <p class="switch">Already part of the club? <a href="login.php">Log in</a></p>
    </div>
  </section>
</main>
<script src="assets/js/app.js"></script>
</body>
</html>
