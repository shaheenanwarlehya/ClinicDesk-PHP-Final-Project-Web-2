<?php

declare(strict_types=1);

?>

<?php

if (!isset($useWrapper) || $useWrapper !== false):
?>
    </div> <?php endif; ?>

<script>
    window.CLINIC_DESK = {
        baseUrl: "<?= BASE_URL ?>",
        csrfToken: "<?= (class_exists('CSRF') && isset($_SESSION['csrf_token'])) ? $_SESSION['csrf_token'] : '' ?>"
    };
</script>

<script src="<?= BASE_URL ?>public/assets/adminlte/plugins/jquery/jquery.min.js"></script>
<script src="<?= BASE_URL ?>public/assets/adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>public/assets/adminlte/dist/js/adminlte.min.js"></script>

<?php if (isset($extraScripts) && is_array($extraScripts)): ?>
    <?php foreach ($extraScripts as $script): ?>
        <script src="<?= BASE_URL . (function_exists('sanitize') ? sanitize($script) : $script) ?>"></script>
    <?php endforeach; ?>
<?php endif; ?>

<script>
    $(document).ready(function() {

        window.setTimeout(function() {
            $(".alert-dismissible").fadeTo(500, 0).slideUp(500, function() {
                $(this).remove();
            });
        }, 5000);
    });
</script>

</body>

</html>