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
    $company = getCompanyInfo();
    ?>

    <section class="content-header">
        <div class="row">
            <div class="col-sm-12 col-md-8">
                <h3 class="top-left-header"><?php echo lang('chart_of_accounts'); ?> </h3>
                <input type="hidden" class="datatable_name" data-title="<?php echo lang('chart_of_accounts'); ?>" data-id_name="datatable">
            </div>
            <div class="col-sm-12 col-md-4">
                <a href="<?php echo base_url(); ?>Chart_of_accounts/addEdit" class="btn bg-blue-btn w-100">
                    <i data-feather="plus"></i>
                    <?php echo lang('add_account'); ?>
                </a>
            </div>
        </div>
    </section>

    <div class="box-wrapper">
        <div class="table-box">
            <form method="get" action="<?php echo base_url(); ?>Chart_of_accounts/index">
                <div class="row m-2 crm-filter-bar">
                    <div class="col-sm-12 col-md-4 mb-2">
                        <select name="type" class="form-control select2">
                            <option value=""><?php echo lang('all_types'); ?></option>
                            <?php foreach ($account_types as $tkey => $tlabel): ?>
                                <option value="<?php echo escape_output($tkey); ?>" <?php echo ($filter_type == $tkey) ? 'selected' : ''; ?>><?php echo escape_output($tlabel); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-sm-12 col-md-4 mb-2 d-flex flex-wrap gap-2">
                        <button type="submit" class="btn bg-blue-btn me-1"><i data-feather="filter"></i> <?php echo lang('filter'); ?></button>
                        <a href="<?php echo base_url(); ?>Chart_of_accounts/index" class="btn bg-blue-btn"><i data-feather="rotate-ccw"></i></a>
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                <table id="datatable" class="table table-responsive">
                    <thead>
                    <tr>
                        <th class="ir_w_1"><?php echo lang('sn'); ?></th>
                        <th><?php echo lang('account_code'); ?></th>
                        <th><?php echo lang('account_name'); ?></th>
                        <th><?php echo lang('account_type'); ?></th>
                        <th><?php echo lang('status'); ?></th>
                        <th class="ir_w5_txt_center not-export-col"><?php echo lang('actions'); ?></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php
                    if ($accounts && !empty($accounts)) {
                        $i = count($accounts);
                    }
                    foreach ($accounts as $item) {
                        ?>
                        <tr>
                            <td class="c_center"><?php echo escape_output($i--); ?></td>
                            <td><?php echo escape_output($item->account_code); ?></td>
                            <td>
                                <?php echo escape_output($item->account_name); ?>
                                <?php if ((int)$item->is_system === 1): ?>
                                    <span class="badge bg-secondary"><?php echo lang('system_account'); ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge sales-document-badge bg-info text-dark">
                                    <?php echo escape_output(isset($account_types[$item->account_type]) ? $account_types[$item->account_type] : $item->account_type); ?>
                                </span>
                            </td>
                            <td>
                                <?php if ((int)$item->is_active === 1): ?>
                                    <span class="badge bg-success"><?php echo lang('active'); ?></span>
                                <?php else: ?>
                                    <span class="badge bg-secondary"><?php echo lang('inactive'); ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="btn_group_wrap">
                                    <a class="btn btn-warning" href="<?php echo base_url() ?>Chart_of_accounts/addEdit/<?php echo escape_output($this->custom->encrypt_decrypt($item->id, 'encrypt')); ?>" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="<?php echo lang('edit'); ?>">
                                        <i class="far fa-edit"></i>
                                    </a>
                                    <?php if ((int)$item->is_system !== 1): ?>
                                    <a class="delete btn btn-danger" href="<?php echo base_url() ?>Chart_of_accounts/delete/<?php echo escape_output($this->custom->encrypt_decrypt($item->id, 'encrypt')); ?>" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="<?php echo lang('delete'); ?>">
                                        <i class="fa-regular fa-trash-can"></i>
                                    </a>
                                    <?php endif; ?>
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

<?php $this->view('common/footer_js'); ?>
