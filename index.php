<?php

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/core/helpers.php';
require_once __DIR__ . '/core/Database.php';
require_once __DIR__ . '/core/Auth.php';
require_once __DIR__ . '/core/CSRF.php';
require_once __DIR__ . '/core/paginator.php';

spl_autoload_register(function (string $className) {
    $paths = [
        __DIR__ . '/models/' . $className . '.php',
        __DIR__ . '/controllers/' . $className . '.php',
    ];

    foreach ($paths as $path) {
        if (file_exists($path)) {
            require_once $path;
            return;
        }
    }
});

$page = $_GET['page'] ?? 'login';
$action = $_GET['action'] ?? 'index';

try {

    switch ($page) {
        case 'login':
            $ctrl = new AuthController();
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $ctrl->login();
            } else {
                $ctrl->loginForm();
            }
            break;

        case 'first_login':
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                (new AuthController())->firstLoginSubmit();
            } else {
                (new AuthController())->firstLoginForm();
            }
            break;

        case 'request_account':
            $ctrl = new AuthController();
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $ctrl->requestAccountSubmit();
            } else {
                $ctrl->requestAccountForm();
            }
            break;

        case 'forgot_password':
            $ctrl = new AuthController();
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $ctrl->forgotPasswordSubmit();
            } else {
                $ctrl->forgotPasswordForm();
            }
            break;

        case 'verify_code':
            $ctrl = new AuthController();
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $ctrl->verifyCodeSubmit();
            } else {
                $ctrl->verifyCodeForm();
            }
            break;

        case 'reset_password':
            $ctrl = new AuthController();
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $ctrl->resetPasswordSubmit();
            } else {
                $ctrl->resetPasswordForm();
            }
            break;

        case 'logout':
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                (new AuthController())->logout();
            } else {
                if (function_exists('redirect')) {
                    redirect(BASE_URL . '?page=dashboard');
                }
                header('Location: ' . BASE_URL . '?page=dashboard');
                exit;
            }
            break;

        case 'dashboard':
            (new DashboardController())->index();
            break;

        case 'users':
            $ctrl = new UserController();
            if ($action === 'create') {
                $ctrl->create();
            } elseif ($action === 'edit') {
                $ctrl->edit();
            } elseif ($action === 'toggle_active') {
                $ctrl->toggleActive();
            } elseif ($action === 'change_password' || $action === 'changePassword') {
                $ctrl->changePassword();
            } elseif ($action === 'pending_requests' || $action === 'pendingRequests') {

                if (method_exists($ctrl, 'pendingRequests')) {
                    $ctrl->pendingRequests();
                } else {
                    $ctrl->index();
                }
            } else {
                $ctrl->index();
            }
            break;

        case 'profile':
            (new UserController())->profile();
            break;

        case 'doctors':
            $ctrl = new DoctorController();
            if ($action === 'create') {
                $ctrl->create();
            } elseif ($action === 'edit') {
                $ctrl->edit();
            } else {
                $ctrl->index();
            }
            break;

        case 'specializations':
            $ctrl = new SpecializationController();
            if ($action === 'create') {
                $ctrl->create();
            } elseif ($action === 'edit') {

                if (method_exists($ctrl, 'edit')) {
                    $ctrl->edit();
                } else {
                    $ctrl->index();
                }
            } elseif ($action === 'delete') {
                $ctrl->delete();
            } else {
                $ctrl->index();
            }
            break;

        case 'appointments':
            $ctrl = new AppointmentController();
            if ($action === 'book') {
                $ctrl->book();
            } elseif ($action === 'detail') {
                $ctrl->detail();
            } elseif ($action === 'update_status' || $action === 'updateStatus') {
                $ctrl->updateStatus();
            } elseif ($action === 'cancel') {
                $ctrl->cancel();
            } else {
                $ctrl->index();
            }
            break;

        case 'prescriptions':
            $ctrl = new PrescriptionController();
            if ($action === 'add') {
                $ctrl->add();
            } elseif ($action === 'my') {
                $ctrl->myPrescriptions();
            } elseif ($action === 'download') {
                $ctrl->download();
            } else {
                if (function_exists('redirect')) {
                    redirect(BASE_URL);
                }
                header('Location: ' . BASE_URL);
                exit;
            }
            break;

        case 'reports':
            (new ReportController())->index();
            break;

        case 'api':

            if ($action === 'appointments') {
                $ctrl = new ApiController();
                if (method_exists($ctrl, 'getAppointments')) {
                    $ctrl->getAppointments();
                } else {
                    header('Content-Type: application/json; charset=utf-8');
                    echo json_encode(['success' => false, 'message' => 'API endpoint not wired.']);
                }
            } else {
                header("HTTP/1.1 404 Not Found");
                require_once __DIR__ . '/views/errors/404.php';
            }
            break;

        case '403':

            $bodyClass = 'hold-transition login-page bg-light';
            $useWrapper = false;
            require_once __DIR__ . '/views/errors/403.php';
            break;

        case '404':
        default:

            $bodyClass = 'hold-transition login-page bg-light';
            $useWrapper = false;
            require_once __DIR__ . '/views/errors/404.php';
            break;
    }
} catch (Throwable $e) {

    error_log("Critical System Failure Caught in Front Controller: " . $e->getMessage() . " in " . $e->getFile() . " on line " . $e->getLine());

    header("HTTP/1.1 500 Internal Server Error");
    $bodyClass = 'hold-transition login-page bg-light';
    $useWrapper = false;
    $pageTitle = "Internal Server Error";

    if (file_exists(__DIR__ . '/views/errors/500.php')) {
        require_once __DIR__ . '/views/errors/500.php';
    } else {
        require_once __DIR__ . '/views/partials/header.php';
        echo '<div class="error-page mt-5 text-center"><h2 class="headline text-danger">500</h2><div class="error-content"><h3><i class="fas fa-exclamation-triangle text-danger"></i> System Malfunction.</h3><p class="text-muted">A critical operational exception occurred. Our clinical IT division has been notified.</p></div></div>';
        require_once __DIR__ . '/views/partials/footer.php';
    }
}
