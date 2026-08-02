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
                <h3 class="top-left-header"><?php echo lang('quotations'); ?> </h3>
                <input type="hidden" class="datatable_name" data-title="<?php echo lang('quotations'); ?>" data-id_name="datatable">
            </div>
            <div class="col-sm-12 col-md-4">
                <a href="<?php echo base_url(); ?>Quotation/addEdit" class="btn bg-blue-btn w-100">
                    <i data-feather="plus"></i>
                    <?php echo lang('add_quotation'); ?>
                </a>
            </div>
        </div>
    </section>

    <div class="box-wrapper">
        <div class="table-box">
            <!-- Filter bar -->
            <form method="get" action="<?php echo base_url(); ?>Quotation/index">
                <div class="row m-2 crm-filter-bar">
                    <div class="col-sm-12 col-md-3 mb-2">
                        <input type="text" name="search" class="form-control" placeholder="<?php echo lang('search'); ?>" value="<?php echo escape_output(isset($filters['search']) ? $filters['search'] : ''); ?>">
                    </div>
                    <div class="col-sm-12 col-md-3 mb-2">
                        <select name="customer_id" class="form-control select2">
                            <option value=""><?php echo lang('all_customers'); ?></option>
                            <?php foreach ($customers as $c): ?>
                                <option value="<?php echo escape_output($c->id); ?>" <?php echo (isset($filters['customer_id']) && $filters['customer_id'] == $c->id) ? 'selected' : ''; ?>><?php echo escape_output($c->customer_code . ' - ' . $c->company_name); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-sm-12 col-md-2 mb-2">
                        <select name="status" class="form-control select2">
                            <option value=""><?php echo lang('all_status'); ?></option>
                            <?php foreach (array('Draft', 'Sent', 'Approved', 'Rejected', 'Expired', 'Converted') as $st): ?>
                                <option value="<?php echo $st; ?>" <?php echo (isset($filters['status']) && $filters['status'] == $st) ? 'selected' : ''; ?>><?php echo lang(strtolower($st)); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-sm-12 col-md-2 mb-2">
                        <input type="text" name="date_from" class="form-control customDatepicker" placeholder="<?php echo lang('start_date'); ?>" value="<?php echo escape_output(isset($filters['date_from']) ? $filters['date_from'] : ''); ?>">
                    </div>
                    <div class="col-sm-12 col-md-2 mb-2">
                        <input type="text" name="date_to" class="form-control customDatepicker" placeholder="<?php echo lang('end_date'); ?>" value="<?php echo escape_output(isset($filters['date_to']) ? $filters['date_to'] : ''); ?>">
                    </div>
                    <div class="col-sm-12 col-md-12 mb-2 d-flex flex-wrap gap-2">
                        <button type="submit" class="btn bg-blue-btn me-1"><i data-feather="filter"></i> <?php echo lang('filter'); ?></button>
                        <a href="<?php echo base_url(); ?>Quotation/index" class="btn bg-blue-btn"><i data-feather="rotate-ccw"></i> <?php echo lang('reset'); ?></a>
                        <a href="<?php echo base_url(); ?>Quotation/export<?php echo ($filters['search'] || $filters['status'] || $filters['customer_id'] || $filters['date_from'] || $filters['date_to']) ? '?' . http_build_query(array_filter($filters)) : ''; ?>" class="btn btn-success ms-auto">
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
                        <th><?php echo lang('quotation_number'); ?></th>
                        <th><?php echo lang('quotation_date'); ?></th>
                        <th><?php echo lang('customer'); ?></th>
                        <th><?php echo lang('pic'); ?></th>
                        <th><?php echo lang('valid_until'); ?></th>
                        <th><?php echo lang('status'); ?></th>
                        <th><?php echo lang('grand_total'); ?></th>
                        <th class="ir_w5_txt_center not-export-col"><?php echo lang('actions'); ?></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php
                    if ($quotations && !empty($quotations)) {
                        $i = count($quotations);
                    }
                    foreach ($quotations as $item) {
                        ?>
                        <tr>
                            <td class="c_center"><?php echo escape_output($i--); ?></td>
                            <td><b><?php echo escape_output($item->quotation_no); ?></b></td>
                            <td><?php echo escape_output(date('d M Y', strtotime($item->quotation_date))); ?></td>
                            <td><?php echo escape_output($item->customer_name ? $item->customer_name : '-'); ?></td>
                            <td><?php echo escape_output($item->pic ? $item->pic : '-'); ?></td>
                            <td><?php echo $item->valid_until ? escape_output(date('d M Y', strtotime($item->valid_until))) : '-'; ?></td>
                            <td>
                                <span class="badge qtn-status qtn-status-<?php echo strtolower(escape_output($item->status)); ?>"><?php echo escape_output($item->status); ?></span>
                            </td>
                            <td><?php echo escape_output(formatAmountForCompany($item->grand_total, getCompanyInfo())); ?></td>
                            <td>
                                <div class="btn_group_wrap">
                                    <a class="btn btn-info" href="<?php echo base_url() ?>Quotation/details/<?php echo escape_output($this->custom->encrypt_decrypt($item->id, 'encrypt')); ?>" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="<?php echo lang('detail'); ?>">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                    <a class="btn btn-warning" href="<?php echo base_url() ?>Quotation/addEdit/<?php echo escape_output($this->custom->encrypt_decrypt($item->id, 'encrypt')); ?>" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="<?php echo lang('edit'); ?>">
                                        <i class="far fa-edit"></i>
                                    </a>
                                    <a class="duplicate btn btn-primary" href="<?php echo base_url() ?>Quotation/duplicate/<?php echo escape_output($this->custom->encrypt_decrypt($item->id, 'encrypt')); ?>" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="<?php echo lang('duplicate'); ?>">
                                        <i class="fa fa-copy"></i>
                                    </a>
                                    <a class="delete btn btn-danger" href="<?php echo base_url() ?>Quotation/delete/<?php echo escape_output($this->custom->encrypt_decrypt($item->id, 'encrypt')); ?>" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="<?php echo lang('delete'); ?>">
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
    .qtn-status { font-size: 11px; padding: 4px 9px; color: #fff; }
    .qtn-status-draft { background: #64748b; }
    .qtn-status-sent { background: #2563eb; }
    .qtn-status-approved { background: #16a34a; }
    .qtn-status-rejected { background: #dc2626; }
    .qtn-status-expired { background: #d97706; }
    .qtn-status-converted { background: #7c3aed; }
</style>

<?php $this->view('common/footer_js'); ?>
