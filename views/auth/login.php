<?php

declare(strict_types=1);

require_once __DIR__ . '/../../core/Auth.php';

if (Auth::check()) {
  if (function_exists('redirect')) {
    redirect(BASE_URL . '?page=dashboard');
  }
  header('Location: ' . BASE_URL . '?page=dashboard');
  exit;
}

$bodyClass = 'hold-transition login-page bg-light';
$useWrapper = false;
require_once __DIR__ . '/../partials/header.php';
?>

<div class="login-box">

  <div class="login-logo mb-3">
    <a href="<?= BASE_URL ?>">
      <i class="fas fa-clinic-medical text-primary mr-2"></i><b>Clinic</b>Desk
    </a>
  </div>

  <div class="card card-outline card-primary shadow-lg border-0">
    <div class="card-body login-card-body rounded-bottom p-4">

      <p class="login-box-msg font-weight-bold text-secondary">Sign in to start your secure clinical session</p>

      <?php
      if (function_exists('render_flash_alerts')) {
        render_flash_alerts('error');
        render_flash_alerts('success');
        render_flash_alerts('warning');
      } else {
        require_once __DIR__ . '/../partials/alerts.php';
      }
      ?>

      <form method="POST" action="<?= BASE_URL ?>?page=login">
        <input type="hidden" name="csrf_token" value="<?= CSRF::generateToken() ?>">

        <div class="input-group mb-3 shadow-sm rounded">
          <input type="text"
            name="identifier"
            class="form-control"
            placeholder="Enter your registered email or phone"
            autocomplete="username"
            required>
          <div class="input-group-append">
            <div class="input-group-text bg-white border-left-0">
              <span class="fas fa-user text-muted"></span>
            </div>
          </div>
        </div>

        <div class="input-group mb-3 shadow-sm rounded">
          <input type="password"
            name="password"
            id="passwordField"
            class="form-control"
            placeholder="Enter password"
            autocomplete="current-password"
            required>
          <div class="input-group-append">
            <button type="button" class="input-group-text bg-white border-left-0 text-muted" onclick="togglePasswordVisibility()" style="cursor: pointer; border: 1px solid #ced4da;">
              <span class="fas fa-eye-slash" id="togglePasswordIcon"></span>
            </button>
          </div>
        </div>

        <div class="row mt-4">
          <div class="col-12">
            <button type="submit" class="btn btn-primary btn-block btn-flat font-weight-bold shadow-sm rounded">
              <i class="fas fa-sign-in-alt mr-2"></i> Authenticate & Sign In
            </button>
          </div>
        </div>
      </form>

      <p class="mb-1 mt-3 text-center">
        <a href="<?= BASE_URL ?>?page=forgot_password" class="text-secondary"><i class="fas fa-lock mr-1"></i> Forgot my password</a>
      </p>

      <div class="social-auth-links text-center mt-4 border-top pt-3">
        <p class="text-muted small mb-1">New Patient to ClinicDesk?</p>
        <a href="<?= BASE_URL ?>?page=request_account" class="btn btn-block btn-outline-success btn-sm rounded shadow-sm">
          <i class="fas fa-user-plus mr-1"></i> Request a New Patient Account
        </a>
      </div>

    </div>
  </div>

  <div class="text-center mt-3 text-muted text-xs">
    <strong>Copyright &copy; 2026 <a href="#">ClinicDesk Ecosystem</a>.</strong> All rights reserved.
  </div>
</div>

<script>
  function togglePasswordVisibility() {
    const passwordField = document.getElementById('passwordField');
    const togglePasswordIcon = document.getElementById('togglePasswordIcon');

    if (passwordField.type === 'password') {
      passwordField.type = 'text';
      togglePasswordIcon.classList.remove('fa-eye-slash');
      togglePasswordIcon.classList.add('fa-eye');
    } else {
      passwordField.type = 'password';
      togglePasswordIcon.classList.remove('fa-eye');
      togglePasswordIcon.classList.add('fa-eye-slash');
    }
  }
</script>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>