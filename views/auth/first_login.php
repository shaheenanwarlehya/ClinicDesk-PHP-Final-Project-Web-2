<?php

declare(strict_types=1);

require_once __DIR__ . '/../partials/header.php';
?>

<div class="login-page bg-light" style="min-height: 100vh;">
    <div class="login-box" style="width: 450px;">
        <div class="login-logo font-weight-bold text-primary">
            <i class="fas fa-shield-alt mr-1"></i><b>Clinic</b>Desk
        </div>

        <div class="card card-outline card-primary shadow">
            <div class="card-header text-center">
                <h4 class="m-0 text-dark">Action Required</h4>
            </div>
            <div class="card-body login-card-body">
                <p class="login-box-msg text-danger font-weight-bold">
                    <i class="fas fa-exclamation-triangle mr-1"></i> You must secure your account by changing the temporary password before proceeding.
                </p>

                <?php if (function_exists('render_flash_alerts')) {
                    render_flash_alerts('error');
                    render_flash_alerts('success');
                } else {
                    require_once __DIR__ . '/../partials/alerts.php';
                } ?>

                <form action="<?= BASE_URL ?>?page=first_login" method="post" autocomplete="off">
                    <input type="hidden" name="csrf_token" value="<?= CSRF::generateToken() ?>">

                    <div class="input-group mb-3">
                        <input type="password" name="current_password" class="form-control" placeholder="Current Temporary Password" required>
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-unlock"></span>
                            </div>
                        </div>
                    </div>

                    <div class="input-group mb-3">
                        <input type="password" name="new_password" class="form-control" placeholder="New Password (Min 8 chars, Letters+Numbers)" required pattern="(?=.*[a-zA-Z])(?=.*[0-9]).{8,}">
                        <div class="input-group-append">
                            <div class="input-group-text text-success">
                                <span class="fas fa-lock"></span>
                            </div>
                        </div>
                    </div>

                    <div class="input-group mb-4">
                        <input type="password" name="confirm_password" class="form-control" placeholder="Confirm New Password" required>
                        <div class="input-group-append">
                            <div class="input-group-text text-success">
                                <span class="fas fa-lock"></span>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary btn-block font-weight-bold shadow-sm">
                                <i class="fas fa-save mr-1"></i> Secure Account & Continue
                            </button>
                        </div>
                    </div>
                </form>

                <div class="mt-4 text-center">
                    <form action="<?= BASE_URL ?>?page=login&action=logout" method="POST" class="d-inline">
                        <input type="hidden" name="csrf_token" value="<?= CSRF::generateToken() ?>">
                        <button type="submit" class="btn btn-link text-muted p-0"><i class="fas fa-sign-out-alt mr-1"></i> Abort and Logout</button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>