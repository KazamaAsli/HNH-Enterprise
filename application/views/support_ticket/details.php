<section class="main-content-wrapper">
    <?php
    $this->load->view('sales_document/alerts');
    $encrypted_id = $this->custom->encrypt_decrypt($item->id, 'encrypt');
    $status_badge = 'ticket-badge-' . strtolower(str_replace(' ', '-', $item->status));
    $priority_badge = 'priority-badge-' . strtolower($item->priority);
    ?>

    <section class="content-header">
        <div class="row align-items-center">
            <div class="col-sm-12 col-md-6"><h3 class="top-left-header"><?php echo lang('ticket_details'); ?></h3></div>
            <div class="col-sm-12 col-md-6 sales-document-header-actions">
                <a href="<?php echo base_url(); ?>Support_ticket/addEdit/<?php echo escape_output($encrypted_id); ?>" class="btn bg-blue-btn" <?php echo checkAccess('509', 'update') ? '' : 'style="display:none"'; ?>><i data-feather="edit"></i> <?php echo lang('edit'); ?></a>
                <a href="<?php echo base_url(); ?>Support_ticket/index" class="btn btn-default"><i data-feather="arrow-left"></i> <?php echo lang('back'); ?></a>
            </div>
        </div>
    </section>

    <div class="box-wrapper"><div class="table-box">
        <div class="row m-2 align-items-center">
            <div class="col-sm-12 col-md-8"><h4 class="box-title mb-0"><i data-feather="life-buoy"></i> <?php echo lang('ticket_number'); ?>: <b><?php echo escape_output($item->ticket_no); ?></b></h4></div>
            <div class="col-sm-12 col-md-4 text-md-end">
                <span class="badge sales-document-badge <?php echo escape_output($priority_badge); ?> me-1"><?php echo lang('priority_' . strtolower($item->priority)); ?></span>
                <span class="badge sales-document-badge <?php echo escape_output($status_badge); ?>"><?php echo lang('ticket_status_' . strtolower(str_replace(' ', '_', $item->status))); ?></span>
                <?php if (checkAccess('509', 'update')): ?>
                <button type="button" class="btn btn-sm btn-secondary ms-1" data-bs-toggle="modal" data-bs-target="#ticketStatusModal"><i data-feather="refresh-cw"></i></button>
                <?php endif; ?>
            </div>
        </div>
        <div class="row m-2">
            <div class="col-sm-12 col-md-4 mb-2"><label class="text-muted small"><?php echo lang('ticket_subject'); ?></label><div><b><?php echo escape_output($item->subject); ?></b></div></div>
            <div class="col-sm-12 col-md-4 mb-2"><label class="text-muted small"><?php echo lang('requester'); ?></label><div><b><?php echo escape_output($item->requester_name ?: '-'); ?></b></div></div>
            <div class="col-sm-12 col-md-4 mb-2"><label class="text-muted small"><?php echo lang('assignee'); ?></label><div><b><?php echo escape_output($item->assignee_name ?: '-'); ?></b></div></div>
            <div class="col-sm-12 col-md-3 mb-2"><label class="text-muted small"><?php echo lang('customer'); ?></label><div><b><?php echo escape_output($item->customer_name ?: '-'); ?></b></div></div>
            <div class="col-sm-12 col-md-3 mb-2"><label class="text-muted small"><?php echo lang('project'); ?></label><div><b><?php echo $item->project_id ? lang('linked') : '-'; ?></b></div></div>
            <div class="col-sm-12 col-md-3 mb-2"><label class="text-muted small"><?php echo lang('warranty'); ?></label><div><b><?php echo $item->warranty_id ? lang('linked') : '-'; ?></b></div></div>
            <div class="col-sm-12 col-md-3 mb-2"><label class="text-muted small"><?php echo lang('sla_term'); ?></label><div><b><?php echo escape_output($item->sla_name ?: '-'); ?></b></div></div>
            <div class="col-sm-12 col-md-3 mb-2"><label class="text-muted small"><?php echo lang('sla_response_due'); ?></label><div><b><?php echo $item->sla_response_due ? escape_output(date('d M Y H:i', strtotime($item->sla_response_due))) : '-'; ?></b></div></div>
            <div class="col-sm-12 col-md-3 mb-2"><label class="text-muted small"><?php echo lang('sla_resolution_due'); ?></label><div><b><?php echo $item->sla_resolution_due ? escape_output(date('d M Y H:i', strtotime($item->sla_resolution_due))) : '-'; ?></b></div></div>
            <div class="col-sm-12 col-md-3 mb-2"><label class="text-muted small"><?php echo lang('sla_status'); ?></label><div><b><?php echo sla_status_badge($item); ?></b></div></div>
            <div class="col-sm-12 col-md-3 mb-2"><label class="text-muted small"><?php echo lang('resolved_date'); ?></label><div><b><?php echo $item->resolved_date ? escape_output(date('d M Y H:i', strtotime($item->resolved_date))) : '-'; ?></b></div></div>
            <?php if ($item->resolution): ?><div class="col-sm-12"><label class="text-muted small"><?php echo lang('resolution'); ?></label><div><?php echo escape_output($item->resolution); ?></div></div><?php endif; ?>
            <div class="col-sm-12 col-md-3 mb-2"><label class="text-muted small"><?php echo lang('closed_date'); ?></label><div><b><?php echo $item->closed_date ? escape_output(date('d M Y H:i', strtotime($item->closed_date))) : '-'; ?></b></div></div>
            <?php if ($item->description): ?><div class="col-sm-12"><label class="text-muted small"><?php echo lang('description'); ?></label><div><?php echo escape_output($item->description); ?></div></div><?php endif; ?>
        </div>
    </div></div>

    <?php if (checkAccess('509', 'update')): ?>
    <div class="modal fade" id="ticketStatusModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document"><div class="modal-content">
            <?php echo form_open(base_url('Support_ticket/updateStatus/' . $encrypted_id), array('data-sales-document-form' => '')); ?>
            <div class="modal-header"><h5 class="modal-title"><i data-feather="refresh-cw"></i> <?php echo lang('change_ticket_status'); ?></h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
            <div class="modal-body">
                <label><?php echo lang('status'); ?> <span class="text-danger">*</span></label>
                <select name="status" class="form-control select2">
                    <?php foreach (array('Open', 'In Progress', 'Resolved', 'Closed') as $status): ?>
                        <option value="<?php echo escape_output($status); ?>" <?php echo $item->status === $status ? 'selected' : ''; ?>><?php echo lang('ticket_status_' . strtolower(str_replace(' ', '_', $status))); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-default" data-bs-dismiss="modal"><?php echo lang('close'); ?></button><button type="submit" class="btn btn-primary" data-loading-text="<?php echo lang('processing'); ?>"><?php echo lang('submit'); ?></button></div>
            <?php echo form_close(); ?>
        </div></div>
    </div>
    <?php endif; ?>

    <div class="box-wrapper mt-3"><div class="table-box"><div class="row m-2"><div class="col-sm-12"><h4 class="box-title"><i data-feather="clock"></i> <?php echo lang('ticket_history'); ?></h4></div></div>
        <div class="table-responsive"><table class="table"><thead><tr><th><?php echo lang('date'); ?></th><th><?php echo lang('action'); ?></th><th><?php echo lang('notes'); ?></th><th><?php echo lang('changed_by'); ?></th></tr></thead><tbody>
        <?php foreach ($logs as $log): ?><tr><td><?php echo escape_output(date('d M Y H:i', strtotime($log->changed_date))); ?></td><td><span class="badge sales-document-badge bg-secondary"><?php echo escape_output($log->action); ?></span></td><td><?php echo escape_output($log->notes ?: '-'); ?></td><td><?php echo escape_output($log->changed_by_name ?: '-'); ?></td></tr><?php endforeach; ?>
        <?php if (empty($logs)): ?><?php $this->load->view('sales_document/empty_table', array('colspan' => 4, 'title' => lang('no_history_title'), 'message' => lang('no_history_message'), 'icon' => 'clock')); ?><?php endif; ?>
        </tbody></table></div>
    </div></div>
</section>

<?php $this->view('common/footer_js'); ?>
