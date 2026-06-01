<?php
declare(strict_types=1);

$pageTitle = $pageTitle ?? "Reset Password - ClinicDesk";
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
  
  <div class="card card-outline card-warning shadow-lg border-0 rounded-lg">
    <div class="card-body login-card-body rounded">
      <p class="login-box-msg text-muted">Create a new secure password for your account.</p>

      <?php
      if (function_exists('render_flash_alerts')) {
          render_flash_alerts('error');
          render_flash_alerts('success');
      } else {
          require_once __DIR__ . '/../partials/alerts.php';
      }
      ?>

      <form action="<?= BASE_URL ?>?page=reset_password" method="post" autocomplete="off" id="resetForm">
        <input type="hidden" name="csrf_token" value="<?= sanitize($csrfToken) ?>">
        
        <div class="input-group mb-3 shadow-sm rounded">
          <input type="password" name="password" id="password" class="form-control border-right-0" placeholder="New Password (min 6 chars)" minlength="6" required autofocus>
          <div class="input-group-append">
            <button type="button" class="btn btn-outline-secondary toggle-password bg-white border-left-0" data-target="password">
                <i class="fas fa-eye-slash"></i>
            </button>
          </div>
        </div>

        <div class="input-group mb-4 shadow-sm rounded">
          <input type="password" name="password_confirm" id="password_confirm" class="form-control border-right-0" placeholder="Confirm New Password" minlength="6" required>
          <div class="input-group-append">
            <button type="button" class="btn btn-outline-secondary toggle-password bg-white border-left-0" data-target="password_confirm">
                <i class="fas fa-eye-slash"></i>
            </button>
          </div>
        </div>

        <div class="row">
          <div class="col-12">
            <button type="submit" class="btn btn-warning btn-block shadow-sm font-weight-bold">
                <i class="fas fa-save mr-2"></i> Save New Password
            </button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const toggleButtons = document.querySelectorAll('.toggle-password');
        toggleButtons.forEach(button => {
            button.addEventListener('click', function() {
                const targetId = this.getAttribute('data-target');
                const inputField = document.getElementById(targetId);
                const icon = this.querySelector('i');
                
                if (inputField.type === 'password') {
                    inputField.type = 'text';
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                } else {
                    inputField.type = 'password';
                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');
                }
            });
        });

        document.getElementById('resetForm').addEventListener('submit', function(e) {
            var pass = document.getElementById('password').value;
            var confirm = document.getElementById('password_confirm').value;
            if (pass !== confirm) {
                e.preventDefault();
                alert('Validation Error: Passwords do not match. Please try again.');
            }
        });
    });
</script>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
