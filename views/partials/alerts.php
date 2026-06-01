<?php

declare(strict_types=1);

$alertKeys = ['success', 'error', 'info', 'warning'];

if (function_exists('render_flash_alerts')) {
    foreach ($alertKeys as $key) {
        render_flash_alerts($key);
    }
} else {

    foreach ($alertKeys as $key) {
        if (function_exists('getFlash')) {
            $flash = getFlash($key);

            if ($flash):
                $type = $flash['type'] ?? 'info';

                if ($type === 'error') {
                    $type = 'danger';
                }

                $icon = 'info';
                if ($type === 'danger') {
                    $icon = 'ban';
                } elseif ($type === 'success') {
                    $icon = 'check';
                } elseif ($type === 'warning') {
                    $icon = 'exclamation-triangle';
                }
?>
                <div class="alert alert-<?= htmlspecialchars($type, ENT_QUOTES, 'UTF-8') ?> alert-dismissible shadow-sm fade show mx-3 mt-3" role="alert">
                    <button type="button" class="close text-white" data-dismiss="alert" aria-hidden="true">&times;</button>
                    <h5><i class="icon fas fa-<?= $icon ?> mr-2"></i> System Alert</h5>
                    <?= function_exists('sanitize') ? sanitize($flash['message']) : htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8') ?>
                </div>
<?php
            endif;
        }
    }
}
?>