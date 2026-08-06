<section class="main-content-wrapper">
    <?php $this->load->view('sales_document/alerts'); ?>

    <section class="content-header">
        <div class="row">
            <div class="col-sm-12">
                <h3 class="top-left-header"><?php echo lang('maintenance_schedules'); ?></h3>
                <input type="hidden" class="datatable_name" data-title="<?php echo lang('maintenance_schedules'); ?>" data-id_name="datatable">
            </div>
        </div>
    </section>

    <div class="box-wrapper">
        <div class="table-box">
            <form method="get" action="<?php echo base_url(); ?>Maintenance_schedule/index">
                <div class="row m-2 align-items-end">
                    <div class="col-sm-12 col-md-4 mb-2">
                        <label><?php echo lang('search'); ?></label>
                        <input type="text" name="search" class="form-control" placeholder="<?php echo lang('search_maintenance'); ?>" value="<?php echo escape_output($filters['search']); ?>">
                    </div>
                    <div class="col-sm-12 col-md-3 mb-2">
                        <label><?php echo lang('maintenance_type'); ?></label>
                        <select name="maintenance_type" class="form-control select2">
                            <option value=""><?php echo lang('all_types'); ?></option>
                            <option value="Preventive" <?php echo $filters['maintenance_type'] === 'Preventive' ? 'selected' : ''; ?>><?php echo lang('maintenance_type_preventive'); ?></option>
                            <option value="Corrective" <?php echo $filters['maintenance_type'] === 'Corrective' ? 'selected' : ''; ?>><?php echo lang('maintenance_type_corrective'); ?></option>
                        </select>
                    </div>
                    <div class="col-sm-12 col-md-2 mb-2">
                        <label><?php echo lang('status'); ?></label>
                        <select name="status" class="form-control select2">
                            <option value=""><?php echo lang('all_status'); ?></option>
                            <?php foreach (array('Scheduled', 'In Progress', 'Completed', 'Cancelled') as $status): ?>
                                <option value="<?php echo escape_output($status); ?>" <?php echo ($filters['status'] === $status) ? 'selected' : ''; ?>><?php echo lang('maintenance_status_' . strtolower(str_replace(' ', '_', $status))); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-sm-12 col-md-3 mb-2 d-flex flex-wrap gap-2">
                        <button type="submit" class="btn bg-blue-btn" data-loading-text="<?php echo lang('processing'); ?>"><i data-feather="filter"></i> <?php echo lang('filter'); ?></button>
                        <a href="<?php echo base_url(); ?>Maintenance_schedule/index" class="btn btn-default"><i data-feather="rotate-ccw"></i> <?php echo lang('reset'); ?></a>
                        <a href="<?php echo base_url(); ?>Maintenance_schedule/addEdit" class="btn bg-blue-btn"><i data-feather="plus"></i> <?php echo lang('add_maintenance'); ?></a>
                        <a href="<?php echo base_url(); ?>Maintenance_schedule/export<?php echo array_filter($filters) ? '?' . http_build_query(array_filter($filters)) : ''; ?>" class="btn btn-success ms-auto"><i data-feather="download"></i> <?php echo lang('export'); ?></a>
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                <table id="datatable" class="table table-responsive">
                    <thead>
                    <tr>
                        <th class="ir_w_1"><?php echo lang('sn'); ?></th>
                        <th><?php echo lang('maintenance_number'); ?></th>
                        <th><?php echo lang('maintenance_type'); ?></th>
                        <th><?php echo lang('maintenance_title'); ?></th>
                        <th><?php echo lang('product_service'); ?></th>
                        <th><?php echo lang('customer'); ?></th>
                        <th><?php echo lang('assignee'); ?></th>
                        <th><?php echo lang('schedule_date'); ?></th>
                        <th><?php echo lang('status'); ?></th>
                        <th class="ir_w5_txt_center not-export-col"><?php echo lang('actions'); ?></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php $number = count($schedules); ?>
                    <?php foreach ($schedules as $schedule): ?>
                        <tr>
                            <td class="c_center"><?php echo escape_output($number--); ?></td>
                            <td><b><?php echo escape_output($schedule->schedule_no); ?></b></td>
                            <td><span class="badge sales-document-badge <?php echo $schedule->maintenance_type === 'Preventive' ? 'bg-success' : 'bg-warning text-dark'; ?>"><?php echo lang('maintenance_type_' . strtolower($schedule->maintenance_type)); ?></span></td>
                            <td><?php echo escape_output($schedule->title); ?></td>
                            <td><?php echo escape_output($schedule->product_service_name ?: '-'); ?></td>
                            <td><?php echo escape_output($schedule->customer_name ?: '-'); ?></td>
                            <td><?php echo escape_output($schedule->assignee_name ?: '-'); ?></td>
                            <td><?php echo $schedule->schedule_date ? escape_output(date('d M Y', strtotime($schedule->schedule_date))) : '-'; ?></td>
                            <td><span class="badge sales-document-badge maintenance-badge-<?php echo escape_output(strtolower(str_replace(' ', '-', $schedule->status))); ?>"><?php echo lang('maintenance_status_' . strtolower(str_replace(' ', '_', $schedule->status))); ?></span></td>
                            <td>
                                <div class="btn_group_wrap sales-document-actions">
                                    <a class="btn btn-info" href="<?php echo base_url(); ?>Maintenance_schedule/details/<?php echo escape_output($this->custom->encrypt_decrypt($schedule->id, 'encrypt')); ?>" data-bs-toggle="tooltip" data-bs-original-title="<?php echo lang('detail'); ?>"><i class="fa fa-eye"></i></a>
                                    <a class="btn btn-warning" href="<?php echo base_url(); ?>Maintenance_schedule/addEdit/<?php echo escape_output($this->custom->encrypt_decrypt($schedule->id, 'encrypt')); ?>" data-bs-toggle="tooltip" data-bs-original-title="<?php echo lang('edit'); ?>"><i class="far fa-edit"></i></a>
                                    <?php if ($schedule->status !== 'Completed'): ?>
                                        <a class="delete btn btn-danger" href="<?php echo base_url(); ?>Maintenance_schedule/delete/<?php echo escape_output($this->custom->encrypt_decrypt($schedule->id, 'encrypt')); ?>" data-bs-toggle="tooltip" data-bs-original-title="<?php echo lang('delete'); ?>"><i class="fa-regular fa-trash-can"></i></a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($schedules)): ?>
                        <?php $this->load->view('sales_document/empty_table', array('colspan' => 10, 'title' => lang('no_maintenance_title'), 'message' => lang('no_maintenance_message'), 'icon' => 'tool')); ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<?php $this->view('common/footer_js'); ?>
