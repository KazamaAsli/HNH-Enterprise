<section class="main-content-wrapper">
    <?php
    $this->load->view('sales_document/alerts');
    ?>

    <section class="content-header">
        <div class="row">
            <div class="col-sm-12">
                <h3 class="top-left-header"><?php echo lang('trainings'); ?></h3>
                <input type="hidden" class="datatable_name" data-title="<?php echo lang('trainings'); ?>" data-id_name="datatable">
            </div>
        </div>
    </section>

    <div class="box-wrapper">
        <div class="table-box">
            <form method="get" action="<?php echo base_url(); ?>Training/index">
                <div class="row m-2 align-items-end">
                    <div class="col-sm-12 col-md-5 mb-2">
                        <label><?php echo lang('search'); ?></label>
                        <input type="text" name="search" class="form-control" placeholder="<?php echo lang('search_trainings'); ?>" value="<?php echo escape_output($filters['search']); ?>">
                    </div>
                    <div class="col-sm-12 col-md-2 mb-2">
                        <label><?php echo lang('status'); ?></label>
                        <select name="status" class="form-control select2">
                            <option value=""><?php echo lang('all_status'); ?></option>
                            <?php foreach (array('Scheduled', 'In Progress', 'Completed', 'Cancelled') as $status): ?>
                                <option value="<?php echo escape_output($status); ?>" <?php echo ($filters['status'] === $status) ? 'selected' : ''; ?>><?php echo lang('training_status_' . strtolower(str_replace(' ', '_', $status))); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-sm-12 col-md-2 mb-2">
                        <label><?php echo lang('customer'); ?></label>
                        <select name="customer_id" class="form-control select2">
                            <option value=""><?php echo lang('all_customers'); ?></option>
                            <?php foreach ($customers as $c): ?>
                                <option value="<?php echo escape_output($c->id); ?>" <?php echo ($filters['customer_id'] == $c->id) ? 'selected' : ''; ?>><?php echo escape_output($c->company_name); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-sm-12 col-md-2 mb-2">
                        <label><?php echo lang('project'); ?></label>
                        <select name="project_id" class="form-control select2">
                            <option value=""><?php echo lang('all_projects'); ?></option>
                            <?php foreach ($projects as $p): ?>
                                <option value="<?php echo escape_output($p->id); ?>" <?php echo ($filters['project_id'] == $p->id) ? 'selected' : ''; ?>><?php echo escape_output($p->project_no); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-sm-12 col-md-3 mb-2 d-flex flex-wrap gap-2">
                        <button type="submit" class="btn bg-blue-btn" data-loading-text="<?php echo lang('processing'); ?>"><i data-feather="filter"></i> <?php echo lang('filter'); ?></button>
                        <a href="<?php echo base_url(); ?>Training/index" class="btn btn-default"><i data-feather="rotate-ccw"></i> <?php echo lang('reset'); ?></a>
                        <a href="<?php echo base_url(); ?>Training/calendar" class="btn btn-info"><i data-feather="calendar"></i> <?php echo lang('calendar'); ?></a>
                        <a href="<?php echo base_url(); ?>Training/addEdit" class="btn bg-blue-btn"><i data-feather="plus"></i> <?php echo lang('add_training'); ?></a>
                        <a href="<?php echo base_url(); ?>Training/export<?php echo array_filter($filters) ? '?' . http_build_query(array_filter($filters)) : ''; ?>" class="btn btn-success ms-auto">
                            <i data-feather="download"></i> <?php echo lang('export'); ?>
                        </a>
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                <table id="datatable" class="table table-responsive">
                    <thead>
                    <tr>
                        <th class="ir_w_1"><?php echo lang('sn'); ?></th>
                        <th><?php echo lang('training_number'); ?></th>
                        <th><?php echo lang('training_title'); ?></th>
                        <th><?php echo lang('customer'); ?></th>
                        <th><?php echo lang('project'); ?></th>
                        <th><?php echo lang('trainer'); ?></th>
                        <th><?php echo lang('location'); ?></th>
                        <th><?php echo lang('schedule_start'); ?></th>
                        <th><?php echo lang('schedule_end'); ?></th>
                        <th><?php echo lang('status'); ?></th>
                        <th class="ir_w5_txt_center not-export-col"><?php echo lang('actions'); ?></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php $number = count($trainings); ?>
                    <?php foreach ($trainings as $training): ?>
                        <tr>
                            <td class="c_center"><?php echo escape_output($number--); ?></td>
                            <td><b><?php echo escape_output($training->training_no); ?></b></td>
                            <td><?php echo escape_output($training->title); ?></td>
                            <td><?php echo escape_output($training->customer_name ?: '-'); ?></td>
                            <td><?php echo escape_output($training->project_name ?: '-'); ?></td>
                            <td><?php echo escape_output($training->trainer_name ?: '-'); ?></td>
                            <td><?php echo escape_output($training->location ?: '-'); ?></td>
                            <td><?php echo $training->schedule_start ? escape_output(date('d M Y', strtotime($training->schedule_start))) : '-'; ?></td>
                            <td><?php echo $training->schedule_end ? escape_output(date('d M Y', strtotime($training->schedule_end))) : '-'; ?></td>
                            <td><span class="badge sales-document-badge training-badge-<?php echo escape_output(strtolower(str_replace(' ', '-', $training->status))); ?>"><?php echo lang('training_status_' . strtolower(str_replace(' ', '_', $training->status))); ?></span></td>
                            <td>
                                <div class="btn_group_wrap sales-document-actions">
                                    <a class="btn btn-info" href="<?php echo base_url(); ?>Training/details/<?php echo escape_output($this->custom->encrypt_decrypt($training->id, 'encrypt')); ?>" data-bs-toggle="tooltip" data-bs-original-title="<?php echo lang('detail'); ?>"><i class="fa fa-eye"></i></a>
                                    <a class="btn btn-warning" href="<?php echo base_url(); ?>Training/addEdit/<?php echo escape_output($this->custom->encrypt_decrypt($training->id, 'encrypt')); ?>" data-bs-toggle="tooltip" data-bs-original-title="<?php echo lang('edit'); ?>"><i class="far fa-edit"></i></a>
                                    <?php if ($training->status !== 'Completed'): ?>
                                        <a class="delete btn btn-danger" href="<?php echo base_url(); ?>Training/delete/<?php echo escape_output($this->custom->encrypt_decrypt($training->id, 'encrypt')); ?>" data-bs-toggle="tooltip" data-bs-original-title="<?php echo lang('delete'); ?>"><i class="fa-regular fa-trash-can"></i></a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($trainings)): ?>
                        <?php $this->load->view('sales_document/empty_table', array('colspan' => 11, 'title' => lang('no_trainings_title'), 'message' => lang('no_trainings_message'), 'icon' => 'book-open')); ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<?php $this->view('common/footer_js'); ?>
