<?php

declare(strict_types=1);

require_once __DIR__ . '/../../core/Auth.php';

Auth::requireRole('admin');

$pageTitle = "User Directory Management";

require_once __DIR__ . '/../partials/header.php';
require_once __DIR__ . '/../partials/navbar.php';
require_once __DIR__ . '/../partials/sidebar.php';
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2 align-items-center">
                <div class="col-sm-6">
                    <h1><i class="fas fa-users-cog text-primary mr-2"></i>User Account Registry</h1>
                </div>
                <div class="col-sm-6 text-sm-right mt-2 mt-sm-0">
                    <a href="<?= BASE_URL ?>?page=users&action=create" class="btn btn-primary shadow-sm font-weight-bold">
                        <i class="fas fa-plus-circle mr-1"></i> Add New User
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <?php if (function_exists('render_flash_alerts')) {
                render_flash_alerts('error');
                render_flash_alerts('success');
            } else {
                require_once __DIR__ . '/../partials/alerts.php';
            } ?>

            <div class="card card-outline card-primary shadow-sm">

                <div class="card-header bg-light">
                    <form method="GET" action="<?= BASE_URL ?>" class="form-inline row gy-2 gx-3 align-items-center w-100 m-0">
                        <input type="hidden" name="page" value="users">

                        <div class="form-group my-1 mr-2">
                            <select name="role" class="form-control custom-select custom-select-sm select-clean">
                                <option value="">All System Roles</option>
                                <option value="admin" <?= ($_GET['role'] ?? '') === 'admin' ? 'selected' : '' ?>>Administrators</option>
                                <option value="doctor" <?= ($_GET['role'] ?? '') === 'doctor' ? 'selected' : '' ?>>Doctors</option>
                                <option value="patient" <?= ($_GET['role'] ?? '') === 'patient' ? 'selected' : '' ?>>Patients</option>
                            </select>
                        </div>

                        <div class="form-group my-1 mr-2">
                            <div class="input-group input-group-sm">
                                <input type="text" name="search" class="form-control" placeholder="Search by name or email..." value="<?= sanitize($_GET['search'] ?? '') ?>">
                            </div>
                        </div>

                        <div class="form-group my-1">
                            <button type="submit" class="btn btn-sm btn-primary px-3 shadow-sm mr-2" title="Apply Query Boundaries">
                                <i class="fas fa-search mr-1"></i> Filter
                            </button>
                            <a href="<?= BASE_URL ?>?page=users" class="btn btn-sm btn-secondary px-3 shadow-sm" title="Clear Constraints">
                                <i class="fas fa-undo mr-1"></i> Clear
                            </a>
                        </div>
                    </form>
                </div>

                <div class="card-body table-responsive p-0">
                    <table class="table table-striped table-hover table-head-fixed m-0 text-nowrap">
                        <thead class="thead-light">
                            <tr>
                                <th style="width: 80px;">UID</th>
                                <th><i class="fas fa-user text-muted mr-1"></i> Account Name</th>
                                <th><i class="fas fa-envelope text-muted mr-1"></i> Email Address</th>
                                <th><i class="fas fa-user-shield text-muted mr-1"></i> Role</th>
                                <th><i class="fas fa-toggle-on text-muted mr-1"></i> Lifecycle Status</th>
                                <th class="text-center" style="width: 180px;"><i class="fas fa-shield-alt text-muted mr-1"></i> Operational Controls</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($users)): ?>
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted bg-white">
                                        <i class="fas fa-user-slash fa-3x d-block mb-3 text-light"></i>
                                        <span class="font-weight-bold d-block text-secondary">No Users Found Matching Filters.</span>
                                        <small class="text-xs text-muted">Try resetting your access role restrictions or change your keywords query.</small>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($users as $user): ?>
                                    <tr>
                                        <td class="text-secondary font-weight-bold">#<?= (int)$user['id'] ?></td>
                                        <td class="font-weight-bold text-dark"><?= sanitize($user['name']) ?></td>
                                        <td><?= sanitize($user['email']) ?></td>

                                        <td>
                                            <?php
                                            $roleColors = ['admin' => 'badge-primary', 'doctor' => 'badge-info', 'patient' => 'badge-success'];
                                            $badgeClass = $roleColors[$user['role']] ?? 'badge-secondary';
                                            ?>
                                            <span class="badge <?= $badgeClass ?> px-2 py-1 text-uppercase text-xs shadow-2xs"><?= sanitize($user['role']) ?></span>
                                        </td>

                                        <td>
                                            <span class="badge badge-pill <?= $user['is_active'] ? 'badge-success' : 'badge-danger' ?> px-2 py-1 text-xs shadow-2xs">
                                                <i class="fas <?= $user['is_active'] ? 'fa-check-circle' : 'fa-minus-circle' ?> mr-1"></i>
                                                <?= $user['is_active'] ? 'Active' : 'Inactive' ?>
                                            </span>
                                        </td>

                                        <td class="text-center">
                                            <div class="btn-group">
                                                <a href="<?= BASE_URL ?>?page=users&action=edit&id=<?= (int)$user['id'] ?>"
                                                    class="btn btn-sm btn-warning mr-1 shadow-sm px-2 text-xs"
                                                    title="Modify Identity Profiles">
                                                    <i class="fas fa-edit"></i>
                                                </a>

                                                <form method="POST" action="<?= BASE_URL ?>?page=users&action=toggle_active" style="display:inline;" onsubmit="return confirm('Security Prompt:\nAre you entirely sure you want to toggle this user\'s access state?\nSuspended accounts will lose immediate access privileges to ClinicDesk.');">
                                                    <input type="hidden" name="csrf_token" value="<?= CSRF::generateToken() ?>">
                                                    <input type="hidden" name="id" value="<?= (int)$user['id'] ?>">
                                                    <button type="submit"
                                                        class="btn btn-sm <?= $user['is_active'] ? 'btn-danger' : 'btn-success' ?> mr-1 shadow-sm px-2 text-xs"
                                                        title="<?= $user['is_active'] ? 'Suspend Account' : 'Activate Account' ?>">
                                                        <i class="fas <?= $user['is_active'] ? 'fa-ban' : 'fa-check' ?>"></i>
                                                    </button>
                                                </form>

                                                <a href="<?= BASE_URL ?>?page=users&action=change_password&id=<?= (int)$user['id'] ?>"
                                                    class="btn btn-sm btn-info shadow-sm px-2 text-xs"
                                                    title="Force Reset Password Security Code">
                                                    <i class="fas fa-key"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="card-footer clearfix bg-white border-top">
                    <?php if (isset($paginator) && $paginator->getTotalPages() > 1): ?>
                        <?= $paginator->renderLinks('users'); ?>
                    <?php else: ?>
                        <small class="text-muted text-xs font-italic">Displaying all indexed system accounts natively within this query scope.</small>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </section>
</div>

<style>
    .select-clean {
        min-width: 150px;
    }
</style>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>