<section class="main-content-wrapper">
    <?php
    if ($this->session->flashdata('exception')) {
        echo '<section class="alert-wrapper">
            <div class="alert alert-success alert-dismissible fade show">
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            <div class="alert-body">
            <p class="m-0"><i class="icon fa fa-check"></i>';
        echo escape_output($this->session->flashdata('exception'));
        unset($_SESSION['exception']);
        echo '</p></div></div></section>';
    }
    if ($this->session->flashdata('exception_er')) {
        echo '<section class="alert-wrapper">
            <div class="alert alert-danger alert-dismissible fade show">
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            <div class="alert-body">
            <p class="m-0"><i class="icon fa fa-exclamation-triangle"></i>';
        echo escape_output($this->session->flashdata('exception_er'));
        unset($_SESSION['exception_er']);
        echo '</p></div></div></section>';
    }
    ?>

    <section class="content-header">
        <div class="row">
            <div class="col-sm-12 col-md-8">
                <h3 class="top-left-header"><?php echo lang('leads'); ?> </h3>
                <input type="hidden" class="datatable_name" data-title="<?php echo lang('leads'); ?>" data-id_name="datatable">
            </div>
            <div class="col-sm-12 col-md-4">
                <a href="<?php echo base_url(); ?>Crm_leads/addEdit" class="btn bg-blue-btn w-100">
                    <i data-feather="plus"></i>
                    <?php echo lang('add_lead'); ?>
                </a>
            </div>
        </div>
    </section>

    <div class="box-wrapper">
        <div class="table-box">
            <!-- Filter bar -->
            <form method="get" action="<?php echo base_url(); ?>Crm_leads/index">
                <div class="row m-2 crm-filter-bar">
                    <div class="col-sm-12 col-md-2 mb-2">
                        <input type="text" name="search" class="form-control" placeholder="<?php echo lang('search'); ?>" value="<?php echo escape_output(isset($filters['search']) ? $filters['search'] : ''); ?>">
                    </div>
                    <div class="col-sm-12 col-md-2 mb-2">
                        <select name="status" class="form-control select2">
                            <option value=""><?php echo lang('all_status'); ?></option>
                            <?php foreach (array('New','Contacted','Meeting','Survey','Demo','Negotiation','Quotation','Won','Lost') as $st): ?>
                                <option value="<?php echo $st; ?>" <?php echo (isset($filters['status']) && $filters['status'] == $st) ? 'selected' : ''; ?>><?php echo $st; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-sm-12 col-md-2 mb-2">
                        <select name="sales_pic_id" class="form-control select2">
                            <option value=""><?php echo lang('all_sales'); ?></option>
                            <?php foreach ($users as $u): ?>
                                <option value="<?php echo escape_output($u->id); ?>" <?php echo (isset($filters['sales_pic_id']) && $filters['sales_pic_id'] == $u->id) ? 'selected' : ''; ?>><?php echo escape_output($u->full_name); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-sm-12 col-md-2 mb-2">
                        <select name="interest_product_id" class="form-control select2">
                            <option value=""><?php echo lang('all_products'); ?></option>
                            <?php foreach ($products_services as $ps): ?>
                                <option value="<?php echo escape_output($ps->id); ?>" <?php echo (isset($filters['interest_product_id']) && $filters['interest_product_id'] == $ps->id) ? 'selected' : ''; ?>><?php echo escape_output($ps->name); ?> (<?php echo lang($ps->type == 'PRODUCT' ? 'product' : 'service'); ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-sm-12 col-md-2 mb-2">
                        <select name="period" class="form-control select2">
                            <option value=""><?php echo lang('all_time'); ?></option>
                            <option value="today" <?php echo (isset($filters['period']) && $filters['period'] == 'today') ? 'selected' : ''; ?>><?php echo lang('today'); ?></option>
                            <option value="week" <?php echo (isset($filters['period']) && $filters['period'] == 'week') ? 'selected' : ''; ?>><?php echo lang('this_week'); ?></option>
                            <option value="month" <?php echo (isset($filters['period']) && $filters['period'] == 'month') ? 'selected' : ''; ?>><?php echo lang('this_month'); ?></option>
                        </select>
                    </div>
                    <div class="col-sm-12 col-md-2 mb-2 d-flex gap-2">
                        <button type="submit" class="btn bg-blue-btn me-1"><i data-feather="filter"></i> <?php echo lang('filter'); ?></button>
                        <a href="<?php echo base_url(); ?>Crm_leads/index" class="btn bg-blue-btn"><i data-feather="rotate-ccw"></i></a>
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                <table id="datatable" class="table table-responsive">
                    <thead>
                    <tr>
                        <th class="ir_w_1"><?php echo lang('sn'); ?></th>
                        <th><?php echo lang('lead_number'); ?></th>
                        <th><?php echo lang('company_name'); ?></th>
                        <th><?php echo lang('owner'); ?></th>
                        <th><?php echo lang('pic'); ?></th>
                        <th><?php echo lang('whatsapp'); ?></th>
                        <th><?php echo lang('interest_product'); ?></th>
                        <th><?php echo lang('interest_service'); ?></th>
                        <th><?php echo lang('sales_pic'); ?></th>
                        <th><?php echo lang('status'); ?></th>
                        <th><?php echo lang('priority'); ?></th>
                        <th><?php echo lang('lead_date'); ?></th>
                        <th><?php echo lang('created_date'); ?></th>
                        <th class="ir_w5_txt_center not-export-col"><?php echo lang('actions'); ?></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php
                    if ($leads && !empty($leads)) {
                        $i = count($leads);
                    }
                    foreach ($leads as $item) {
                        ?>
                        <tr>
                            <td class="c_center"><?php echo escape_output($i--); ?></td>
                            <td><?php echo escape_output($item->lead_number); ?></td>
                            <td><?php echo escape_output($item->company_name); ?></td>
                            <td><?php echo escape_output($item->owner ? $item->owner : (isset($item->owner_user_name) ? $item->owner_user_name : '')); ?></td>
                            <td><?php echo escape_output($item->pic); ?></td>
                            <td><?php echo escape_output($item->whatsapp); ?></td>
                            <td><?php echo escape_output($item->interest_product_name); ?></td>
                            <td><?php echo escape_output($item->interest_service_name); ?></td>
                            <td><?php echo escape_output($item->sales_pic_name); ?></td>
                            <td>
                                <span class="badge crm-status crm-status-<?php echo strtolower(escape_output($item->status)); ?>"><?php echo escape_output($item->status); ?></span>
                            </td>
                            <td>
                                <span class="badge crm-priority crm-priority-<?php echo strtolower(escape_output($item->priority)); ?>"><?php echo escape_output($item->priority); ?></span>
                            </td>
                            <td><?php echo ($item->lead_date && $item->lead_date != '') ? escape_output(date('d M Y', strtotime($item->lead_date))) : ''; ?></td>
                            <td><?php echo escape_output(date('d M Y', strtotime($item->created_date))); ?></td>
                            <td>
                                <div class="btn_group_wrap">
                                    <a class="btn btn-warning" href="<?php echo base_url() ?>Crm_leads/addEdit/<?php echo escape_output($this->custom->encrypt_decrypt($item->id, 'encrypt')); ?>" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="<?php echo lang('edit'); ?>">
                                        <i class="far fa-edit"></i>
                                    </a>
                                    <a class="btn btn-info" href="<?php echo base_url() ?>Crm_timeline/index/<?php echo escape_output($this->custom->encrypt_decrypt($item->id, 'encrypt')); ?>" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="<?php echo lang('timeline'); ?>">
                                        <i class="fa fa-history"></i>
                                    </a>
                                    <a class="delete btn btn-danger" href="<?php echo base_url() ?>Crm_leads/delete/<?php echo escape_output($this->custom->encrypt_decrypt($item->id, 'encrypt')); ?>" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="<?php echo lang('delete'); ?>">
                                        <i class="fa-regular fa-trash-can"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php
                    }
                    ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<style>
    .crm-filter-bar { align-items: flex-end; }
    .crm-status { font-size: 11px; padding: 4px 9px; color: #fff; }
    .crm-status-new { background: #2563eb; }
    .crm-status-contacted { background: #0891b2; }
    .crm-status-meeting { background: #7c3aed; }
    .crm-status-survey { background: #9333ea; }
    .crm-status-demo { background: #db2777; }
    .crm-status-negotiation { background: #ea580c; }
    .crm-status-quotation { background: #d97706; }
    .crm-status-won { background: #16a34a; }
    .crm-status-lost { background: #dc2626; }
    .crm-priority { font-size: 11px; padding: 4px 9px; color: #fff; }
    .crm-priority-low { background: #16a34a; }
    .crm-priority-medium { background: #d97706; }
    .crm-priority-high { background: #dc2626; }
</style>

<?php $this->view('common/footer_js'); ?>
