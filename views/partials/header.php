<?php

declare(strict_types=1);

$bodyClass = $bodyClass ?? 'hold-transition sidebar-mini layout-fixed';
$useWrapper = $useWrapper ?? true;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="x-ua-compatible" content="ie=edge">

    <title><?= function_exists('sanitize') ? sanitize($pageTitle ?? APP_NAME) : ($pageTitle ?? 'ClinicDesk') ?> | ClinicDesk</title>

    <link rel="icon" href="<?= BASE_URL ?>public/assets/adminlte/dist/img/AdminLTELogo.png" type="image/png">

    <link rel="stylesheet" href="<?= BASE_URL ?>public/assets/adminlte/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>public/assets/adminlte/dist/css/adminlte.min.css">

    <?php if (isset($extraCss) && is_array($extraCss)): ?>
        <?php foreach ($extraCss as $css): ?>
            <link rel="stylesheet" href="<?= BASE_URL . (function_exists('sanitize') ? sanitize($css) : $css) ?>">
        <?php endforeach; ?>
    <?php endif; ?>
</head>

<body class="<?= function_exists('sanitize') ? sanitize($bodyClass) : $bodyClass ?>">

    <?php if ($useWrapper): ?>
        <div class="wrapper">
        <?php endif; ?>