<?php
/**
 * Admin Login - PrimeTech Solutions
 * Access directly at /primetech/admin/login.php (not linked from public site).
 */
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/helpers.php';

if (session_status() === PHP_SESSION_NONE) session_start();

$basePath = getBasePath();

// Already logged in
if (!empty($_SESSION['admin_id'])) {
    redirect($basePath . '/admin/dashboard.php');
}

$error = '';
$email = '';

if (isPost()) {
    verifyCsrf();

    $email    = trim($_POST['email']    ?? '');
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        $error = 'Please enter your email and password.';
    } else {
        $pdo  = getPDO();
        $stmt = $pdo->prepare('SELECT id, full_name, password FROM admins WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id']   = $admin['id'];
            $_SESSION['admin_name'] = $admin['full_name'];
            redirect($basePath . '/admin/dashboard.php');
        } else {
            $error = 'Invalid email or password. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login — PrimeTech Solutions</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="<?= $basePath ?>/assets/css/custom.css">
</head>
<body>

<div class="auth-page">
  <div class="auth-card">

    <!-- Logo -->
    <div class="auth-card__logo">
      <img src="<?= $basePath ?>/assets/images/image_1.png" alt="PrimeTech Solutions"
           class="auth-card__logo-img"
           onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
      <div style="display:none;align-items:center;gap:var(--space-3);">
        <div class="auth-card__logo-mark">PTS</div>
      </div>
      <div>
        <div class="auth-card__logo-name">PrimeTech Solutions</div>
        <div class="auth-card__logo-sub">Admin Panel</div>
      </div>
    </div>

    <h1 class="auth-card__title">Welcome Back Mr. Admin</h1>
    <p class="auth-card__sub">Sign in to manage your website.</p>

    <?php if ($error): ?>
      <div class="alert alert--error" style="margin-bottom:1.5rem;">
        <i class="fas fa-exclamation-circle"></i>
        <?= e($error) ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="" class="auth-form" autocomplete="off" novalidate>
      <?= csrfField() ?>

      <!-- Email -->
      <div class="form-group">
        <label class="form-label" for="email">Email Address</label>
        <input
          type="email" id="email" name="email"
          class="form-control"
          placeholder="admin@primetechsolutions.rw"
          value="<?= e($email) ?>"
          required autocomplete="username">
      </div>

      <!-- Password -->
      <div class="form-group">
        <label class="form-label" for="password">Password</label>
        <div class="input-wrapper">
          <input
            type="password" id="password" name="password"
            class="form-control"
            placeholder="Enter your password"
            required autocomplete="current-password">
          <button type="button" class="eye-toggle" aria-label="Toggle password visibility" tabindex="-1">
            <i class="fas fa-eye"></i>
          </button>
        </div>
      </div>

      <button type="submit" class="btn btn--primary" style="width:100%;justify-content:center;padding-block:0.9rem;">
        <i class="fas fa-sign-in-alt"></i> Sign In
      </button>
    </form>

    <p style="margin-top:2rem;text-align:center;font-size:var(--fs-xs);color:rgba(186,212,230,0.45);">
      This panel is for authorised administrators only.
    </p>

  </div>
</div>

<script src="<?= $basePath ?>/assets/js/main.js"></script>
</body>
</html>
