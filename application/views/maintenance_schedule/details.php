<section class="main-content-wrapper">
    <?php
    $this->load->view('sales_document/alerts');
    $encrypted_id = $this->custom->encrypt_decrypt($item->id, 'encrypt');
    $status_badge = 'maintenance-badge-' . strtolower(str_replace(' ', '-', $item->status));
    ?>

    <section class="content-header">
        <div class="row align-items-center">
            <div class="col-sm-12 col-md-6"><h3 class="top-left-header"><?php echo lang('maintenance_details'); ?></h3></div>
            <div class="col-sm-12 col-md-6 sales-document-header-actions">
                <a href="<?php echo base_url(); ?>Maintenance_schedule/addEdit/<?php echo escape_output($encrypted_id); ?>" class="btn bg-blue-btn" <?php echo checkAccess('522', 'update') ? '' : 'style="display:none"'; ?>><i data-feather="edit"></i> <?php echo lang('edit'); ?></a>
                <a href="<?php echo base_url(); ?>Maintenance_schedule/index" class="btn btn-default"><i data-feather="arrow-left"></i> <?php echo lang('back'); ?></a>
            </div>
        </div>
    </section>

    <div class="box-wrapper"><div class="table-box">
        <div class="row m-2 align-items-center">
            <div class="col-sm-12 col-md-8"><h4 class="box-title mb-0"><i data-feather="tool"></i> <?php echo lang('maintenance_number'); ?>: <b><?php echo escape_output($item->schedule_no); ?></b></h4></div>
            <div class="col-sm-12 col-md-4 text-md-end">
                <span class="badge sales-document-badge <?php echo $item->maintenance_type === 'Preventive' ? 'bg-success' : 'bg-warning text-dark'; ?>"><?php echo lang('maintenance_type_' . strtolower($item->maintenance_type)); ?></span>
                <span class="badge sales-document-badge <?php echo escape_output($status_badge); ?>"><?php echo lang('maintenance_status_' . strtolower(str_replace(' ', '_', $item->status))); ?></span>
                <?php if (checkAccess('522', 'update')): ?>
                <button type="button" class="btn btn-sm btn-secondary ms-1" data-bs-toggle="modal" data-bs-target="#maintenanceStatusModal"><i data-feather="refresh-cw"></i></button>
                <?php endif; ?>
            </div>
        </div>
        <div class="row m-2">
            <div class="col-sm-12 col-md-4 mb-2"><label class="text-muted small"><?php echo lang('maintenance_title'); ?></label><div><b><?php echo escape_output($item->title); ?></b></div></div>
            <div class="col-sm-12 col-md-4 mb-2"><label class="text-muted small"><?php echo lang('product_service'); ?></label><div><b><?php echo escape_output($item->product_service_name ?: '-'); ?></b></div></div>
            <div class="col-sm-12 col-md-4 mb-2"><label class="text-muted small"><?php echo lang('customer'); ?></label><div><b><?php echo escape_output($item->customer_name ?: '-'); ?></b></div></div>
            <div class="col-sm-12 col-md-4 mb-2"><label class="text-muted small"><?php echo lang('assignee'); ?></label><div><b><?php echo escape_output($item->assignee_name ?: '-'); ?></b></div></div>
            <div class="col-sm-12 col-md-4 mb-2"><label class="text-muted small"><?php echo lang('schedule_date'); ?></label><div><b><?php echo $item->schedule_date ? escape_output(date('d M Y', strtotime($item->schedule_date))) : '-'; ?></b></div></div>
            <div class="col-sm-12 col-md-4 mb-2"><label class="text-muted small"><?php echo lang('start_date'); ?></label><div><b><?php echo $item->start_date ? escape_output(date('d M Y', strtotime($item->start_date))) : '-'; ?></b></div></div>
            <div class="col-sm-12 col-md-4 mb-2"><label class="text-muted small"><?php echo lang('end_date'); ?></label><div><b><?php echo $item->end_date ? escape_output(date('d M Y', strtotime($item->end_date))) : '-'; ?></b></div></div>
            <?php if ($item->description): ?><div class="col-sm-12"><label class="text-muted small"><?php echo lang('description'); ?></label><div><?php echo escape_output($item->description); ?></div></div><?php endif; ?>
        </div>
    </div></div>

    <?php if (checkAccess('522', 'update')): ?>
    <div class="modal fade" id="maintenanceStatusModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document"><div class="modal-content">
            <?php echo form_open(base_url('Maintenance_schedule/updateStatus/' . $encrypted_id), array('data-sales-document-form' => '')); ?>
            <div class="modal-header"><h5 class="modal-title"><i data-feather="refresh-cw"></i> <?php echo lang('change_maintenance_status'); ?></h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
            <div class="modal-body">
                <label><?php echo lang('status'); ?> <span class="text-danger">*</span></label>
                <select name="status" class="form-control select2">
                    <?php foreach (array('Scheduled', 'In Progress', 'Completed', 'Cancelled') as $status): ?>
                        <option value="<?php echo escape_output($status); ?>" <?php echo $item->status === $status ? 'selected' : ''; ?>><?php echo lang('maintenance_status_' . strtolower(str_replace(' ', '_', $status))); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-default" data-bs-dismiss="modal"><?php echo lang('close'); ?></button><button type="submit" class="btn btn-primary" data-loading-text="<?php echo lang('processing'); ?>"><?php echo lang('submit'); ?></button></div>
            <?php echo form_close(); ?>
        </div></div>
    </div>
    <?php endif; ?>

    <div class="box-wrapper mt-3"><div class="table-box"><div class="row m-2"><div class="col-sm-12"><h4 class="box-title"><i data-feather="clock"></i> <?php echo lang('maintenance_history'); ?></h4></div></div>
        <div class="table-responsive"><table class="table"><thead><tr><th><?php echo lang('date'); ?></th><th><?php echo lang('action'); ?></th><th><?php echo lang('notes'); ?></th><th><?php echo lang('changed_by'); ?></th></tr></thead><tbody>
        <?php foreach ($logs as $log): ?><tr><td><?php echo escape_output(date('d M Y H:i', strtotime($log->changed_date))); ?></td><td><span class="badge sales-document-badge bg-secondary"><?php echo escape_output($log->action); ?></span></td><td><?php echo escape_output($log->notes ?: '-'); ?></td><td><?php echo escape_output($log->changed_by_name ?: '-'); ?></td></tr><?php endforeach; ?>
        <?php if (empty($logs)): ?><?php $this->load->view('sales_document/empty_table', array('colspan' => 4, 'title' => lang('no_history_title'), 'message' => lang('no_history_message'), 'icon' => 'clock')); ?><?php endif; ?>
        </tbody></table></div>
    </div></div>
</section>

<?php $this->view('common/footer_js'); ?>
