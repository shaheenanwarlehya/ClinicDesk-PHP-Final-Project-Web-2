<?php

declare(strict_types=1);

require_once __DIR__ . '/../../core/Auth.php';

Auth::requireRole('admin');

$pageTitle = "Create New System User";

require_once __DIR__ . '/../partials/header.php';
require_once __DIR__ . '/../partials/navbar.php';
require_once __DIR__ . '/../partials/sidebar.php';
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1><i class="fas fa-user-plus text-primary mr-2"></i>Create New Account</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?= BASE_URL ?>?page=dashboard">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?= BASE_URL ?>?page=users">Users</a></li>
                        <li class="breadcrumb-item active">Create</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-8 mx-auto">

                    <?php if (function_exists('render_flash_alerts')) {
                        render_flash_alerts('error');
                        render_flash_alerts('success');
                    } else {
                        require_once __DIR__ . '/../partials/alerts.php';
                    } ?>

                    <div class="card card-primary card-outline shadow-sm">
                        <div class="card-header">
                            <h3 class="card-title font-weight-bold">Account Registry Specification</h3>
                        </div>

                        <form method="POST" action="<?= BASE_URL ?>?page=users&action=create" autocomplete="off">
                            <input type="hidden" name="csrf_token" value="<?= CSRF::generateToken() ?>">

                            <div class="card-body">

                                <div class="form-group">
                                    <label for="userName">Full Name <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="text"
                                            name="name"
                                            id="userName"
                                            class="form-control"
                                            placeholder="Enter user's first and last name"
                                            value="<?= sanitize($_POST['name'] ?? '') ?>"
                                            required>
                                        <div class="input-group-append">
                                            <div class="input-group-text bg-white text-muted"><span class="fas fa-user"></span></div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="userEmail">Email Address <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="email"
                                            name="email"
                                            id="userEmail"
                                            class="form-control"
                                            placeholder="username@clinicdesk.com"
                                            value="<?= sanitize($_POST['email'] ?? '') ?>"
                                            required>
                                        <div class="input-group-append">
                                            <div class="input-group-text bg-white text-muted"><span class="fas fa-envelope"></span></div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="passwordField">Account Password <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="password"
                                            name="password"
                                            id="passwordField"
                                            class="form-control"
                                            placeholder="Create strong secure initial password"
                                            minlength="6"
                                            required>
                                        <div class="input-group-append">
                                            <button type="button" class="input-group-text bg-white text-muted" onclick="togglePasswordView()" style="cursor: pointer; border: 1px solid #ced4da; border-left: 0;">
                                                <span class="fas fa-eye-slash" id="passwordIcon"></span>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="userRole">System Access Role <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <?php $selectedRole = $_POST['role'] ?? 'patient'; ?>
                                        <select name="role" id="userRole" class="form-control custom-select" required>
                                            <option value="patient" <?= $selectedRole === 'patient' ? 'selected' : '' ?>>Patient Portal Access</option>
                                            <option value="doctor" <?= $selectedRole === 'doctor' ? 'selected' : '' ?>>Practicing Doctor Access</option>
                                            <option value="admin" <?= $selectedRole === 'admin' ? 'selected' : '' ?>>System Administrator Control</option>
                                        </select>
                                        <div class="input-group-append">
                                            <div class="input-group-text bg-white text-muted"><span class="fas fa-user-tag"></span></div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="userPhone">Phone Number <span class="text-xs text-muted">(Optional)</span></label>
                                    <div class="input-group">
                                        <input type="text"
                                            name="phone"
                                            id="userPhone"
                                            class="form-control"
                                            placeholder="e.g., +9665XXXXXXXX"
                                            value="<?= sanitize($_POST['phone'] ?? '') ?>">
                                        <div class="input-group-append">
                                            <div class="input-group-text bg-white text-muted"><span class="fas fa-phone"></span></div>
                                        </div>
                                    </div>
                                </div>

                            </div>

                            <div class="card-footer d-flex justify-content-between bg-light border-top">
                                <a href="<?= BASE_URL ?>?page=users" class="btn btn-secondary shadow-sm">
                                    <i class="fas fa-arrow-left mr-1"></i> Cancel & Return
                                </a>
                                <button type="submit" class="btn btn-primary shadow-sm px-4 font-weight-bold">
                                    <i class="fas fa-user-plus mr-1"></i> Authorize & Create Account
                                </button>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </section>
</div>

<script>
    function togglePasswordView() {
        const passwordField = document.getElementById('passwordField');
        const passwordIcon = document.getElementById('passwordIcon');

        if (passwordField.type === 'password') {
            passwordField.type = 'text';
            passwordIcon.classList.remove('fa-eye-slash');
            passwordIcon.classList.add('fa-eye');
        } else {
            passwordField.type = 'password';
            passwordIcon.classList.remove('fa-eye');
            passwordIcon.classList.add('fa-eye-slash');
        }
    }
</script>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>