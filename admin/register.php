<?php
/**
 * Admin Registration - PrimeTech Solutions
 * Access directly at /primetech/admin/register.php (not linked from public site).
 */
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/helpers.php';

if (session_status() === PHP_SESSION_NONE) session_start();

$basePath = getBasePath();

// Already logged in - go to dashboard
if (!empty($_SESSION['admin_id'])) {
    redirect($basePath . '/admin/dashboard.php');
}

$errors  = [];
$success = false;
$input   = ['full_name' => '', 'email' => '', 'phone' => ''];

if (isPost()) {
    verifyCsrf();

    $input['full_name'] = trim($_POST['full_name'] ?? '');
    $input['email']     = trim($_POST['email']     ?? '');
    $input['phone']     = trim($_POST['phone']      ?? '');
    $password           = $_POST['password']         ?? '';
    $confirm            = $_POST['confirm_password'] ?? '';

    // Validation
    if (mb_strlen($input['full_name']) < 3) $errors[] = 'Full name must be at least 3 characters.';
    if (!filter_var($input['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
    if (!preg_match('/^\+?[0-9\s\-]{7,20}$/', $input['phone'])) $errors[] = 'Enter a valid phone number.';
    if (mb_strlen($password) < 8) $errors[] = 'Password must be at least 8 characters.';
    if ($password !== $confirm) $errors[] = 'Passwords do not match.';

    if (empty($errors)) {
        $pdo = getPDO();

        // Check email uniqueness
        $stmt = $pdo->prepare('SELECT id FROM admins WHERE email = ? LIMIT 1');
        $stmt->execute([$input['email']]);
        if ($stmt->fetch()) {
            $errors[] = 'An account with this email already exists.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins  = $pdo->prepare(
                'INSERT INTO admins (full_name, email, phone, password) VALUES (?, ?, ?, ?)'
            );
            $ins->execute([$input['full_name'], $input['email'], $input['phone'], $hash]);
            $success = true;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Register — PrimeTech Solutions</title>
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

    <?php if ($success): ?>
      <div class="alert alert--success" style="margin-bottom:1.5rem;">
        <i class="fas fa-check-circle"></i>
        <div>
          <strong>Account created successfully!</strong><br>
          You can now <a href="<?= $basePath ?>/admin/login.php" style="color:var(--clr-cyan);font-weight:600;text-decoration:underline;">sign in here</a>.
        </div>
      </div>
    <?php else: ?>

      <h1 class="auth-card__title">Create Admin Account</h1>
      <p class="auth-card__sub">Set up your administrator credentials below.</p>

      <?php if ($errors): ?>
        <div class="alert alert--error" style="margin-bottom:1.5rem;flex-direction:column;gap:0.35rem;">
          <?php foreach ($errors as $err): ?>
            <div><i class="fas fa-exclamation-circle"></i> <?= e($err) ?></div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <form method="POST" action="" class="auth-form" autocomplete="off" novalidate>
        <?= csrfField() ?>

        <!-- Full Name -->
        <div class="form-group">
          <label class="form-label" for="full_name">Full Names</label>
          <input
            type="text" id="full_name" name="full_name"
            class="form-control"
            placeholder="e.g. Rugamba Jackson"
            value="<?= e($input['full_name']) ?>"
            required autocomplete="name">
        </div>

        <!-- Email -->
        <div class="form-group">
          <label class="form-label" for="email">Email Address</label>
          <input
            type="email" id="email" name="email"
            class="form-control"
            placeholder="admin@primetechsolutions.rw"
            value="<?= e($input['email']) ?>"
            required autocomplete="email">
        </div>

        <!-- Phone -->
        <div class="form-group">
          <label class="form-label" for="phone">Phone Number</label>
          <input
            type="tel" id="phone" name="phone"
            class="form-control"
            placeholder="+250 7XX XXX XXX"
            value="<?= e($input['phone']) ?>"
            required>
        </div>

        <!-- Password -->
        <div class="form-group">
          <label class="form-label" for="password">Create Password</label>
          <div class="input-wrapper">
            <input
              type="password" id="password" name="password"
              class="form-control"
              placeholder="Minimum 8 characters"
              required autocomplete="new-password">
            <button type="button" class="eye-toggle" aria-label="Toggle password visibility" tabindex="-1">
              <i class="fas fa-eye"></i>
            </button>
          </div>
        </div>

        <!-- Confirm Password -->
        <div class="form-group">
          <label class="form-label" for="confirm_password">Confirm Password</label>
          <div class="input-wrapper">
            <input
              type="password" id="confirm_password" name="confirm_password"
              class="form-control"
              placeholder="Repeat your password"
              required autocomplete="new-password">
            <button type="button" class="eye-toggle" aria-label="Toggle password visibility" tabindex="-1">
              <i class="fas fa-eye"></i>
            </button>
          </div>
        </div>

        <button type="submit" class="btn btn--primary" style="width:100%;justify-content:center;padding-block:0.9rem;">
          <i class="fas fa-user-plus"></i> Create Account
        </button>
      </form>

    <?php endif; ?>

    <p style="margin-top:1.5rem;text-align:center;font-size:var(--fs-sm);color:rgba(23, 149, 240, 0.55);">
      Already have an account?
      <a href="<?= $basePath ?>/admin/login.php" style="color:var(--clr-cyan);font-weight:600;">Sign In</a>
    </p>

  </div>
</div>

<script src="<?= $basePath ?>/assets/js/main.js"></script>
</body>
</html>
