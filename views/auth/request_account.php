<?php

declare(strict_types=1);

require_once __DIR__ . '/../../core/Auth.php';
require_once __DIR__ . '/../../core/CSRF.php';

if (Auth::check()) {
  redirect(BASE_URL . '?page=dashboard');
}

$bodyClass = 'hold-transition login-page bg-light';
$useWrapper = false;
require_once __DIR__ . '/../partials/header.php';
?>

<div class="login-box" style="width: 440px;">

  <div class="login-logo mb-3">
    <a href="<?= BASE_URL ?>">
      <i class="fas fa-clinic-medical text-success mr-2"></i><b>Clinic</b>Desk
    </a>
  </div>

  <div class="card card-outline card-success shadow-lg border-0">
    <div class="card-body login-card-body rounded-bottom p-4">

      <p class="login-box-msg font-weight-bold text-secondary">
        <i class="fas fa-user-plus text-success mr-1"></i> Request a Patient Account
      </p>
      <p class="text-muted small text-center mb-3">Fill in the form below. An administrator will review your request.</p>

      <?php
      if (function_exists('render_flash_alerts')) {
        render_flash_alerts('error');
        render_flash_alerts('success');
        render_flash_alerts('warning');
      } else {
        require_once __DIR__ . '/../partials/alerts.php';
      }
      ?>

      <form method="POST" action="<?= BASE_URL ?>?page=request_account">
        <input type="hidden" name="csrf_token" value="<?= CSRF::generateToken() ?>">

        <div class="input-group mb-3 shadow-sm">
          <input type="text"
            name="name"
            class="form-control"
            placeholder="Full Name"
            value="<?= sanitize($_POST['name'] ?? '') ?>"
            required>
          <div class="input-group-append">
            <div class="input-group-text bg-white border-left-0">
              <span class="fas fa-user text-muted"></span>
            </div>
          </div>
        </div>

        <div class="input-group mb-3 shadow-sm">
          <input type="email"
            name="email"
            class="form-control"
            placeholder="Email Address"
            value="<?= sanitize($_POST['email'] ?? '') ?>"
            required>
          <div class="input-group-append">
            <div class="input-group-text bg-white border-left-0">
              <span class="fas fa-envelope text-muted"></span>
            </div>
          </div>
        </div>

        <div class="input-group mb-3 shadow-sm">
          <input type="tel"
            name="phone"
            class="form-control"
            placeholder="Phone Number"
            value="<?= sanitize($_POST['phone'] ?? '') ?>"
            required>
          <div class="input-group-append">
            <div class="input-group-text bg-white border-left-0">
              <span class="fas fa-phone text-muted"></span>
            </div>
          </div>
        </div>

        <div class="form-group mb-3">
          <textarea name="reason"
            class="form-control shadow-sm"
            rows="3"
            placeholder="Brief reason for requesting an account (e.g. new patient, referred by Dr. Smith)"
            required><?= sanitize($_POST['reason'] ?? '') ?></textarea>
        </div>

        <div class="row mt-4">
          <div class="col-12">
            <button type="submit" class="btn btn-success btn-block btn-flat font-weight-bold shadow-sm">
              <i class="fas fa-paper-plane mr-2"></i> Submit Registration Request
            </button>
          </div>
        </div>
      </form>

      <div class="text-center mt-4 border-top pt-3">
        <p class="text-muted small mb-1">Already have an account?</p>
        <a href="<?= BASE_URL ?>?page=login" class="btn btn-block btn-outline-primary btn-sm shadow-sm">
          <i class="fas fa-sign-in-alt mr-1"></i> Back to Login
        </a>
      </div>

    </div>
  </div>

  <div class="text-center mt-3 text-muted text-xs">
    <strong>Copyright &copy; 2026 <a href="#">ClinicDesk Ecosystem</a>.</strong> All rights reserved.
  </div>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>