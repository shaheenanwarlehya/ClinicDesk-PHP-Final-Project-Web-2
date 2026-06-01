<?php
declare(strict_types=1);

$pageTitle = $pageTitle ?? "Forgot Password - ClinicDesk";
$csrfToken = $csrfToken ?? '';
$bodyClass = 'hold-transition login-page bg-light';
$useWrapper = false;
require_once __DIR__ . '/../partials/header.php';
?>
<div class="login-box" style="width: 400px;">
  <div class="login-logo mb-4">
    <a href="<?= BASE_URL ?>" class="text-primary font-weight-bold">
        <i class="fas fa-clinic-medical mr-2"></i><b>Clinic</b>Desk
    </a>
  </div>
  
  <div class="card card-outline card-primary shadow-lg border-0 rounded-lg">
    <div class="card-body login-card-body rounded">
      <p class="login-box-msg text-muted">Forgot your password? Enter your registered email or phone number to receive a 6-digit reset code.</p>

      <?php
      if (function_exists('render_flash_alerts')) {
          render_flash_alerts('error');
          render_flash_alerts('success');
      } else {
          require_once __DIR__ . '/../partials/alerts.php';
      }
      ?>

      <form action="<?= BASE_URL ?>?page=forgot_password" method="post" autocomplete="off">
        <input type="hidden" name="csrf_token" value="<?= sanitize($csrfToken) ?>">
        
        <div class="input-group mb-3 shadow-sm rounded">
          <input type="text" name="identifier" class="form-control border-right-0" placeholder="Email or Phone Number" required autofocus>
          <div class="input-group-append">
            <div class="input-group-text bg-white text-muted border-left-0">
              <span class="fas fa-user"></span>
            </div>
          </div>
        </div>

        <div class="row mt-4">
          <div class="col-12">
            <button type="submit" class="btn btn-primary btn-block shadow-sm font-weight-bold">
                <i class="fas fa-paper-plane mr-2"></i> Request Reset Code
            </button>
          </div>
        </div>
      </form>

      <p class="mt-4 mb-1 text-center">
        <a href="<?= BASE_URL ?>?page=login" class="text-secondary"><i class="fas fa-arrow-left mr-1"></i> Back to Login</a>
      </p>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../partials/footer.php'; ?>
