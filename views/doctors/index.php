<?php

declare(strict_types=1);

/**
 * @var array $doctors
 * @var Paginator $paginator
 */

require_once __DIR__ . '/../../core/Auth.php';

Auth::requireRole('admin', 'doctor');
$role = Auth::role();

require_once __DIR__ . '/../partials/header.php';
require_once __DIR__ . '/../partials/navbar.php';
require_once __DIR__ . '/../partials/sidebar.php';
?>

<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2 align-items-center">
        <div class="col-sm-6">
          <h1><i class="fas fa-user-md text-primary mr-2"></i>Doctors Directory</h1>
        </div>
        <div class="col-sm-6 text-sm-right mt-2 mt-sm-0">
          <?php if ($role === 'admin'): ?>
            <a href="<?= BASE_URL ?>?page=doctors&action=create" class="btn btn-primary shadow-sm">
              <i class="fas fa-plus-circle mr-1"></i> Add New Doctor
            </a>
          <?php endif; ?>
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
          <h3 class="card-title text-muted text-sm font-weight-bold">
            <i class="fas fa-list mr-1"></i> Registered Medical Staff Logs
          </h3>
        </div>

        <div class="card-body table-responsive p-0">
          <table class="table table-striped table-hover table-head-fixed m-0 text-nowrap">
            <thead class="thead-light">
              <tr>
                <th style="width: 80px;">ID</th>
                <th><i class="fas fa-user text-muted mr-1"></i> Doctor Name</th>
                <th><i class="fas fa-envelope text-muted mr-1"></i> Email Address</th>
                <th><i class="fas fa-stethoscope text-muted mr-1"></i> Specialization</th>
                <th><i class="fas fa-money-bill-wave text-muted mr-1"></i> Session Fee</th>
                <th><i class="fas fa-calendar-alt text-muted mr-1"></i> Active Schedule Days</th>
                <?php if ($role === 'admin'): ?>
                  <th class="text-center" style="width: 100px;"><i class="fas fa-cogs text-muted mr-1"></i> Actions</th>
                <?php endif; ?>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($doctors)): ?>
                <tr>
                  <td colspan="<?= $role === 'admin' ? 7 : 6 ?>" class="text-center py-5 text-muted">
                    <i class="fas fa-user-md fa-3x d-block mb-3 text-light"></i>
                    <span class="font-weight-bold d-block text-secondary">No Doctors Registered Under This Scope.</span>
                    <small class="text-xs text-muted">Click "Add New Doctor" above to register clinical staff profiles.</small>
                  </td>
                </tr>
              <?php else: ?>
                <?php foreach ($doctors as $doc): ?>
                  <tr>
                    <td class="text-secondary font-weight-bold">#<?= (int)$doc['id'] ?></td>
                    <td class="font-weight-bold text-dark">Dr. <?= sanitize($doc['name']) ?></td>
                    <td><?= sanitize($doc['email']) ?></td>
                    <td>
                      <span class="badge badge-info p-2 shadow-xs text-xs"><?= sanitize($doc['specialization_name']) ?></span>
                    </td>
                    <td class="font-weight-bold text-success">$<?= number_format((float)$doc['consultation_fee'], 2) ?></td>
                    <td>
                      <?php
                      $daysArray = !empty($doc['available_days']) ? explode(',', $doc['available_days']) : [];
                      if (empty($daysArray)):
                      ?>
                        <span class="text-danger small font-italic">No active shift days</span>
                      <?php else: ?>
                        <?php foreach ($daysArray as $day): ?>
                          <span class="badge badge-pill badge-light border text-secondary shadow-2xs mr-1"><?= sanitize(trim($day)) ?></span>
                        <?php endforeach; ?>
                      <?php endif; ?>
                    </td>

                    <?php if ($role === 'admin'): ?>
                      <td class="text-center">
                        <a href="<?= BASE_URL ?>?page=doctors&action=edit&id=<?= (int)$doc['id'] ?>"
                          class="btn btn-sm btn-warning shadow-sm px-2"
                          title="Edit Operational Credentials">
                          <i class="fas fa-edit"></i> Edit
                        </a>
                      </td>
                    <?php endif; ?>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>

        <div class="card-footer clearfix bg-white border-top">
          <?= $paginator->renderLinks('doctors'); ?>
        </div>
      </div>

    </div>
  </section>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>