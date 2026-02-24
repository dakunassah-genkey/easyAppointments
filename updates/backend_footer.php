<?php
/**
 * Local variables.
 *
 * @var string $user_display_name
 */
?>
<div id="footer" class="d-lg-flex justify-content-lg-start align-items-center p-2 text-center text-lg-left mt-auto bg-white border-top">
    <div class="mb-2 me-lg-4 mb-lg-0 d-flex align-items-center justify-content-center">
        <img class="me-2" src="<?= base_url('assets/img/2.svg') ?>" 
             alt="GENKEY Logo" 
             style="height: 22px; width: auto;">

        <a href="https://genkey.com" class="fw-bold text-decoration-none text-dark me-2">GENKEY</a>

        <span class="badge bg-light text-muted border">v<?= config('version') ?></span>
    </div>

    <div class="mb-2 me-lg-4 mb-lg-0 small text-muted">
        &copy; <?= date('Y') ?> 
        <span class="mx-1">|</span>
        <?= lang('licensed_under') ?>
        <a href="https://www.gnu.org/licenses/gpl-3.0.en.html" class="text-secondary">GPL-3.0</a>
    </div>

    <div class="mb-2 me-lg-4 mb-lg-0">
        <span id="select-language" class="badge bg-dark" style="cursor: pointer;">
            <i class="fas fa-language me-2"></i>
            <?= ucfirst(config('language')) ?>
        </span>
    </div>

    <div class="ms-lg-auto small">
        <strong id="footer-user-display-name" class="text-secondary">
            <i class="far fa-user-circle me-1"></i>
            <?= lang('hello') . ', ' . e($user_display_name) ?>!
        </strong>
    </div>
</div>