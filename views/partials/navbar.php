<?php

declare(strict_types=1);

$currentUser = Auth::currentUser() ?? [];
$userName = $currentUser['name'] ?? 'System User';
$userRole = $currentUser['role'] ?? 'guest';

$avatarUrl = BASE_URL . 'public/assets/adminlte/dist/img/avatar5.png';
if (!empty($currentUser['avatar'])) {

    $avatarDir = ($userRole === 'doctor') ? 'doctor_photos/' : 'avatars/';
    $avatarUrl = BASE_URL . 'public/uploads/' . $avatarDir . sanitize($currentUser['avatar']);
}
?>

<nav class="main-header navbar navbar-expand navbar-white navbar-light shadow-sm">

    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button" title="Toggle Sidebar">
                <i class="fas fa-bars"></i>
            </a>
        </li>
    </ul>

    <ul class="navbar-nav ml-auto">

        <li class="nav-item">
            <a class="nav-link" data-widget="fullscreen" href="#" role="button" title="Toggle Fullscreen">
                <i class="fas fa-expand-arrows-alt"></i>
            </a>
        </li>

        <li class="nav-item dropdown user-menu">
            <a class="nav-link dropdown-toggle" data-toggle="dropdown" href="#" aria-expanded="false">
                <img src="<?= $avatarUrl ?>" class="user-image img-circle elevation-1 object-fit-cover" alt="User Avatar">
                <span class="d-none d-md-inline font-weight-bold ml-1"><?= sanitize($userName) ?></span>
            </a>

            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right shadow-lg border-0" style="border-radius: 0.5rem;">

                <div class="dropdown-header bg-light text-center py-3" style="border-radius: 0.5rem 0.5rem 0 0;">
                    <div class="mb-2">
                        <img src="<?= $avatarUrl ?>" class="img-circle elevation-2 object-fit-cover" alt="User Avatar" style="width: 60px; height: 60px;">
                    </div>
                    <h6 class="m-0 font-weight-bold text-dark"><?= sanitize($userName) ?></h6>
                    <small class="text-muted text-uppercase font-weight-bold"><i class="fas fa-circle text-success mr-1" style="font-size: 10px;"></i> <?= sanitize($userRole) ?></small>
                </div>

                <div class="dropdown-divider m-0"></div>

                <a href="<?= BASE_URL ?>?page=profile" class="dropdown-item py-2 text-secondary hover-primary">
                    <i class="fas fa-user-cog mr-2"></i> Account Profile Settings
                </a>

                <div class="dropdown-divider m-0"></div>

                <div class="dropdown-item p-2 bg-light text-center" style="border-radius: 0 0 0.5rem 0.5rem;">
                    <form method="POST" action="<?= BASE_URL ?>?page=logout">
                        <input type="hidden" name="csrf_token" value="<?= CSRF::generateToken() ?>">
                        <button type="submit" class="btn btn-danger btn-block font-weight-bold shadow-sm">
                            <i class="fas fa-sign-out-alt mr-1"></i> Secure Logout
                        </button>
                    </form>
                </div>

            </div>
        </li>
    </ul>
</nav>

<style>
    .object-fit-cover {
        object-fit: cover;
    }

    .hover-primary:hover {
        color: #007bff !important;
        background-color: #f8f9fa;
    }
</style>