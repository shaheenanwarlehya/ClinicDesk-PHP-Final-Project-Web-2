<?php

declare(strict_types=1);

$currentPage = $_GET['page'] ?? '';
$currentAction = $_GET['action'] ?? '';
$userRole = Auth::role();

$pendingBadgeHtml = '';
if ($userRole === 'admin') {
    $userModelForSidebar = new UserModel();
    $pendingCount = $userModelForSidebar->getPendingRequestsCount();
    if ($pendingCount > 0) {
        $pendingBadgeHtml = '<span class="badge badge-danger right shadow-sm font-weight-bold py-1 px-2">' . $pendingCount . '</span>';
    }
}
?>

<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="<?= BASE_URL ?>?page=dashboard" class="brand-link">
        <i class="fas fa-clinic-medical brand-image text-primary elevation-1 mt-1 ml-3 mr-2" style="opacity: .8"></i>
        <span class="brand-text font-weight-bold">Clinic<span class="text-primary">Desk</span></span>
    </a>

    <div class="sidebar">
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column nav-child-indent" data-widget="treeview" role="menu" data-accordion="false">

                <li class="nav-item">
                    <a href="<?= BASE_URL ?>?page=dashboard" class="nav-link <?= $currentPage === 'dashboard' ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <?php if ($userRole === 'admin'): ?>

                    <li class="nav-header text-uppercase text-xs font-weight-bold text-muted">Core Management</li>

                    <li class="nav-item">
                        <a href="<?= BASE_URL ?>?page=users" class="nav-link <?= $currentPage === 'users' && $currentAction !== 'pending_requests' ? 'active' : '' ?>">
                            <i class="nav-icon fas fa-users"></i>
                            <p>Users System</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="<?= BASE_URL ?>?page=users&action=pending_requests" class="nav-link <?= $currentPage === 'users' && $currentAction === 'pending_requests' ? 'active' : '' ?>">
                            <i class="nav-icon fas fa-user-plus text-purple"></i>
                            <p>Pending Requests <?= $pendingBadgeHtml ?></p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="<?= BASE_URL ?>?page=doctors" class="nav-link <?= $currentPage === 'doctors' ? 'active' : '' ?>">
                            <i class="nav-icon fas fa-user-md"></i>
                            <p>Doctors Directory</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="<?= BASE_URL ?>?page=specializations" class="nav-link <?= $currentPage === 'specializations' ? 'active' : '' ?>">
                            <i class="nav-icon fas fa-stethoscope"></i>
                            <p>Specializations</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="<?= BASE_URL ?>?page=appointments" class="nav-link <?= $currentPage === 'appointments' ? 'active' : '' ?>">
                            <i class="nav-icon fas fa-calendar-alt"></i>
                            <p>All Appointments</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="<?= BASE_URL ?>?page=reports" class="nav-link <?= $currentPage === 'reports' ? 'active' : '' ?>">
                            <i class="nav-icon fas fa-chart-bar"></i>
                            <p>Analytical Reports</p>
                        </a>
                    </li>

                <?php elseif ($userRole === 'doctor'): ?>

                    <li class="nav-header text-uppercase text-xs font-weight-bold text-muted">Clinical Operations</li>

                    <li class="nav-item">
                        <a href="<?= BASE_URL ?>?page=appointments" class="nav-link <?= $currentPage === 'appointments' ? 'active' : '' ?>">
                            <i class="nav-icon fas fa-calendar-check"></i>
                            <p>My Shift Schedule</p>
                        </a>
                    </li>

                <?php elseif ($userRole === 'patient'): ?>

                    <li class="nav-header text-uppercase text-xs font-weight-bold text-muted">Medical Portal</li>

                    <li class="nav-item">
                        <a href="<?= BASE_URL ?>?page=appointments&action=book" class="nav-link <?= $currentPage === 'appointments' && $currentAction === 'book' ? 'active' : '' ?>">
                            <i class="nav-icon fas fa-plus-circle"></i>
                            <p>Book Appointment</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="<?= BASE_URL ?>?page=appointments" class="nav-link <?= $currentPage === 'appointments' && $currentAction !== 'book' ? 'active' : '' ?>">
                            <i class="nav-icon fas fa-list"></i>
                            <p>My Bookings History</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="<?= BASE_URL ?>?page=prescriptions&action=my" class="nav-link <?= $currentPage === 'prescriptions' ? 'active' : '' ?>">
                            <i class="nav-icon fas fa-file-prescription"></i>
                            <p>My Prescriptions</p>
                        </a>
                    </li>

                <?php endif; ?>

                <li class="nav-header text-uppercase text-xs font-weight-bold text-muted">Account Settings</li>
                <li class="nav-item">
                    <a href="<?= BASE_URL ?>?page=profile" class="nav-link <?= $currentPage === 'profile' ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-user-cog"></i>
                        <p>Modify Profile</p>
                    </a>
                </li>

            </ul>
        </nav>
    </div>
</aside>