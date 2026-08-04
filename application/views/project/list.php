<section class="main-content-wrapper">
    <?php
    $this->load->view('sales_document/alerts');
    $company = getCompanyInfo();
    ?>

    <section class="content-header">
        <div class="row">
            <div class="col-sm-12">
                <h3 class="top-left-header"><?php echo lang('projects'); ?></h3>
                <input type="hidden" class="datatable_name" data-title="<?php echo lang('projects'); ?>" data-id_name="datatable">
            </div>
        </div>
    </section>

    <div class="box-wrapper">
        <div class="table-box">
            <form method="get" action="<?php echo base_url(); ?>Project/index">
                <div class="row m-2 align-items-end">
                    <div class="col-sm-12 col-md-5 mb-2">
                        <label><?php echo lang('search'); ?></label>
                        <input type="text" name="search" class="form-control" placeholder="<?php echo lang('search_projects'); ?>" value="<?php echo escape_output($filters['search']); ?>">
                    </div>
                    <div class="col-sm-12 col-md-3 mb-2">
                        <label><?php echo lang('status'); ?></label>
                        <select name="status" class="form-control select2">
                            <option value=""><?php echo lang('all_status'); ?></option>
                            <?php foreach (array('Not Started', 'In Progress', 'On Hold', 'Completed', 'Cancelled') as $status): ?>
                                <option value="<?php echo escape_output($status); ?>" <?php echo ($filters['status'] === $status) ? 'selected' : ''; ?>><?php echo lang('project_status_' . strtolower(str_replace(' ', '_', $status))); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-sm-12 col-md-4 mb-2 d-flex flex-wrap gap-2">
                        <button type="submit" class="btn bg-blue-btn" data-loading-text="<?php echo lang('processing'); ?>"><i data-feather="filter"></i> <?php echo lang('filter'); ?></button>
                        <a href="<?php echo base_url(); ?>Project/index" class="btn btn-default"><i data-feather="rotate-ccw"></i> <?php echo lang('reset'); ?></a>
                        <a href="<?php echo base_url(); ?>Project/addEdit" class="btn bg-blue-btn"><i data-feather="plus"></i> <?php echo lang('add_project'); ?></a>
                        <a href="<?php echo base_url(); ?>Project/export<?php echo array_filter($filters) ? '?' . http_build_query(array_filter($filters)) : ''; ?>" class="btn btn-success ms-auto">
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
                        <th><?php echo lang('project_number'); ?></th>
                        <th><?php echo lang('project_name'); ?></th>
                        <th><?php echo lang('customer'); ?></th>
                        <th><?php echo lang('internal_pic'); ?></th>
                        <th><?php echo lang('status'); ?></th>
                        <th><?php echo lang('progress'); ?></th>
                        <th><?php echo lang('budget'); ?></th>
                        <th><?php echo lang('spent'); ?></th>
                        <th class="ir_w5_txt_center not-export-col"><?php echo lang('actions'); ?></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php $number = count($projects); ?>
                    <?php foreach ($projects as $project): ?>
                        <tr>
                            <td class="c_center"><?php echo escape_output($number--); ?></td>
                            <td><b><?php echo escape_output($project->project_no); ?></b></td>
                            <td><?php echo escape_output($project->project_name); ?></td>
                            <td><?php echo escape_output($project->customer_name ?: '-'); ?></td>
                            <td><?php echo escape_output($project->pic_name ?: '-'); ?></td>
                            <td><span class="badge sales-document-badge project-badge-<?php echo escape_output(strtolower(str_replace(' ', '-', $project->status))); ?>"><?php echo lang('project_status_' . strtolower(str_replace(' ', '_', $project->status))); ?></span></td>
                            <td>
                                <div class="progress project-progress-cell" style="min-width: 90px;">
                                    <div class="progress-bar" role="progressbar" style="width: <?php echo escape_output($project->progress_percent); ?>%;" aria-valuenow="<?php echo escape_output($project->progress_percent); ?>" aria-valuemin="0" aria-valuemax="100"><?php echo escape_output($project->progress_percent); ?>%</div>
                                </div>
                            </td>
                            <td><?php echo escape_output(formatAmountForCompany($project->budget, $company)); ?></td>
                            <td><?php echo escape_output(formatAmountForCompany($project->spent_amount, $company)); ?></td>
                            <td>
                                <div class="btn_group_wrap sales-document-actions">
                                    <a class="btn btn-info" href="<?php echo base_url(); ?>Project/details/<?php echo escape_output($this->custom->encrypt_decrypt($project->id, 'encrypt')); ?>" data-bs-toggle="tooltip" data-bs-original-title="<?php echo lang('detail'); ?>"><i class="fa fa-eye"></i></a>
                                    <a class="btn btn-warning" href="<?php echo base_url(); ?>Project/addEdit/<?php echo escape_output($this->custom->encrypt_decrypt($project->id, 'encrypt')); ?>" data-bs-toggle="tooltip" data-bs-original-title="<?php echo lang('edit'); ?>"><i class="far fa-edit"></i></a>
                                    <?php if ($project->status !== 'Completed'): ?>
                                        <a class="delete btn btn-danger" href="<?php echo base_url(); ?>Project/delete/<?php echo escape_output($this->custom->encrypt_decrypt($project->id, 'encrypt')); ?>" data-bs-toggle="tooltip" data-bs-original-title="<?php echo lang('delete'); ?>"><i class="fa-regular fa-trash-can"></i></a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($projects)): ?>
                        <?php $this->load->view('sales_document/empty_table', array('colspan' => 10, 'title' => lang('no_projects_title'), 'message' => lang('no_projects_message'))); ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<?php $this->view('common/footer_js'); ?>
