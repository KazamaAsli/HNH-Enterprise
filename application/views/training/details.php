<section class="main-content-wrapper">
    <?php
    $this->load->view('sales_document/alerts');
    $encrypted_id = $this->custom->encrypt_decrypt($item->id, 'encrypt');
    $status_badge = 'training-badge-' . strtolower(str_replace(' ', '-', $item->status));
    ?>

    <section class="content-header">
        <div class="row align-items-center">
            <div class="col-sm-12 col-md-6"><h3 class="top-left-header"><?php echo lang('training_details'); ?></h3></div>
            <div class="col-sm-12 col-md-6 sales-document-header-actions">
                <a href="<?php echo base_url(); ?>Training/addEdit/<?php echo escape_output($encrypted_id); ?>" class="btn bg-blue-btn" <?php echo checkAccess('492', 'update') ? '' : 'style="display:none"'; ?>><i data-feather="edit"></i> <?php echo lang('edit'); ?></a>
                <a href="<?php echo base_url(); ?>Training/index" class="btn btn-default"><i data-feather="arrow-left"></i> <?php echo lang('back'); ?></a>
            </div>
        </div>
    </section>

    <div class="box-wrapper"><div class="table-box">
        <div class="row m-2 align-items-center">
            <div class="col-sm-12 col-md-8"><h4 class="box-title mb-0"><i data-feather="book-open"></i> <?php echo lang('training_number'); ?>: <b><?php echo escape_output($item->training_no); ?></b></h4></div>
            <div class="col-sm-12 col-md-4 text-md-end">
                <span class="badge sales-document-badge <?php echo escape_output($status_badge); ?>"><?php echo lang('training_status_' . strtolower(str_replace(' ', '_', $item->status))); ?></span>
                <?php if (checkAccess('492', 'update')): ?>
                <button type="button" class="btn btn-sm btn-secondary ms-1" data-bs-toggle="modal" data-bs-target="#trainingStatusModal"><i data-feather="refresh-cw"></i></button>
                <?php endif; ?>
            </div>
        </div>
        <div class="row m-2">
            <div class="col-sm-12 col-md-3 mb-2"><label class="text-muted small"><?php echo lang('training_title'); ?></label><div><b><?php echo escape_output($item->title); ?></b></div></div>
            <div class="col-sm-12 col-md-3 mb-2"><label class="text-muted small"><?php echo lang('customer'); ?></label><div><b><?php echo escape_output($item->customer_name ?: '-'); ?></b></div></div>
            <div class="col-sm-12 col-md-3 mb-2"><label class="text-muted small"><?php echo lang('project'); ?></label><div><b><?php echo escape_output($item->project_name ?: '-'); ?></b></div></div>
            <div class="col-sm-12 col-md-3 mb-2"><label class="text-muted small"><?php echo lang('sales_order'); ?></label><div><b><?php echo escape_output($item->sales_order_no ?: '-'); ?></b></div></div>
            <div class="col-sm-12 col-md-3 mb-2"><label class="text-muted small"><?php echo lang('trainer'); ?></label><div><b><?php echo escape_output($item->trainer_name ?: '-'); ?></b></div></div>
            <div class="col-sm-12 col-md-3 mb-2"><label class="text-muted small"><?php echo lang('location'); ?></label><div><b><?php echo escape_output($item->location ?: '-'); ?></b></div></div>
            <div class="col-sm-12 col-md-3 mb-2"><label class="text-muted small"><?php echo lang('schedule_start'); ?></label><div><b><?php echo $item->schedule_start ? escape_output(date('d M Y', strtotime($item->schedule_start))) : '-'; ?></b></div></div>
            <div class="col-sm-12 col-md-3 mb-2"><label class="text-muted small"><?php echo lang('schedule_end'); ?></label><div><b><?php echo $item->schedule_end ? escape_output(date('d M Y', strtotime($item->schedule_end))) : '-'; ?></b></div></div>
            <div class="col-sm-12 col-md-3 mb-2"><label class="text-muted small"><?php echo lang('duration'); ?></label><div><b><?php
                if ($item->schedule_start && $item->schedule_end) {
                    $days = (int)((strtotime($item->schedule_end) - strtotime($item->schedule_start)) / 86400) + 1;
                    echo escape_output($days . ' ' . lang('days'));
                } else {
                    echo '-'; 
                }
            ?></b></div></div>
            <?php if ($item->description): ?><div class="col-sm-12"><label class="text-muted small"><?php echo lang('description'); ?></label><div><?php echo escape_output($item->description); ?></div></div><?php endif; ?>
        </div>
    </div></div>

    <?php if (checkAccess('492', 'update')): ?>
    <div class="modal fade" id="trainingStatusModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document"><div class="modal-content">
            <?php echo form_open(base_url('Training/updateStatus/' . $encrypted_id), array('data-sales-document-form' => '')); ?>
            <div class="modal-header"><h5 class="modal-title"><i data-feather="refresh-cw"></i> <?php echo lang('change_training_status'); ?></h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
            <div class="modal-body">
                <label><?php echo lang('status'); ?> <span class="text-danger">*</span></label>
                <select name="status" class="form-control select2">
                    <?php foreach (array('Scheduled', 'In Progress', 'Completed', 'Cancelled') as $status): ?>
                        <option value="<?php echo escape_output($status); ?>" <?php echo $item->status === $status ? 'selected' : ''; ?>><?php echo lang('training_status_' . strtolower(str_replace(' ', '_', $status))); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-default" data-bs-dismiss="modal"><?php echo lang('close'); ?></button><button type="submit" class="btn btn-primary" data-loading-text="<?php echo lang('processing'); ?>"><?php echo lang('submit'); ?></button></div>
            <?php echo form_close(); ?>
        </div></div>
    </div>
    <?php endif; ?>

    <div class="box-wrapper mt-3"><div class="table-box">
        <div class="row m-2"><div class="col-sm-12 col-md-8"><h4 class="box-title"><i data-feather="users"></i> <?php echo lang('participants'); ?></h4></div>
            <div class="col-sm-12 col-md-4 text-md-end"><?php if (checkAccess('497', 'add')): ?><button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#participantModal"><i data-feather="plus"></i> <?php echo lang('add_participant'); ?></button><?php endif; ?></div>
        </div>
        <div class="table-responsive"><table class="table"><thead><tr><th><?php echo lang('sn'); ?></th><th><?php echo lang('participant'); ?></th><th><?php echo lang('attendance'); ?></th><th><?php echo lang('completion'); ?></th><th class="not-export-col"><?php echo lang('actions'); ?></th></tr></thead><tbody>
        <?php $number = 1; foreach ($participants as $participant): $p_encrypted_id = $this->custom->encrypt_decrypt($participant->id, 'encrypt'); ?>
            <tr>
                <td><?php echo escape_output($number++); ?></td>
                <td><b><?php echo escape_output($participant->participant_name ?: '-'); ?></b></td>
                <td><span class="badge sales-document-badge <?php echo $participant->attendance_status === 'Attended' ? 'bg-success' : ($participant->attendance_status === 'Absent' ? 'bg-danger' : 'bg-warning text-dark'); ?>"><?php echo lang('attendance_' . strtolower(str_replace(' ', '_', $participant->attendance_status))); ?></span></td>
                <td><span class="badge sales-document-badge <?php echo $participant->completion_status === 'Completed' ? 'bg-success' : ($participant->completion_status === 'Failed' ? 'bg-danger' : 'bg-secondary'); ?>"><?php echo lang('completion_' . strtolower($participant->completion_status)); ?></span></td>
                <td><div class="btn_group_wrap sales-document-actions">
                    <?php if (checkAccess('497', 'update')): ?>
                    <?php echo form_open(base_url('Training_participant/updateAttendance'), array('class' => 'd-inline', 'data-sales-document-form' => '')); ?><input type="hidden" name="id" value="<?php echo escape_output($p_encrypted_id); ?>"><select name="attendance_status" class="form-select form-select-sm ms-1" style="width:auto;display:inline-block" onchange="this.form.submit()">
                        <?php foreach (array('Pending', 'Attended', 'Absent') as $a_status): ?><option value="<?php echo escape_output($a_status); ?>" <?php echo $participant->attendance_status === $a_status ? 'selected' : ''; ?>><?php echo lang('attendance_' . strtolower(str_replace(' ', '_', $a_status))); ?></option><?php endforeach; ?>
                    </select><?php echo form_close(); ?>
                    <?php echo form_open(base_url('Training_participant/updateCompletion'), array('class' => 'd-inline', 'data-sales-document-form' => '')); ?><input type="hidden" name="id" value="<?php echo escape_output($p_encrypted_id); ?>"><select name="completion_status" class="form-select form-select-sm ms-1" style="width:auto;display:inline-block" onchange="this.form.submit()">
                        <?php foreach (array('Pending', 'Completed', 'Failed') as $c_status): ?><option value="<?php echo escape_output($c_status); ?>" <?php echo $participant->completion_status === $c_status ? 'selected' : ''; ?>><?php echo lang('completion_' . strtolower($c_status)); ?></option><?php endforeach; ?>
                    </select><?php echo form_close(); ?>
                    <?php endif; ?>
                    <?php if (checkAccess('497', 'delete')): ?>
                    <?php echo form_open(base_url('Training_participant/delete'), array('class' => 'd-inline', 'data-sales-document-form' => '')); ?><input type="hidden" name="id" value="<?php echo escape_output($p_encrypted_id); ?>"><button type="submit" class="btn btn-danger" onclick="return confirm('<?php echo lang('delete_confirm'); ?>')"><i class="fa-regular fa-trash-can"></i></button><?php echo form_close(); ?>
                    <?php endif; ?>
                </div></td>
            </tr>
        <?php endforeach; ?>
        <?php if (empty($participants)): ?><?php $this->load->view('sales_document/empty_table', array('colspan' => 5, 'title' => lang('no_participants_title'), 'message' => lang('no_participants_message'), 'icon' => 'users')); ?><?php endif; ?>
        </tbody></table></div>
    </div></div>

    <div class="box-wrapper mt-3"><div class="table-box">
        <div class="row m-2"><div class="col-sm-12 col-md-8"><h4 class="box-title"><i data-feather="check-square"></i> <?php echo lang('checklist'); ?></h4>
            <?php if ($checklist_progress['total'] > 0): ?><div class="mt-2"><div class="progress" style="max-width:320px"><div class="progress-bar" role="progressbar" style="width: <?php echo (int)$checklist_progress['percent']; ?>%" aria-valuenow="<?php echo (int)$checklist_progress['percent']; ?>" aria-valuemin="0" aria-valuemax="100"><?php echo (int)$checklist_progress['percent']; ?>%</div></div><small class="text-muted"><?php echo (int)$checklist_progress['done']; ?> / <?php echo (int)$checklist_progress['total']; ?> <?php echo lang('completed'); ?></small></div><?php endif; ?>
        </div>
            <div class="col-sm-12 col-md-4 text-md-end"><?php if (checkAccess('501', 'add')): ?><button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#checklistModal"><i data-feather="plus"></i> <?php echo lang('add_checklist_item'); ?></button><?php endif; ?></div>
        </div>
        <div class="table-responsive"><table class="table"><thead><tr><th><?php echo lang('sn'); ?></th><th><?php echo lang('checklist_item'); ?></th><th><?php echo lang('done'); ?></th><th class="not-export-col"><?php echo lang('actions'); ?></th></tr></thead><tbody>
        <?php $number = 1; foreach ($checklist as $item_check): $c_encrypted_id = $this->custom->encrypt_decrypt($item_check->id, 'encrypt'); ?>
            <tr>
                <td><?php echo escape_output($number++); ?></td>
                <td><b><?php echo escape_output($item_check->item_name); ?></b></td>
                <td><?php if ($item_check->is_checked): ?><span class="badge sales-document-badge bg-success"><i class="fa fa-check"></i> <?php echo lang('yes'); ?></span><?php else: ?><span class="badge sales-document-badge bg-secondary"><?php echo lang('no'); ?></span><?php endif; ?></td>
                <td><div class="btn_group_wrap sales-document-actions">
                    <?php if (checkAccess('501', 'update')): ?>
                    <?php echo form_open(base_url('Training_checklist/toggle'), array('class' => 'd-inline', 'data-sales-document-form' => '')); ?><input type="hidden" name="id" value="<?php echo escape_output($c_encrypted_id); ?>"><input type="hidden" name="is_checked" value="<?php echo $item_check->is_checked ? '0' : '1'; ?>"><button type="submit" class="btn btn-info" data-bs-toggle="tooltip" data-bs-original-title="<?php echo $item_check->is_checked ? lang('mark_undone') : lang('mark_done'); ?>"><i class="fa fa-check"></i></button><?php echo form_close(); ?>
                    <?php endif; ?>
                    <?php if (checkAccess('501', 'delete')): ?>
                    <?php echo form_open(base_url('Training_checklist/delete'), array('class' => 'd-inline', 'data-sales-document-form' => '')); ?><input type="hidden" name="id" value="<?php echo escape_output($c_encrypted_id); ?>"><button type="submit" class="btn btn-danger" onclick="return confirm('<?php echo lang('delete_confirm'); ?>')"><i class="fa-regular fa-trash-can"></i></button><?php echo form_close(); ?>
                    <?php endif; ?>
                </div></td>
            </tr>
        <?php endforeach; ?>
        <?php if (empty($checklist)): ?><?php $this->load->view('sales_document/empty_table', array('colspan' => 4, 'title' => lang('no_checklist_title'), 'message' => lang('no_checklist_message'), 'icon' => 'check-square')); ?><?php endif; ?>
        </tbody></table></div>
    </div></div>

    <div class="box-wrapper mt-3"><div class="table-box">
        <div class="row m-2"><div class="col-sm-12 col-md-8"><h4 class="box-title"><i data-feather="paperclip"></i> <?php echo lang('materials'); ?></h4></div>
            <div class="col-sm-12 col-md-4 text-md-end"><?php if (checkAccess('505', 'add')): ?><button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#materialModal"><i data-feather="upload"></i> <?php echo lang('upload_material'); ?></button><?php endif; ?></div>
        </div>
        <div class="table-responsive"><table class="table"><thead><tr><th><?php echo lang('sn'); ?></th><th><?php echo lang('file_name'); ?></th><th><?php echo lang('version'); ?></th><th><?php echo lang('file_type'); ?></th><th><?php echo lang('file_size'); ?></th><th><?php echo lang('uploaded_by'); ?></th><th><?php echo lang('uploaded_date'); ?></th><th class="not-export-col"><?php echo lang('actions'); ?></th></tr></thead><tbody>
        <?php $number = 1; foreach ($materials as $material): $m_encrypted_id = $this->custom->encrypt_decrypt($material->id, 'encrypt'); ?>
            <tr>
                <td><?php echo escape_output($number++); ?></td>
                <td><b><?php echo escape_output($material->original_name); ?></b></td>
                <td><span class="badge sales-document-badge bg-secondary">v<?php echo escape_output($material->version); ?></span></td>
                <td><?php echo escape_output($material->file_type ?: '-'); ?></td>
                <td><?php
                    $fs = (float)$material->file_size;
                    $size_label = $fs >= 1048576 ? number_format($fs / 1048576, 2) . ' MB' : ($fs >= 1024 ? number_format($fs / 1024, 1) . ' KB' : $fs . ' B');
                    echo escape_output($fs ? $size_label : '-');
                ?></td>
                <td><?php echo escape_output($material->uploaded_by_name ?: '-'); ?></td>
                <td><?php echo $material->uploaded_date ? escape_output(date('d M Y H:i', strtotime($material->uploaded_date))) : '-'; ?></td>
                <td><div class="btn_group_wrap sales-document-actions">
                    <?php if (checkAccess('505', 'view')): ?>
                    <a class="btn btn-info" href="<?php echo base_url(); ?>Training_material/download/<?php echo escape_output($m_encrypted_id); ?>" data-bs-toggle="tooltip" data-bs-original-title="<?php echo lang('download'); ?>"><i class="fa fa-download"></i></a>
                    <?php endif; ?>
                    <?php if (checkAccess('505', 'delete')): ?>
                    <?php echo form_open(base_url('Training_material/delete'), array('class' => 'd-inline', 'data-sales-document-form' => '')); ?><input type="hidden" name="id" value="<?php echo escape_output($m_encrypted_id); ?>"><button type="submit" class="btn btn-danger" onclick="return confirm('<?php echo lang('delete_confirm'); ?>')"><i class="fa-regular fa-trash-can"></i></button><?php echo form_close(); ?>
                    <?php endif; ?>
                </div></td>
            </tr>
        <?php endforeach; ?>
        <?php if (empty($materials)): ?><?php $this->load->view('sales_document/empty_table', array('colspan' => 8, 'title' => lang('no_materials_title'), 'message' => lang('no_materials_message'), 'icon' => 'paperclip')); ?><?php endif; ?>
        </tbody></table></div>
    </div></div>

    <?php if (checkAccess('497', 'add')): ?>
    <div class="modal fade" id="participantModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document"><div class="modal-content">
            <form method="post" action="<?php echo base_url(); ?>Training_participant/add" data-sales-document-form>
            <div class="modal-header"><h5 class="modal-title"><i data-feather="users"></i> <?php echo lang('add_participant'); ?></h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
            <div class="modal-body">
                <input type="hidden" name="training_id" value="<?php echo escape_output($encrypted_id); ?>">
                <div class="mb-2"><label><?php echo lang('participant'); ?> <span class="text-danger">*</span></label><select name="participant_id" class="form-control select2" required><option value=""><?php echo lang('select_participant'); ?></option><?php foreach ($users as $u): ?><option value="<?php echo escape_output($u->id); ?>"><?php echo escape_output($u->full_name); ?></option><?php endforeach; ?></select></div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-default" data-bs-dismiss="modal"><?php echo lang('close'); ?></button><button type="submit" class="btn btn-primary" data-loading-text="<?php echo lang('processing'); ?>"><?php echo lang('submit'); ?></button></div>
            </form>
        </div></div>
    </div>
    <?php endif; ?>

    <?php if (checkAccess('501', 'add')): ?>
    <div class="modal fade" id="checklistModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document"><div class="modal-content">
            <form method="post" action="<?php echo base_url(); ?>Training_checklist/add" data-sales-document-form>
            <div class="modal-header"><h5 class="modal-title"><i data-feather="check-square"></i> <?php echo lang('add_checklist_item'); ?></h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
            <div class="modal-body">
                <input type="hidden" name="training_id" value="<?php echo escape_output($encrypted_id); ?>">
                <div class="mb-2"><label><?php echo lang('checklist_item'); ?> <span class="text-danger">*</span></label><input type="text" name="item_name" class="form-control" required maxlength="200"></div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-default" data-bs-dismiss="modal"><?php echo lang('close'); ?></button><button type="submit" class="btn btn-primary" data-loading-text="<?php echo lang('processing'); ?>"><?php echo lang('submit'); ?></button></div>
            </form>
        </div></div>
    </div>
    <?php endif; ?>

    <div class="box-wrapper mt-3"><div class="table-box"><div class="row m-2"><div class="col-sm-12"><h4 class="box-title"><i data-feather="clock"></i> <?php echo lang('training_history'); ?></h4></div></div>
        <div class="table-responsive"><table class="table"><thead><tr><th><?php echo lang('date'); ?></th><th><?php echo lang('action'); ?></th><th><?php echo lang('notes'); ?></th><th><?php echo lang('changed_by'); ?></th></tr></thead><tbody>
        <?php foreach ($logs as $log): ?><tr><td><?php echo escape_output(date('d M Y H:i', strtotime($log->changed_date))); ?></td><td><span class="badge sales-document-badge bg-secondary"><?php echo escape_output($log->action); ?></span></td><td><?php echo escape_output($log->notes ?: '-'); ?></td><td><?php echo escape_output($log->changed_by_name ?: '-'); ?></td></tr><?php endforeach; ?>
        <?php if (empty($logs)): ?><?php $this->load->view('sales_document/empty_table', array('colspan' => 4, 'title' => lang('no_activity_title'), 'message' => lang('no_activity_message'), 'icon' => 'clock')); ?><?php endif; ?>
        </tbody></table></div>
    </div></div>

    <?php if (checkAccess('505', 'add')): ?>
    <div class="modal fade" id="materialModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document"><div class="modal-content">
            <?php echo form_open_multipart(base_url('Training_material/add'), array('data-sales-document-form' => '')); ?>
            <div class="modal-header"><h5 class="modal-title"><i data-feather="paperclip"></i> <?php echo lang('upload_material'); ?></h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
            <div class="modal-body">
                <input type="hidden" name="training_id" value="<?php echo escape_output($encrypted_id); ?>">
                <div class="mb-2"><label><?php echo lang('material_file'); ?> <span class="text-danger">*</span></label><input type="file" name="material_file" class="form-control" required></div>
                <small class="text-muted"><?php echo lang('material_allowed_types'); ?></small>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-default" data-bs-dismiss="modal"><?php echo lang('close'); ?></button><button type="submit" class="btn btn-primary" data-loading-text="<?php echo lang('processing'); ?>"><?php echo lang('upload_material'); ?></button></div>
            <?php echo form_close(); ?>
        </div></div>
    </div>
    <?php endif; ?>
</section>

<?php $this->view('common/footer_js'); ?>
