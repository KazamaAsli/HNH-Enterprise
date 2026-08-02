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
                <h3 class="top-left-header"><?php echo lang('customers'); ?> </h3>
                <input type="hidden" class="datatable_name" data-title="<?php echo lang('customers'); ?>" data-id_name="datatable">
            </div>
            <div class="col-sm-12 col-md-4">
                <a href="<?php echo base_url(); ?>Customer/addEdit" class="btn bg-blue-btn w-100">
                    <i data-feather="plus"></i>
                    <?php echo lang('add_customer'); ?>
                </a>
            </div>
        </div>
    </section>

    <div class="box-wrapper">
        <div class="table-box">
            <!-- Filter bar -->
            <form method="get" action="<?php echo base_url(); ?>Customer/index">
                <div class="row m-2 crm-filter-bar">
                    <div class="col-sm-12 col-md-4 mb-2">
                        <input type="text" name="search" class="form-control" placeholder="<?php echo lang('search'); ?>" value="<?php echo escape_output(isset($filters['search']) ? $filters['search'] : ''); ?>">
                    </div>
                    <div class="col-sm-12 col-md-3 mb-2">
                        <select name="status" class="form-control select2">
                            <option value=""><?php echo lang('all_status'); ?></option>
                            <?php foreach (array('Active', 'Inactive') as $st): ?>
                                <option value="<?php echo $st; ?>" <?php echo (isset($filters['status']) && $filters['status'] == $st) ? 'selected' : ''; ?>><?php echo lang(strtolower($st)); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-sm-12 col-md-3 mb-2 d-flex flex-wrap gap-2">
                        <button type="submit" class="btn bg-blue-btn me-1"><i data-feather="filter"></i> <?php echo lang('filter'); ?></button>
                        <a href="<?php echo base_url(); ?>Customer/index" class="btn bg-blue-btn"><i data-feather="rotate-ccw"></i></a>
                    </div>
                    <div class="col-sm-12 col-md-2 mb-2 d-flex flex-wrap gap-2">
                        <a href="<?php echo base_url(); ?>Customer/export<?php echo ($filters['search'] || $filters['status']) ? '?' . http_build_query(array_filter($filters)) : ''; ?>" class="btn btn-success w-100">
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
                        <th><?php echo lang('customer_code'); ?></th>
                        <th><?php echo lang('company_name'); ?></th>
                        <th><?php echo lang('contact_person'); ?></th>
                        <th><?php echo lang('phone'); ?></th>
                        <th><?php echo lang('whatsapp'); ?></th>
                        <th><?php echo lang('email'); ?></th>
                        <th><?php echo lang('city'); ?></th>
                        <th><?php echo lang('status'); ?></th>
                        <th><?php echo lang('created_date'); ?></th>
                        <th class="ir_w5_txt_center not-export-col"><?php echo lang('actions'); ?></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php
                    if ($customers && !empty($customers)) {
                        $i = count($customers);
                    }
                    foreach ($customers as $item) {
                        ?>
                        <tr>
                            <td class="c_center"><?php echo escape_output($i--); ?></td>
                            <td><b><?php echo escape_output($item->customer_code); ?></b></td>
                            <td><?php echo escape_output($item->company_name); ?></td>
                            <td><?php echo escape_output($item->contact_person); ?></td>
                            <td><?php echo escape_output($item->phone); ?></td>
                            <td><?php echo escape_output($item->whatsapp); ?></td>
                            <td><?php echo escape_output($item->email); ?></td>
                            <td><?php echo escape_output($item->city); ?></td>
                            <td>
                                <span class="badge crm-status crm-status-<?php echo strtolower(escape_output($item->status)); ?>"><?php echo escape_output($item->status); ?></span>
                            </td>
                            <td><?php echo escape_output(date('d M Y', strtotime($item->created_date))); ?></td>
                            <td>
                                <div class="btn_group_wrap">
                                    <a class="btn btn-info" href="<?php echo base_url() ?>Customer/details/<?php echo escape_output($this->custom->encrypt_decrypt($item->id, 'encrypt')); ?>" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="<?php echo lang('detail'); ?>">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                    <a class="btn btn-warning" href="<?php echo base_url() ?>Customer/addEdit/<?php echo escape_output($this->custom->encrypt_decrypt($item->id, 'encrypt')); ?>" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="<?php echo lang('edit'); ?>">
                                        <i class="far fa-edit"></i>
                                    </a>
                                    <a class="delete btn btn-danger" href="<?php echo base_url() ?>Customer/delete/<?php echo escape_output($this->custom->encrypt_decrypt($item->id, 'encrypt')); ?>" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="<?php echo lang('delete'); ?>">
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
    .crm-status-active { background: #16a34a; }
    .crm-status-inactive { background: #dc2626; }
</style>

<?php $this->view('common/footer_js'); ?>
