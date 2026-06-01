<?php

declare(strict_types=1);

/**
 * @var array $pendingRequests
 */

require_once __DIR__ . '/../../core/Auth.php';
Auth::requireRole('admin');

$pageTitle = $pageTitle ?? "Pending Registration Requests";
require_once __DIR__ . '/../partials/header.php';
require_once __DIR__ . '/../partials/navbar.php';
require_once __DIR__ . '/../partials/sidebar.php';
?>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0"><i class="fas fa-user-plus text-purple mr-2"></i> Pending Registration Requests</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?= BASE_URL ?>?page=dashboard">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?= BASE_URL ?>?page=users">Users</a></li>
                        <li class="breadcrumb-item active">Pending Requests</li>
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

            <div class="card card-outline card-purple shadow-sm">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold">
                        <i class="fas fa-clipboard-list mr-1"></i> Patient Account Requests
                    </h3>
                </div>
                <div class="card-body p-0">
                    <?php if (empty($pendingRequests)): ?>
                        <div class="text-center py-5 text-muted">
                            <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                            <p class="font-weight-bold">No pending registration requests at this time.</p>
                        </div>
                    <?php else: ?>
                        <table class="table table-hover table-striped mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>#</th>
                                    <th><i class="fas fa-user mr-1"></i> Name</th>
                                    <th><i class="fas fa-envelope mr-1"></i> Email</th>
                                    <th><i class="fas fa-phone mr-1"></i> Phone</th>
                                    <th><i class="fas fa-comment-dots mr-1"></i> Reason</th>
                                    <th><i class="fas fa-info-circle mr-1"></i> Status</th>
                                    <th><i class="fas fa-clock mr-1"></i> Submitted</th>
                                    <th><i class="fas fa-cogs mr-1"></i> Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($pendingRequests as $req): ?>
                                    <tr>
                                        <td><?= (int)$req['id'] ?></td>
                                        <td class="font-weight-bold"><?= sanitize($req['name']) ?></td>
                                        <td><?= sanitize($req['email']) ?></td>
                                        <td><?= sanitize($req['phone'] ?? 'N/A') ?></td>
                                        <td title="<?= sanitize($req['reason'] ?? '') ?>">
                                            <?= sanitize(mb_substr($req['reason'] ?? '', 0, 50)) ?><?= mb_strlen($req['reason'] ?? '') > 50 ? '...' : '' ?>
                                        </td>
                                        <td>
                                            <?php if ($req['status'] === 'pending'): ?>
                                                <span class="badge badge-warning shadow-sm">Pending</span>
                                            <?php elseif ($req['status'] === 'approved'): ?>
                                                <span class="badge badge-success shadow-sm">Approved</span>
                                            <?php else: ?>
                                                <span class="badge badge-danger shadow-sm">Rejected</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= formatDate($req['created_at'], 'Y-m-d H:i') ?></td>
                                        <td>
                                            <?php if ($req['status'] === 'pending'): ?>
                                                <form method="POST" action="<?= BASE_URL ?>?page=users&action=pending_requests" class="d-inline">
                                                    <input type="hidden" name="csrf_token" value="<?= CSRF::generateToken() ?>">
                                                    <input type="hidden" name="request_id" value="<?= (int)$req['id'] ?>">
                                                    <input type="hidden" name="pending_action" value="approve">
                                                    <button type="submit" class="btn btn-success btn-sm shadow-sm" title="Approve & Create Account"
                                                        onclick="return confirm('Approve this request and create a patient account?');">
                                                        <i class="fas fa-check"></i>
                                                    </button>
                                                </form>
                                                <form method="POST" action="<?= BASE_URL ?>?page=users&action=pending_requests" class="d-inline">
                                                    <input type="hidden" name="csrf_token" value="<?= CSRF::generateToken() ?>">
                                                    <input type="hidden" name="request_id" value="<?= (int)$req['id'] ?>">
                                                    <input type="hidden" name="pending_action" value="reject">
                                                    <button type="submit" class="btn btn-danger btn-sm shadow-sm" title="Reject Request"
                                                        onclick="return confirm('Are you sure you want to reject this registration request?');">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </form>
                                            <?php else: ?>
                                                <span class="text-muted">—</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </section>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>