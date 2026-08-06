<section class="main-content-wrapper">
    <?php $this->load->view('sales_document/alerts'); ?>

    <section class="content-header">
        <div class="row">
            <div class="col-sm-12">
                <h3 class="top-left-header"><?php echo lang('maintenance_reminders'); ?></h3>
                <input type="hidden" class="datatable_name" data-title="<?php echo lang('maintenance_reminders'); ?>" data-id_name="datatable">
            </div>
        </div>
    </section>

    <div class="box-wrapper mt-3"><div class="table-box">
        <div class="row m-2"><div class="col-sm-12"><h4 class="box-title"><i data-feather="life-buoy"></i> <?php echo lang('sla_ticket_reminders'); ?></h4></div></div>
        <div class="table-responsive"><table id="datatable" class="table table-responsive"><thead><tr>
            <th class="ir_w_1"><?php echo lang('sn'); ?></th>
            <th><?php echo lang('ticket_number'); ?></th>
            <th><?php echo lang('ticket_subject'); ?></th>
            <th><?php echo lang('assignee'); ?></th>
            <th><?php echo lang('sla_term'); ?></th>
            <th><?php echo lang('sla_response_due'); ?></th>
            <th><?php echo lang('sla_resolution_due'); ?></th>
            <th class="ir_w5_txt_center not-export-col"><?php echo lang('actions'); ?></th>
        </tr></thead><tbody>
        <?php $number = count($ticket_reminders); foreach ($ticket_reminders as $ticket): $t_encrypted_id = $this->custom->encrypt_decrypt($ticket->id, 'encrypt'); ?>
            <tr>
                <td class="c_center"><?php echo escape_output($number--); ?></td>
                <td><b><?php echo escape_output($ticket->ticket_no); ?></b></td>
                <td><?php echo escape_output($ticket->subject); ?></td>
                <td><?php echo escape_output($ticket->assignee_name ?: '-'); ?></td>
                <td><?php echo escape_output($ticket->sla_name ?: '-'); ?></td>
                <td><?php echo $ticket->sla_response_due ? escape_output(date('d M Y H:i', strtotime($ticket->sla_response_due))) : '-'; ?></td>
                <td><?php echo $ticket->sla_resolution_due ? escape_output(date('d M Y H:i', strtotime($ticket->sla_resolution_due))) : '-'; ?></td>
                <td><div class="btn_group_wrap sales-document-actions">
                    <?php if (checkAccess('519', 'send')): ?>
                    <?php echo form_open(base_url('Maintenance_reminder/sendTicketReminder/' . $t_encrypted_id), array('class' => 'd-inline', 'data-sales-document-form' => '')); ?><button type="submit" class="btn btn-primary" data-loading-text="<?php echo lang('processing'); ?>" onclick="return confirm('<?php echo lang('send_reminder'); ?>?')"><i class="fa fa-envelope"></i> <?php echo lang('send_reminder'); ?></button><?php echo form_close(); ?>
                    <?php endif; ?>
                </div></td>
            </tr>
        <?php endforeach; ?>
        <?php if (empty($ticket_reminders)): ?><?php $this->load->view('sales_document/empty_table', array('colspan' => 8, 'title' => lang('no_ticket_reminders_title'), 'message' => lang('no_ticket_reminders_message'), 'icon' => 'life-buoy')); ?><?php endif; ?>
        </tbody></table></div>
    </div></div>

    <div class="box-wrapper mt-3"><div class="table-box">
        <div class="row m-2"><div class="col-sm-12"><h4 class="box-title"><i data-feather="shield"></i> <?php echo lang('warranty_expiry_reminders'); ?></h4></div></div>
        <div class="table-responsive"><table id="datatable2" class="table table-responsive"><thead><tr>
            <th class="ir_w_1"><?php echo lang('sn'); ?></th>
            <th><?php echo lang('warranty_number'); ?></th>
            <th><?php echo lang('product_service'); ?></th>
            <th><?php echo lang('customer'); ?></th>
            <th><?php echo lang('end_date'); ?></th>
            <th><?php echo lang('email'); ?></th>
            <th class="ir_w5_txt_center not-export-col"><?php echo lang('actions'); ?></th>
        </tr></thead><tbody>
        <?php $number = count($warranty_reminders); foreach ($warranty_reminders as $warranty): $w_encrypted_id = $this->custom->encrypt_decrypt($warranty->id, 'encrypt'); ?>
            <tr>
                <td class="c_center"><?php echo escape_output($number--); ?></td>
                <td><b><?php echo escape_output($warranty->warranty_no); ?></b></td>
                <td><?php echo escape_output($warranty->product_service_name ?: '-'); ?></td>
                <td><?php echo escape_output($warranty->customer_name ?: '-'); ?></td>
                <td><?php echo $warranty->end_date ? escape_output(date('d M Y', strtotime($warranty->end_date))) : '-'; ?></td>
                <td><?php echo escape_output($warranty->customer_email ?: '-'); ?></td>
                <td><div class="btn_group_wrap sales-document-actions">
                    <?php if (checkAccess('519', 'send') && $warranty->customer_email): ?>
                    <?php echo form_open(base_url('Maintenance_reminder/sendWarrantyReminder/' . $w_encrypted_id), array('class' => 'd-inline', 'data-sales-document-form' => '')); ?><button type="submit" class="btn btn-primary" data-loading-text="<?php echo lang('processing'); ?>" onclick="return confirm('<?php echo lang('send_reminder'); ?>?')"><i class="fa fa-envelope"></i> <?php echo lang('send_reminder'); ?></button><?php echo form_close(); ?>
                    <?php elseif (checkAccess('519', 'send')): ?>
                    <span class="text-muted small"><?php echo lang('customer_email_missing'); ?></span>
                    <?php endif; ?>
                </div></td>
            </tr>
        <?php endforeach; ?>
        <?php if (empty($warranty_reminders)): ?><?php $this->load->view('sales_document/empty_table', array('colspan' => 7, 'title' => lang('no_warranty_reminders_title'), 'message' => lang('no_warranty_reminders_message'), 'icon' => 'shield')); ?><?php endif; ?>
        </tbody></table></div>
    </div></div>

    <div class="box-wrapper mt-3"><div class="table-box">
        <div class="row m-2"><div class="col-sm-12"><h4 class="box-title"><i data-feather="book-open"></i> <?php echo lang('training_reminders'); ?></h4></div></div>
        <div class="table-responsive"><table id="datatable3" class="table table-responsive"><thead><tr>
            <th class="ir_w_1"><?php echo lang('sn'); ?></th>
            <th><?php echo lang('training_number'); ?></th>
            <th><?php echo lang('training_title'); ?></th>
            <th><?php echo lang('trainer'); ?></th>
            <th><?php echo lang('schedule_start'); ?></th>
            <th><?php echo lang('customer'); ?></th>
            <th class="ir_w5_txt_center not-export-col"><?php echo lang('actions'); ?></th>
        </tr></thead><tbody>
        <?php $number = count($training_reminders); foreach ($training_reminders as $training): $tr_encrypted_id = $this->custom->encrypt_decrypt($training->id, 'encrypt'); ?>
            <tr>
                <td class="c_center"><?php echo escape_output($number--); ?></td>
                <td><b><?php echo escape_output($training->training_no); ?></b></td>
                <td><?php echo escape_output($training->title); ?></td>
                <td><?php echo escape_output($training->trainer_name ?: '-'); ?></td>
                <td><?php echo $training->schedule_start ? escape_output(date('d M Y', strtotime($training->schedule_start))) : '-'; ?></td>
                <td><?php echo escape_output($training->customer_name ?: '-'); ?></td>
                <td><div class="btn_group_wrap sales-document-actions">
                    <?php if (checkAccess('519', 'send')): ?>
                    <?php echo form_open(base_url('Maintenance_reminder/sendTrainingReminder/' . $tr_encrypted_id), array('class' => 'd-inline', 'data-sales-document-form' => '')); ?><button type="submit" class="btn btn-primary" data-loading-text="<?php echo lang('processing'); ?>" onclick="return confirm('<?php echo lang('send_reminder'); ?>?')"><i class="fa fa-envelope"></i> <?php echo lang('send_reminder'); ?></button><?php echo form_close(); ?>
                    <?php endif; ?>
                </div></td>
            </tr>
        <?php endforeach; ?>
        <?php if (empty($training_reminders)): ?><?php $this->load->view('sales_document/empty_table', array('colspan' => 7, 'title' => lang('no_training_reminders_title'), 'message' => lang('no_training_reminders_message'), 'icon' => 'book-open')); ?><?php endif; ?>
        </tbody></table></div>
    </div></div>

    <div class="box-wrapper mt-3"><div class="table-box">
        <div class="row m-2"><div class="col-sm-12"><h4 class="box-title"><i data-feather="tool"></i> <?php echo lang('maintenance_reminders'); ?></h4></div></div>
        <div class="table-responsive"><table id="datatable4" class="table table-responsive"><thead><tr>
            <th class="ir_w_1"><?php echo lang('sn'); ?></th>
            <th><?php echo lang('maintenance_schedule_number'); ?></th>
            <th><?php echo lang('maintenance_title'); ?></th>
            <th><?php echo lang('maintenance_type'); ?></th>
            <th><?php echo lang('product_service'); ?></th>
            <th><?php echo lang('schedule_date'); ?></th>
            <th><?php echo lang('assignee'); ?></th>
            <th class="ir_w5_txt_center not-export-col"><?php echo lang('actions'); ?></th>
        </tr></thead><tbody>
        <?php $number = count($maintenance_reminders); foreach ($maintenance_reminders as $ms): $ms_encrypted_id = $this->custom->encrypt_decrypt($ms->id, 'encrypt'); ?>
            <tr>
                <td class="c_center"><?php echo escape_output($number--); ?></td>
                <td><b><?php echo escape_output($ms->schedule_no); ?></b></td>
                <td><?php echo escape_output($ms->title); ?></td>
                <td><?php echo lang('maintenance_type_' . strtolower($ms->maintenance_type)); ?></td>
                <td><?php echo escape_output($ms->product_service_name ?: '-'); ?></td>
                <td><?php echo $ms->schedule_date ? escape_output(date('d M Y', strtotime($ms->schedule_date))) : '-'; ?></td>
                <td><?php echo escape_output($ms->assignee_name ?: '-'); ?></td>
                <td><div class="btn_group_wrap sales-document-actions">
                    <?php if (checkAccess('519', 'send')): ?>
                    <?php echo form_open(base_url('Maintenance_reminder/sendMaintenanceReminder/' . $ms_encrypted_id), array('class' => 'd-inline', 'data-sales-document-form' => '')); ?><button type="submit" class="btn btn-primary" data-loading-text="<?php echo lang('processing'); ?>" onclick="return confirm('<?php echo lang('send_reminder'); ?>?')"><i class="fa fa-envelope"></i> <?php echo lang('send_reminder'); ?></button><?php echo form_close(); ?>
                    <?php endif; ?>
                </div></td>
            </tr>
        <?php endforeach; ?>
        <?php if (empty($maintenance_reminders)): ?><?php $this->load->view('sales_document/empty_table', array('colspan' => 8, 'title' => lang('no_maintenance_reminders_title'), 'message' => lang('no_maintenance_reminders_message'), 'icon' => 'tool')); ?><?php endif; ?>
        </tbody></table></div>
    </div></div>
</section>

<?php $this->view('common/footer_js'); ?>
