<?php
declare(strict_types=1);

$pageTitle = $pageTitle ?? "Verify Reset Code - ClinicDesk";
$csrfToken = $csrfToken ?? '';
$identifier = $identifier ?? '';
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
  
  <div class="card card-outline card-success shadow-lg border-0 rounded-lg">
    <div class="card-body login-card-body rounded">
      <p class="login-box-msg text-muted">A 6-digit verification code has been sent to your account. Enter it below to proceed.</p>

      <?php
      if (function_exists('render_flash_alerts')) {
          render_flash_alerts('error');
          render_flash_alerts('success');
          render_flash_alerts('info');
      } else {
          require_once __DIR__ . '/../partials/alerts.php';
      }
      ?>

      <form action="<?= BASE_URL ?>?page=verify_code" method="post" autocomplete="off">
        <input type="hidden" name="csrf_token" value="<?= sanitize($csrfToken) ?>">
        <input type="hidden" name="identifier" value="<?= sanitize($identifier) ?>">
        
        <div class="input-group mb-3 shadow-sm rounded">
          <input type="text" name="code" class="form-control text-center font-weight-bold border-right-0" placeholder="000000" maxlength="6" pattern="\d{6}" required autofocus style="letter-spacing: 5px; font-size: 1.2rem;">
          <div class="input-group-append">
            <div class="input-group-text bg-white text-muted border-left-0">
              <span class="fas fa-key"></span>
            </div>
          </div>
        </div>

        <div class="row mt-4">
          <div class="col-12">
            <button type="submit" class="btn btn-success btn-block shadow-sm font-weight-bold">
                <i class="fas fa-check-circle mr-2"></i> Verify Code
            </button>
          </div>
        </div>
      </form>

      <p class="mt-4 mb-1 text-center">
        <a href="<?= BASE_URL ?>?page=forgot_password" class="text-secondary">Didn't receive a code? Try again.</a>
      </p>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../partials/footer.php'; ?>
