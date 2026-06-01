<?php

declare(strict_types=1);

$bodyClass = 'hold-transition login-page bg-light';
$useWrapper = false;
require_once __DIR__ . '/../partials/header.php';
?>

<div class="error-page mt-0">
    <h2 class="headline text-danger"><i class="fas fa-map-signs"></i> 404</h2>

    <div class="error-content">
        <h3><i class="fas fa-exclamation-triangle text-danger"></i> Oops! Page Not Found.</h3>
        <p class="text-muted">
            We could not find the page you were looking for. <br>
            It might have been removed, renamed, or did not exist in the first place.
        </p>
        <div class="d-flex mt-4">
            <a href="<?= BASE_URL ?>?page=dashboard" class="btn btn-primary shadow-sm mr-2 font-weight-bold">
                <i class="fas fa-home mr-1"></i> Dashboard
            </a>
            <button onclick="history.back()" class="btn btn-secondary shadow-sm font-weight-bold">
                <i class="fas fa-arrow-left mr-1"></i> Go Back
            </button>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>