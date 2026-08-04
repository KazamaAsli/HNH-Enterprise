<tr>
    <td colspan="<?php echo escape_output($colspan); ?>" class="sales-document-empty text-center">
        <i data-feather="<?php echo escape_output(isset($icon) ? $icon : 'inbox'); ?>" aria-hidden="true"></i>
        <strong><?php echo escape_output($title); ?></strong>
        <span><?php echo escape_output($message); ?></span>
    </td>
</tr>
