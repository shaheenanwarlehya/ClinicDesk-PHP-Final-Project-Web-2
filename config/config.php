<?php

declare(strict_types=1);

ini_set('display_errors', '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);

define('APP_NAME', 'ClinicDesk');
define('BASE_URL', 'http://localhost/clinicdesk/');
define('ITEMS_PER_PAGE', 10);
define('UPLOAD_MAX_AVATAR', 1 * 1024 * 1024);
define('UPLOAD_MAX_DOCTOR_PHOTO', 1 * 1024 * 1024);
define('UPLOAD_MAX_PRESCRIPTION', 3 * 1024 * 1024);
