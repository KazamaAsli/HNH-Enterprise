<section class="main-content-wrapper">
    <?php
    $this->load->view('sales_document/alerts');
    $company = getCompanyInfo();
    $encrypted_id = $this->custom->encrypt_decrypt($item->id, 'encrypt');
    $status_badge = 'project-badge-' . strtolower(str_replace(' ', '-', $item->status));
    ?>

    <section class="content-header">
        <div class="row align-items-center">
            <div class="col-sm-12 col-md-6"><h3 class="top-left-header"><?php echo lang('project_details'); ?></h3></div>
            <div class="col-sm-12 col-md-6 sales-document-header-actions">
                <a href="<?php echo base_url(); ?>Project/addEdit/<?php echo escape_output($encrypted_id); ?>" class="btn bg-blue-btn" <?php echo checkAccess('475', 'update') ? '' : 'style="display:none"'; ?>><i data-feather="edit"></i> <?php echo lang('edit'); ?></a>
                <a href="<?php echo base_url(); ?>Project/index" class="btn btn-default"><i data-feather="arrow-left"></i> <?php echo lang('back'); ?></a>
            </div>
        </div>
    </section>

    <div class="box-wrapper"><div class="table-box">
        <div class="row m-2 align-items-center">
            <div class="col-sm-12 col-md-8"><h4 class="box-title mb-0"><i data-feather="briefcase"></i> <?php echo lang('project_number'); ?>: <b><?php echo escape_output($item->project_no); ?></b></h4></div>
            <div class="col-sm-12 col-md-4 text-md-end">
                <span class="badge sales-document-badge <?php echo escape_output($status_badge); ?>"><?php echo lang('project_status_' . strtolower(str_replace(' ', '_', $item->status))); ?></span>
                <?php if (checkAccess('475', 'update')): ?>
                <button type="button" class="btn btn-sm btn-secondary ms-1" data-bs-toggle="modal" data-bs-target="#projectStatusModal"><i data-feather="refresh-cw"></i></button>
                <?php endif; ?>
            </div>
        </div>
        <div class="row m-2">
            <div class="col-sm-12 col-md-3 mb-2"><label class="text-muted small"><?php echo lang('project_name'); ?></label><div><b><?php echo escape_output($item->project_name); ?></b></div></div>
            <div class="col-sm-12 col-md-3 mb-2"><label class="text-muted small"><?php echo lang('customer'); ?></label><div><b><?php echo escape_output($item->customer_name ?: '-'); ?></b></div></div>
            <div class="col-sm-12 col-md-3 mb-2"><label class="text-muted small"><?php echo lang('internal_pic'); ?></label><div><b><?php echo escape_output($item->pic_name ?: '-'); ?></b></div></div>
            <div class="col-sm-12 col-md-3 mb-2"><label class="text-muted small"><?php echo lang('sales_order_reference'); ?></label><div>
                <?php if (!empty($item->sales_order_id)): ?><a href="<?php echo base_url(); ?>SalesOrder/details/<?php echo escape_output($this->custom->encrypt_decrypt($item->sales_order_id, 'encrypt')); ?>"><b><?php echo escape_output($item->sales_order_no); ?></b></a><?php else: ?><span>-</span><?php endif; ?>
            </div></div>
            <div class="col-sm-12 col-md-3 mb-2"><label class="text-muted small"><?php echo lang('start_date'); ?></label><div><b><?php echo $item->start_date ? escape_output(date('d M Y', strtotime($item->start_date))) : '-'; ?></b></div></div>
            <div class="col-sm-12 col-md-3 mb-2"><label class="text-muted small"><?php echo lang('target_completion_date'); ?></label><div><b><?php echo $item->target_completion_date ? escape_output(date('d M Y', strtotime($item->target_completion_date))) : '-'; ?></b></div></div>
            <div class="col-sm-12 col-md-3 mb-2"><label class="text-muted small"><?php echo lang('actual_completion_date'); ?></label><div><b><?php echo $item->actual_completion_date ? escape_output(date('d M Y', strtotime($item->actual_completion_date))) : '-'; ?></b></div></div>
            <div class="col-sm-12 col-md-3 mb-2"><label class="text-muted small"><?php echo lang('progress'); ?></label>
                <div class="progress project-progress-cell"><div class="progress-bar" role="progressbar" style="width: <?php echo escape_output($item->progress_percent); ?>%;" aria-valuenow="<?php echo escape_output($item->progress_percent); ?>" aria-valuemin="0" aria-valuemax="100"><?php echo escape_output($item->progress_percent); ?>%</div></div>
            </div>
            <div class="col-sm-12 col-md-4 mb-2"><label class="text-muted small"><?php echo lang('budget'); ?></label><div><b><?php echo escape_output(formatAmountForCompany($item->budget, $company)); ?></b></div></div>
            <div class="col-sm-12 col-md-4 mb-2"><label class="text-muted small"><?php echo lang('spent'); ?></label><div class="text-danger"><b><?php echo escape_output(formatAmountForCompany($item->spent_amount, $company)); ?></b></div></div>
            <div class="col-sm-12 col-md-4 mb-2"><label class="text-muted small"><?php echo lang('budget_remaining'); ?></label><div class="<?php echo ((float)$item->budget - (float)$item->spent_amount) < 0 ? 'text-danger' : 'text-success'; ?>"><b><?php echo escape_output(formatAmountForCompany((float)$item->budget - (float)$item->spent_amount, $company)); ?></b></div></div>
            <?php if ($item->description): ?><div class="col-sm-12"><label class="text-muted small"><?php echo lang('description'); ?></label><div><?php echo escape_output($item->description); ?></div></div><?php endif; ?>
        </div>
    </div></div>

    <?php if (checkAccess('475', 'update')): ?>
    <div class="modal fade" id="projectStatusModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document"><div class="modal-content">
            <?php echo form_open(base_url('Project/updateStatus/' . $encrypted_id), array('data-sales-document-form' => '')); ?>
            <div class="modal-header"><h5 class="modal-title"><i data-feather="refresh-cw"></i> <?php echo lang('change_project_status'); ?></h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
            <div class="modal-body">
                <label><?php echo lang('status'); ?> <span class="text-danger">*</span></label>
                <select name="status" class="form-control select2">
                    <?php foreach (array('Not Started', 'In Progress', 'On Hold', 'Completed', 'Cancelled') as $status): ?>
                        <option value="<?php echo escape_output($status); ?>" <?php echo $item->status === $status ? 'selected' : ''; ?>><?php echo lang('project_status_' . strtolower(str_replace(' ', '_', $status))); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-default" data-bs-dismiss="modal"><?php echo lang('close'); ?></button><button type="submit" class="btn btn-primary" data-loading-text="<?php echo lang('processing'); ?>"><?php echo lang('submit'); ?></button></div>
            <?php echo form_close(); ?>
        </div></div>
    </div>
    <?php endif; ?>

    <div class="box-wrapper mt-3"><div class="table-box">
        <div class="row m-2"><div class="col-sm-12 col-md-8"><h4 class="box-title"><i data-feather="flag"></i> <?php echo lang('milestones'); ?></h4></div>
            <div class="col-sm-12 col-md-4 text-md-end"><?php if (checkAccess('480', 'add')): ?><button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#milestoneModal"><i data-feather="plus"></i> <?php echo lang('add_milestone'); ?></button><?php endif; ?></div>
        </div>
        <div class="table-responsive"><table class="table"><thead><tr><th><?php echo lang('sn'); ?></th><th><?php echo lang('milestone_name'); ?></th><th><?php echo lang('description'); ?></th><th><?php echo lang('due_date'); ?></th><th><?php echo lang('status'); ?></th><th class="not-export-col"><?php echo lang('actions'); ?></th></tr></thead><tbody>
        <?php $number = 1; foreach ($milestones as $milestone): $m_encrypted_id = $this->custom->encrypt_decrypt($milestone->id, 'encrypt'); ?>
            <tr>
                <td><?php echo escape_output($number++); ?></td>
                <td><b><?php echo escape_output($milestone->milestone_name); ?></b></td>
                <td><?php echo escape_output($milestone->description ?: '-'); ?></td>
                <td><?php echo $milestone->due_date ? escape_output(date('d M Y', strtotime($milestone->due_date))) : '-'; ?></td>
                <td><span class="badge sales-document-badge <?php echo $milestone->status === 'Achieved' ? 'bg-success' : ($milestone->status === 'Skipped' ? 'bg-secondary' : 'bg-warning text-dark'); ?>"><?php echo lang('milestone_status_' . strtolower(str_replace(' ', '_', $milestone->status))); ?></span></td>
                <td><div class="btn_group_wrap sales-document-actions">
                    <?php if (checkAccess('480', 'update')): ?>
                    <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#milestoneModal" data-id="<?php echo escape_output($m_encrypted_id); ?>" data-name="<?php echo escape_output($milestone->milestone_name); ?>" data-description="<?php echo escape_output($milestone->description); ?>" data-due="<?php echo escape_output($milestone->due_date); ?>"><i class="far fa-edit"></i></button>
                    <?php echo form_open(base_url('Project_milestone/updateStatus'), array('class' => 'd-inline', 'data-sales-document-form' => '')); ?><input type="hidden" name="id" value="<?php echo escape_output($m_encrypted_id); ?>"><select name="status" class="form-select form-select-sm ms-1" style="width:auto;display:inline-block" onchange="this.form.submit()">
                        <?php foreach (array('Pending', 'Achieved', 'Skipped') as $m_status): ?><option value="<?php echo escape_output($m_status); ?>" <?php echo $milestone->status === $m_status ? 'selected' : ''; ?>><?php echo lang('milestone_status_' . strtolower(str_replace(' ', '_', $m_status))); ?></option><?php endforeach; ?>
                    </select><?php echo form_close(); ?>
                    <?php endif; ?>
                    <?php if (checkAccess('480', 'delete')): ?>
                    <?php echo form_open(base_url('Project_milestone/delete'), array('class' => 'd-inline', 'data-sales-document-form' => '')); ?><input type="hidden" name="id" value="<?php echo escape_output($m_encrypted_id); ?>"><button type="submit" class="btn btn-danger" onclick="return confirm('<?php echo lang('delete_confirm'); ?>')"><i class="fa-regular fa-trash-can"></i></button><?php echo form_close(); ?>
                    <?php endif; ?>
                </div></td>
            </tr>
        <?php endforeach; ?>
        <?php if (empty($milestones)): ?><?php $this->load->view('sales_document/empty_table', array('colspan' => 6, 'title' => lang('no_milestones_title'), 'message' => lang('no_milestones_message'), 'icon' => 'flag')); ?><?php endif; ?>
        </tbody></table></div>
    </div></div>

    <div class="box-wrapper mt-3"><div class="table-box">
        <div class="row m-2"><div class="col-sm-12 col-md-8"><h4 class="box-title"><i data-feather="check-square"></i> <?php echo lang('tasks'); ?></h4></div>
            <div class="col-sm-12 col-md-4 text-md-end"><?php if (checkAccess('484', 'add')): ?><button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#taskModal"><i data-feather="plus"></i> <?php echo lang('add_task'); ?></button><?php endif; ?></div>
        </div>
        <div class="table-responsive"><table class="table"><thead><tr><th><?php echo lang('sn'); ?></th><th><?php echo lang('task_name'); ?></th><th><?php echo lang('milestone'); ?></th><th><?php echo lang('internal_pic'); ?></th><th><?php echo lang('status'); ?></th><th><?php echo lang('progress'); ?></th><th><?php echo lang('due_date'); ?></th><th class="not-export-col"><?php echo lang('actions'); ?></th></tr></thead><tbody>
        <?php $number = 1; foreach ($tasks as $task): $t_encrypted_id = $this->custom->encrypt_decrypt($task->id, 'encrypt'); ?>
            <tr>
                <td><?php echo escape_output($number++); ?></td>
                <td><b><?php echo escape_output($task->task_name); ?></b></td>
                <td><?php echo escape_output($task->milestone_name ?: '-'); ?></td>
                <td><?php echo escape_output($task->pic_name ?: '-'); ?></td>
                <td><span class="badge sales-document-badge <?php echo $task->status === 'Done' ? 'bg-success' : ($task->status === 'Blocked' ? 'bg-danger' : ($task->status === 'In Progress' ? 'bg-primary' : 'bg-secondary')); ?>"><?php echo lang('task_status_' . strtolower(str_replace(' ', '_', $task->status))); ?></span></td>
                <td><div class="progress project-progress-cell" style="min-width:80px;"><div class="progress-bar" role="progressbar" style="width: <?php echo escape_output($task->progress_percent); ?>%;"><?php echo escape_output($task->progress_percent); ?>%</div></div></td>
                <td><?php echo $task->due_date ? escape_output(date('d M Y', strtotime($task->due_date))) : '-'; ?></td>
                <td><div class="btn_group_wrap sales-document-actions">
                    <?php if (checkAccess('484', 'update')): ?>
                    <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#taskModal" data-id="<?php echo escape_output($t_encrypted_id); ?>" data-name="<?php echo escape_output($task->task_name); ?>" data-description="<?php echo escape_output($task->description); ?>" data-milestone="<?php echo escape_output($task->milestone_id ?: ''); ?>" data-pic="<?php echo escape_output($task->pic_id ?: ''); ?>" data-status="<?php echo escape_output($task->status); ?>" data-progress="<?php echo escape_output($task->progress_percent); ?>" data-start="<?php echo escape_output($task->start_date); ?>" data-due="<?php echo escape_output($task->due_date); ?>"><i class="far fa-edit"></i></button>
                    <?php echo form_open(base_url('Project_task/updateStatus'), array('class' => 'd-inline', 'data-sales-document-form' => '')); ?><input type="hidden" name="id" value="<?php echo escape_output($t_encrypted_id); ?>"><select name="status" class="form-select form-select-sm ms-1" style="width:auto;display:inline-block" onchange="this.form.submit()">
                        <?php foreach (array('To Do', 'In Progress', 'Done', 'Blocked') as $t_status): ?><option value="<?php echo escape_output($t_status); ?>" <?php echo $task->status === $t_status ? 'selected' : ''; ?>><?php echo lang('task_status_' . strtolower(str_replace(' ', '_', $t_status))); ?></option><?php endforeach; ?>
                    </select><?php echo form_close(); ?>
                    <?php endif; ?>
                    <?php if (checkAccess('484', 'delete')): ?>
                    <?php echo form_open(base_url('Project_task/delete'), array('class' => 'd-inline', 'data-sales-document-form' => '')); ?><input type="hidden" name="id" value="<?php echo escape_output($t_encrypted_id); ?>"><button type="submit" class="btn btn-danger" onclick="return confirm('<?php echo lang('delete_confirm'); ?>')"><i class="fa-regular fa-trash-can"></i></button><?php echo form_close(); ?>
                    <?php endif; ?>
                </div></td>
            </tr>
        <?php endforeach; ?>
        <?php if (empty($tasks)): ?><?php $this->load->view('sales_document/empty_table', array('colspan' => 8, 'title' => lang('no_tasks_title'), 'message' => lang('no_tasks_message'), 'icon' => 'check-square')); ?><?php endif; ?>
        </tbody></table></div>
    </div></div>

    <div class="box-wrapper mt-3"><div class="table-box">
        <div class="row m-2"><div class="col-sm-12 col-md-8"><h4 class="box-title"><i data-feather="paperclip"></i> <?php echo lang('attachments'); ?></h4></div>
            <div class="col-sm-12 col-md-4 text-md-end"><?php if (checkAccess('488', 'add')): ?><button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#attachmentModal"><i data-feather="upload"></i> <?php echo lang('upload_attachment'); ?></button><?php endif; ?></div>
        </div>
        <div class="table-responsive"><table class="table"><thead><tr><th><?php echo lang('sn'); ?></th><th><?php echo lang('file_name'); ?></th><th><?php echo lang('file_type'); ?></th><th><?php echo lang('file_size'); ?></th><th><?php echo lang('uploaded_by'); ?></th><th><?php echo lang('uploaded_date'); ?></th><th class="not-export-col"><?php echo lang('actions'); ?></th></tr></thead><tbody>
        <?php $number = 1; foreach ($attachments as $attachment): $a_encrypted_id = $this->custom->encrypt_decrypt($attachment->id, 'encrypt'); ?>
            <tr>
                <td><?php echo escape_output($number++); ?></td>
                <td><b><?php echo escape_output($attachment->original_name); ?></b></td>
                <td><?php echo escape_output($attachment->file_type ?: '-'); ?></td>
                <td><?php
                    // file_size is stored in bytes
                    $fs = (float)$attachment->file_size;
                    $size_label = $fs >= 1048576 ? number_format($fs / 1048576, 2) . ' MB' : ($fs >= 1024 ? number_format($fs / 1024, 1) . ' KB' : $fs . ' B');
                    echo escape_output($fs ? $size_label : '-');
                ?></td>
                <td><?php echo escape_output($attachment->uploaded_by_name ?: '-'); ?></td>
                <td><?php echo $attachment->uploaded_date ? escape_output(date('d M Y H:i', strtotime($attachment->uploaded_date))) : '-'; ?></td>
                <td><div class="btn_group_wrap sales-document-actions">
                    <?php if (checkAccess('488', 'view')): ?>
                    <a class="btn btn-info" href="<?php echo base_url(); ?>Project_attachment/download/<?php echo escape_output($a_encrypted_id); ?>" data-bs-toggle="tooltip" data-bs-original-title="<?php echo lang('download'); ?>"><i class="fa fa-download"></i></a>
                    <?php endif; ?>
                    <?php if (checkAccess('488', 'delete')): ?>
                    <?php echo form_open(base_url('Project_attachment/delete'), array('class' => 'd-inline', 'data-sales-document-form' => '')); ?><input type="hidden" name="id" value="<?php echo escape_output($a_encrypted_id); ?>"><button type="submit" class="btn btn-danger" onclick="return confirm('<?php echo lang('delete_confirm'); ?>')"><i class="fa-regular fa-trash-can"></i></button><?php echo form_close(); ?>
                    <?php endif; ?>
                </div></td>
            </tr>
        <?php endforeach; ?>
        <?php if (empty($attachments)): ?><?php $this->load->view('sales_document/empty_table', array('colspan' => 7, 'title' => lang('no_attachments_title'), 'message' => lang('no_attachments_message'), 'icon' => 'paperclip')); ?><?php endif; ?>
        </tbody></table></div>
    </div></div>

    <div class="box-wrapper mt-3"><div class="table-box"><div class="row m-2"><div class="col-sm-12"><h4 class="box-title"><i data-feather="clock"></i> <?php echo lang('timeline'); ?></h4></div></div>
        <div class="table-responsive"><table class="table"><thead><tr><th><?php echo lang('date'); ?></th><th><?php echo lang('action'); ?></th><th><?php echo lang('notes'); ?></th><th><?php echo lang('changed_by'); ?></th></tr></thead><tbody>
        <?php foreach ($timeline as $event): ?><tr><td><?php echo escape_output(date('d M Y H:i', strtotime($event->changed_date))); ?></td><td><span class="badge sales-document-badge bg-secondary"><?php echo escape_output($event->action); ?></span></td><td><?php echo escape_output($event->notes ?: '-'); ?></td><td><?php echo escape_output($event->changed_by_name ?: '-'); ?></td></tr><?php endforeach; ?>
        <?php if (empty($timeline)): ?><?php $this->load->view('sales_document/empty_table', array('colspan' => 4, 'title' => lang('no_timeline_title'), 'message' => lang('no_timeline_message'), 'icon' => 'clock')); ?><?php endif; ?>
        </tbody></table></div>
    </div></div>

    <?php if (checkAccess('480', 'add')): ?>
    <div class="modal fade" id="milestoneModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document"><div class="modal-content">
            <form method="post" action="<?php echo base_url(); ?>Project_milestone/add" data-sales-document-form>
            <div class="modal-header"><h5 class="modal-title"><i data-feather="flag"></i> <span data-milestone-modal-title><?php echo lang('add_milestone'); ?></span></h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
            <div class="modal-body">
                <input type="hidden" name="project_id" value="<?php echo escape_output($encrypted_id); ?>">
                <input type="hidden" name="id" value="">
                <div class="mb-2"><label><?php echo lang('milestone_name'); ?> <span class="text-danger">*</span></label><input type="text" name="milestone_name" class="form-control" required maxlength="200"></div>
                <div class="mb-2"><label><?php echo lang('description'); ?></label><textarea name="description" class="form-control" rows="2" maxlength="2000"></textarea></div>
                <div class="mb-2"><label><?php echo lang('due_date'); ?></label><input type="text" name="due_date" class="form-control customDatepicker" placeholder="yyyy-mm-dd"></div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-default" data-bs-dismiss="modal"><?php echo lang('close'); ?></button><button type="submit" class="btn btn-primary" data-loading-text="<?php echo lang('processing'); ?>"><?php echo lang('submit'); ?></button></div>
            </form>
        </div></div>
    </div>
    <?php endif; ?>

    <?php if (checkAccess('484', 'add')): ?>
    <div class="modal fade" id="taskModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document"><div class="modal-content">
            <form method="post" action="<?php echo base_url(); ?>Project_task/add" data-sales-document-form>
            <div class="modal-header"><h5 class="modal-title"><i data-feather="check-square"></i> <span data-task-modal-title><?php echo lang('add_task'); ?></span></h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
            <div class="modal-body">
                <input type="hidden" name="project_id" value="<?php echo escape_output($encrypted_id); ?>">
                <input type="hidden" name="id" value="">
                <div class="row">
                    <div class="col-sm-12 mb-2"><label><?php echo lang('task_name'); ?> <span class="text-danger">*</span></label><input type="text" name="task_name" class="form-control" required maxlength="200"></div>
                    <div class="col-sm-12 mb-2"><label><?php echo lang('description'); ?></label><textarea name="description" class="form-control" rows="2" maxlength="2000"></textarea></div>
                    <div class="col-sm-6 mb-2"><label><?php echo lang('milestone'); ?></label><select name="milestone_id" class="form-control select2"><option value=""><?php echo lang('select_milestone'); ?></option><?php foreach ($milestones as $milestone): ?><option value="<?php echo escape_output($milestone->id); ?>"><?php echo escape_output($milestone->milestone_name); ?></option><?php endforeach; ?></select></div>
                    <div class="col-sm-6 mb-2"><label><?php echo lang('internal_pic'); ?></label><select name="pic_id" class="form-control select2"><option value=""><?php echo lang('select_pic'); ?></option><?php foreach ($users as $u): ?><option value="<?php echo escape_output($u->id); ?>"><?php echo escape_output($u->full_name); ?></option><?php endforeach; ?></select></div>
                    <div class="col-sm-6 mb-2"><label><?php echo lang('status'); ?></label><select name="status" class="form-control select2"><?php foreach (array('To Do', 'In Progress', 'Done', 'Blocked') as $t_status): ?><option value="<?php echo escape_output($t_status); ?>"><?php echo lang('task_status_' . strtolower(str_replace(' ', '_', $t_status))); ?></option><?php endforeach; ?></select></div>
                    <div class="col-sm-6 mb-2"><label><?php echo lang('progress'); ?> (%)</label><input type="number" name="progress_percent" class="form-control" min="0" max="100" value="0"></div>
                    <div class="col-sm-6 mb-2"><label><?php echo lang('start_date'); ?></label><input type="text" name="start_date" class="form-control customDatepicker" placeholder="yyyy-mm-dd"></div>
                    <div class="col-sm-6 mb-2"><label><?php echo lang('due_date'); ?></label><input type="text" name="due_date" class="form-control customDatepicker" placeholder="yyyy-mm-dd"></div>
                </div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-default" data-bs-dismiss="modal"><?php echo lang('close'); ?></button><button type="submit" class="btn btn-primary" data-loading-text="<?php echo lang('processing'); ?>"><?php echo lang('submit'); ?></button></div>
            </form>
        </div></div>
    </div>
    <?php endif; ?>

    <?php if (checkAccess('488', 'add')): ?>
    <div class="modal fade" id="attachmentModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document"><div class="modal-content">
            <?php echo form_open_multipart(base_url('Project_attachment/add'), array('data-sales-document-form' => '')); ?>
            <div class="modal-header"><h5 class="modal-title"><i data-feather="paperclip"></i> <?php echo lang('upload_attachment'); ?></h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
            <div class="modal-body">
                <input type="hidden" name="project_id" value="<?php echo escape_output($encrypted_id); ?>">
                <div class="mb-2"><label><?php echo lang('attachment_file'); ?> <span class="text-danger">*</span></label><input type="file" name="attachment_file" class="form-control" required></div>
                <small class="text-muted"><?php echo lang('attachment_allowed_types'); ?></small>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-default" data-bs-dismiss="modal"><?php echo lang('close'); ?></button><button type="submit" class="btn btn-primary" data-loading-text="<?php echo lang('processing'); ?>"><?php echo lang('upload_attachment'); ?></button></div>
            <?php echo form_close(); ?>
        </div></div>
    </div>
    <?php endif; ?>
</section>

<script>
(function () {
    // Milestone modal: switch between add and edit (edit posts to Project_milestone/update).
    var milestoneModal = document.getElementById('milestoneModal');
    if (milestoneModal) {
        milestoneModal.addEventListener('show.bs.modal', function (event) {
            var btn = event.relatedTarget;
            var form = milestoneModal.querySelector('form');
            var idInput = form.querySelector('input[name="id"]');
            var title = milestoneModal.querySelector('[data-milestone-modal-title]');
            if (!btn || !btn.dataset.id) {
                idInput.value = '';
                form.action = "<?php echo base_url(); ?>Project_milestone/add";
                title.textContent = "<?php echo lang('add_milestone'); ?>";
                form.querySelector('input[name="milestone_name"]').value = '';
                form.querySelector('textarea[name="description"]').value = '';
                form.querySelector('input[name="due_date"]').value = '';
            } else {
                idInput.value = btn.dataset.id;
                form.action = "<?php echo base_url(); ?>Project_milestone/update";
                title.textContent = "<?php echo lang('edit_milestone'); ?>";
                form.querySelector('input[name="milestone_name"]').value = btn.dataset.name;
                form.querySelector('textarea[name="description"]').value = btn.dataset.description;
                form.querySelector('input[name="due_date"]').value = btn.dataset.due;
            }
        });
    }

    var taskModal = document.getElementById('taskModal');
    if (taskModal) {
        taskModal.addEventListener('show.bs.modal', function (event) {
            var btn = event.relatedTarget;
            var form = taskModal.querySelector('form');
            var idInput = form.querySelector('input[name="id"]');
            var title = taskModal.querySelector('[data-task-modal-title]');
            if (!btn || !btn.dataset.id) {
                idInput.value = '';
                form.action = "<?php echo base_url(); ?>Project_task/add";
                title.textContent = "<?php echo lang('add_task'); ?>";
                form.reset();
            } else {
                idInput.value = btn.dataset.id;
                form.action = "<?php echo base_url(); ?>Project_task/update";
                title.textContent = "<?php echo lang('edit_task'); ?>";
                form.querySelector('input[name="task_name"]').value = btn.dataset.name || '';
                form.querySelector('textarea[name="description"]').value = btn.dataset.description || '';
                form.querySelector('select[name="milestone_id"]').value = btn.dataset.milestone || '';
                form.querySelector('select[name="pic_id"]').value = btn.dataset.pic || '';
                form.querySelector('select[name="status"]').value = btn.dataset.status || 'To Do';
                form.querySelector('input[name="progress_percent"]').value = btn.dataset.progress || '0';
                form.querySelector('input[name="start_date"]').value = btn.dataset.start || '';
                form.querySelector('input[name="due_date"]').value = btn.dataset.due || '';
            }
        });
    }
})();
</script>

<?php $this->view('common/footer_js'); ?>
