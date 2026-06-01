<?php

declare(strict_types=1);

require_once __DIR__ . '/../../core/Auth.php';
Auth::requireRole('admin');

$pageTitle = $pageTitle ?? "Change User Password";

$user = $user ?? [];
require_once __DIR__ . '/../partials/header.php';
require_once __DIR__ . '/../partials/navbar.php';
require_once __DIR__ . '/../partials/sidebar.php';
?>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0"><i class="fas fa-key text-warning mr-2"></i> <?= sanitize($pageTitle) ?></h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?= BASE_URL ?>?page=dashboard">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?= BASE_URL ?>?page=users">Users</a></li>
                        <li class="breadcrumb-item active">Change Password</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">

            <?php
            if (function_exists('render_flash_alerts')) {
                render_flash_alerts('error');
                render_flash_alerts('success');
                render_flash_alerts('warning');
                render_flash_alerts('info');
            } else {
                require_once __DIR__ . '/../partials/alerts.php';
            }
            ?>

            <div class="row">
                <div class="col-md-6 mx-auto">
                    <div class="card card-outline card-warning shadow-sm">
                        <div class="card-header">
                            <h3 class="card-title font-weight-bold">
                                <i class="fas fa-user-lock mr-1"></i>
                                Set New Password for: <span class="text-primary"><?= sanitize($user['name'] ?? '') ?></span>
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="mb-3 p-3 bg-light rounded">
                                <strong><i class="fas fa-envelope mr-1 text-muted"></i> Email:</strong>
                                <?= sanitize($user['email'] ?? '') ?>
                                <br>
                                <strong><i class="fas fa-user-tag mr-1 text-muted"></i> Role:</strong>
                                <span class="badge badge-info"><?= sanitize(ucfirst($user['role'] ?? '')) ?></span>
                            </div>

                            <form method="POST" action="<?= BASE_URL ?>?page=users&action=change_password&id=<?= (int)$user['id'] ?>">
                                <input type="hidden" name="csrf_token" value="<?= CSRF::generateToken() ?>">
                                <input type="hidden" name="id" value="<?= (int)$user['id'] ?>">

                                <div class="form-group">
                                    <label for="password"><i class="fas fa-lock mr-1"></i> New Password</label>
                                    <div class="input-group">
                                        <input type="password"
                                            name="password"
                                            id="password"
                                            class="form-control shadow-sm"
                                            placeholder="Enter new password (min 6 characters)"
                                            minlength="6"
                                            required>
                                        <div class="input-group-append">
                                            <button type="button" class="btn btn-outline-secondary toggle-password" data-target="password" title="Toggle Visibility">
                                                <i class="fas fa-eye-slash"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="mt-2">
                                        <button type="button" class="btn btn-sm btn-outline-primary shadow-sm" id="generatePasswordBtn">
                                            <i class="fas fa-magic mr-1"></i> Generate Strong Random Password
                                        </button>
                                    </div>
                                    <small class="form-text text-muted mt-2">Minimum 6 characters. This will replace the user's current password.</small>
                                </div>

                                <div class="form-group">
                                    <label for="password_confirm"><i class="fas fa-lock mr-1"></i> Confirm New Password</label>
                                    <div class="input-group">
                                        <input type="password"
                                            id="password_confirm"
                                            class="form-control shadow-sm"
                                            placeholder="Re-enter new password"
                                            minlength="6"
                                            required>
                                        <div class="input-group-append">
                                            <button type="button" class="btn btn-outline-secondary toggle-password" data-target="password_confirm" title="Toggle Visibility">
                                                <i class="fas fa-eye-slash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between mt-4">
                                    <a href="<?= BASE_URL ?>?page=users" class="btn btn-secondary shadow-sm">
                                        <i class="fas fa-arrow-left mr-1"></i> Back to Users
                                    </a>
                                    <button type="submit" class="btn btn-warning font-weight-bold shadow-sm" id="submitBtn">
                                        <i class="fas fa-sync-alt mr-1"></i> Update Password
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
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

        const generateBtn = document.getElementById('generatePasswordBtn');
        const passInput = document.getElementById('password');
        const confirmInput = document.getElementById('password_confirm');

        if (generateBtn) {
            generateBtn.addEventListener('click', function() {
                const length = 12;
                const charset = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*";
                let retVal = "";
                for (let i = 0, n = charset.length; i < length; ++i) {
                    retVal += charset.charAt(Math.floor(Math.random() * n));
                }
                
                passInput.type = 'text';
                confirmInput.type = 'text';
                
                document.querySelectorAll('.toggle-password i').forEach(icon => {
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                });

                passInput.value = retVal;
                confirmInput.value = retVal;
            });
        }

        document.querySelector('form').addEventListener('submit', function(e) {
            var pass = passInput.value;
            var confirm = confirmInput.value;
            if (pass !== confirm) {
                e.preventDefault();
                alert('Validation Error: Passwords do not match. Please try again.');
            }
        });
    });
</script>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>