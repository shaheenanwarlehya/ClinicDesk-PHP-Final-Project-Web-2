<?php

declare(strict_types=1);

require_once __DIR__ . '/../../core/Auth.php';

Auth::requireRole('admin');

$pageTitle = "Manage Medical Specializations";

require_once __DIR__ . '/../partials/header.php';
require_once __DIR__ . '/../partials/navbar.php';
require_once __DIR__ . '/../partials/sidebar.php';
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1><i class="fas fa-stethoscope text-primary mr-2"></i>Medical Specializations Core</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?= BASE_URL ?>?page=dashboard">Dashboard</a></li>
                        <li class="breadcrumb-item active">Specializations</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <?php if (function_exists('render_flash_alerts')) {
                render_flash_alerts('error');
                render_flash_alerts('success');
                render_flash_alerts('warning');
            } else {
                require_once __DIR__ . '/../partials/alerts.php';
            } ?>

            <div class="row">
                <div class="col-md-4">
                    <div class="card card-primary card-outline shadow-sm">
                        <div class="card-header">
                            <h3 class="card-title font-weight-bold"><i class="fas fa-plus mr-1"></i> Create Specialization</h3>
                        </div>
                        <form method="POST" action="<?= BASE_URL ?>?page=specializations&action=create" autocomplete="off">
                            <input type="hidden" name="csrf_token" value="<?= CSRF::generateToken() ?>">

                            <div class="card-body">
                                <div class="form-group">
                                    <label for="specName">Specialization Title <span class="text-danger">*</span></label>
                                    <input type="text" name="name" id="specName" class="form-control" placeholder="e.g., Cardiology, Pediatrics..." required>
                                </div>
                            </div>
                            <div class="card-footer bg-light text-right">
                                <button type="submit" class="btn btn-primary shadow-sm font-weight-bold">
                                    <i class="fas fa-save mr-1"></i> Authorize & Add
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="card card-outline card-secondary shadow-sm">
                        <div class="card-header bg-light">
                            <h3 class="card-title text-muted text-sm font-weight-bold m-0 mt-1">
                                <i class="fas fa-th-list mr-1"></i> Active Specialization Registries
                            </h3>
                        </div>

                        <div class="card-body table-responsive p-0">
                            <table class="table table-striped table-hover m-0 text-nowrap">
                                <thead class="thead-light">
                                    <tr>
                                        <th style="width: 100px;">Scope ID</th>
                                        <th><i class="fas fa-tags text-muted mr-1"></i> Specialization Name</th>
                                        <th class="text-center" style="width: 150px;"><i class="fas fa-cogs text-muted mr-1"></i> Control Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($specializations)): ?>
                                        <tr>
                                            <td colspan="3" class="text-center py-5 text-muted bg-white">
                                                <i class="fas fa-folder-open fa-2x d-block mb-2 text-light"></i> No clinical specializations recorded yet.
                                            </td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($specializations as $s): ?>
                                            <tr>
                                                <td class="text-secondary font-weight-bold">#<?= (int)$s['id'] ?></td>
                                                <td class="font-weight-bold text-dark"><?= sanitize($s['name']) ?></td>
                                                <td class="text-center">
                                                    <div class="btn-group">
                                                        <button type="button"
                                                            class="btn btn-sm btn-warning mr-2 shadow-sm px-2 font-weight-bold text-xs"
                                                            onclick="launchInlineEditModal(<?= (int)$s['id'] ?>, '<?= sanitize($s['name']) ?>')"
                                                            title="Modify Specialization Title">
                                                            <i class="fas fa-edit"></i> Edit
                                                        </button>

                                                        <form method="POST" action="<?= BASE_URL ?>?page=specializations&action=delete" style="display:inline;" onsubmit="return confirm('Security Warning:\nAre you entirely sure you want to delete this medical specialization?\nThis action will fail if linked to active doctor records.');">
                                                            <input type="hidden" name="csrf_token" value="<?= CSRF::generateToken() ?>">
                                                            <input type="hidden" name="id" value="<?= (int)$s['id'] ?>">
                                                            <button type="submit" class="btn btn-sm btn-danger shadow-sm px-2 text-xs" title="Purge Record">
                                                                <i class="fas fa-trash"></i> Delete
                                                            </button>
                                                        </form>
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
                                <?= $paginator->renderLinks('specializations'); ?>
                            <?php else: ?>
                                <small class="text-muted text-xs font-italic">Displaying all indexed clinical scopes natively.</small>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
</div>

<div class="modal fade" id="inlineEditModal" window-soft-boundary tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content shadow-lg border-0" style="border-radius: 0.5rem;">
            <div class="modal-header bg-warning">
                <h5 class="modal-title font-weight-bold text-dark" id="editModalLabel"><i class="fas fa-edit mr-1"></i> Modify Specialization Identity</h5>
                <button type="button" class="close text-dark" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="editSpecForm" method="POST" action="">
                <input type="hidden" name="csrf_token" value="<?= CSRF::generateToken() ?>">

                <div class="modal-body py-4">
                    <div class="form-group">
                        <label for="editSpecName" class="font-weight-bold text-secondary">Updated Specialization Title <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="editSpecName" class="form-control form-control-lg border-warning" placeholder="Enter corrected name..." required>
                    </div>
                </div>

                <div class="modal-footer bg-light d-flex justify-content-between">
                    <button type="button" class="btn btn-secondary shadow-sm" data-dismiss="modal"><i class="fas fa-times"></i> Close</button>
                    <button type="submit" class="btn btn-warning font-weight-bold shadow-sm px-4"><i class="fas fa-save"></i> Save Updates</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function launchInlineEditModal(id, currentName) {
        const formActionUrl = "<?= BASE_URL ?>?page=specializations&action=edit&id=" + parseInt(id);
        document.getElementById('editSpecForm').action = formActionUrl;

        document.getElementById('editSpecName').value = currentName;
        $('#inlineEditModal').modal('show');
    }
</script>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>