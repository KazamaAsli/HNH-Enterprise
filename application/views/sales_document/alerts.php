<?php
$alerts = array(
    array('key' => 'exception', 'class' => 'success', 'icon' => 'check-circle'),
    array('key' => 'exception_er', 'class' => 'danger', 'icon' => 'alert-triangle'),
);
foreach ($alerts as $alert) {
    $message = $this->session->flashdata($alert['key']);
    if (!$message) {
        continue;
    }
    ?>
    <section class="alert-wrapper" role="alert">
        <div class="alert alert-<?php echo escape_output($alert['class']); ?> alert-dismissible fade show">
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            <div class="alert-body d-flex align-items-center gap-2">
                <i data-feather="<?php echo escape_output($alert['icon']); ?>" aria-hidden="true"></i>
                <p class="m-0"><?php echo escape_output($message); ?></p>
            </div>
        </div>
    </section>
    <?php
    unset($_SESSION[$alert['key']]);
}

if (!empty($inline_error)) {
    ?>
    <section class="alert-wrapper" role="alert">
        <div class="alert alert-danger">
            <div class="alert-body d-flex align-items-center gap-2">
                <i data-feather="alert-triangle" aria-hidden="true"></i>
                <p class="m-0"><?php echo escape_output($inline_error); ?></p>
            </div>
        </div>
    </section>
    <?php
}
