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
    $source_labels = array(
        'finance_income' => lang('source_finance_income'),
        'finance_expense' => lang('source_finance_expense'),
        'sales_invoice' => lang('source_sales_invoice'),
        'payment' => lang('source_payment'),
        'manual' => lang('source_manual'),
        'closing' => lang('source_closing'),
        'opening' => lang('source_opening'),
    );
    ?>

    <section class="content-header">
        <div class="row">
            <div class="col-sm-12 col-md-8">
                <h3 class="top-left-header"><?php echo lang('journal'); ?> </h3>
                <input type="hidden" class="datatable_name" data-title="<?php echo lang('journal'); ?>" data-id_name="datatable">
            </div>
            <div class="col-sm-12 col-md-4">
                <a href="<?php echo base_url(); ?>Journal/addEdit" class="btn bg-blue-btn w-100">
                    <i data-feather="plus"></i>
                    <?php echo lang('add_journal'); ?>
                </a>
            </div>
        </div>
    </section>

    <div class="box-wrapper">
        <div class="table-box">
            <form method="get" action="<?php echo base_url(); ?>Journal/index">
                <div class="row m-2 crm-filter-bar">
                    <div class="col-sm-12 col-md-3 mb-2">
                        <input type="text" name="search" class="form-control" placeholder="<?php echo lang('search_journal'); ?>" value="<?php echo escape_output(isset($filters['search']) ? $filters['search'] : ''); ?>">
                    </div>
                    <div class="col-sm-12 col-md-2 mb-2">
                        <select name="source_type" class="form-control select2">
                            <option value=""><?php echo lang('all_sources'); ?></option>
                            <?php foreach ($source_labels as $skey => $slabel): ?>
                                <option value="<?php echo escape_output($skey); ?>" <?php echo (isset($filters['source_type']) && $filters['source_type'] == $skey) ? 'selected' : ''; ?>><?php echo escape_output($slabel); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-sm-12 col-md-2 mb-2">
                        <input type="date" name="date_from" class="form-control" value="<?php echo escape_output(isset($filters['date_from']) ? $filters['date_from'] : ''); ?>">
                    </div>
                    <div class="col-sm-12 col-md-2 mb-2">
                        <input type="date" name="date_to" class="form-control" value="<?php echo escape_output(isset($filters['date_to']) ? $filters['date_to'] : ''); ?>">
                    </div>
                    <div class="col-sm-12 col-md-3 mb-2 d-flex flex-wrap gap-2">
                        <button type="submit" class="btn bg-blue-btn me-1"><i data-feather="filter"></i> <?php echo lang('filter'); ?></button>
                        <a href="<?php echo base_url(); ?>Journal/index" class="btn bg-blue-btn"><i data-feather="rotate-ccw"></i></a>
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                <table id="datatable" class="table table-responsive">
                    <thead>
                    <tr>
                        <th class="ir_w_1"><?php echo lang('sn'); ?></th>
                        <th><?php echo lang('journal_no'); ?></th>
                        <th><?php echo lang('journal_date'); ?></th>
                        <th><?php echo lang('source'); ?></th>
                        <th><?php echo lang('note'); ?></th>
                        <th><?php echo lang('created_by'); ?></th>
                        <th class="ir_w5_txt_center not-export-col"><?php echo lang('actions'); ?></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php
                    if ($journals && !empty($journals)) {
                        $i = count($journals);
                    }
                    foreach ($journals as $item) {
                        $label = isset($source_labels[$item->source_type]) ? $source_labels[$item->source_type] : $item->source_type;
                        ?>
                        <tr>
                            <td class="c_center"><?php echo escape_output($i--); ?></td>
                            <td><a href="<?php echo base_url() ?>Journal/details/<?php echo escape_output($this->custom->encrypt_decrypt($item->id, 'encrypt')); ?>"><b><?php echo escape_output($item->journal_no); ?></b></a></td>
                            <td><?php echo escape_output(date('d M Y', strtotime($item->journal_date))); ?></td>
                            <td><span class="badge sales-document-badge bg-info text-dark"><?php echo escape_output($label); ?></span></td>
                            <td><?php echo escape_output($item->note); ?></td>
                            <td><?php echo escape_output($item->created_by_name); ?></td>
                            <td>
                                <div class="btn_group_wrap">
                                    <a class="btn btn-info" href="<?php echo base_url() ?>Journal/details/<?php echo escape_output($this->custom->encrypt_decrypt($item->id, 'encrypt')); ?>" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="<?php echo lang('detail'); ?>">
                                        <i class="far fa-eye"></i>
                                    </a>
                                    <?php if ($item->source_type === 'manual'): ?>
                                        <a class="btn btn-warning" href="<?php echo base_url() ?>Journal/addEdit/<?php echo escape_output($this->custom->encrypt_decrypt($item->id, 'encrypt')); ?>" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="<?php echo lang('edit'); ?>">
                                            <i class="far fa-edit"></i>
                                        </a>
                                        <a class="delete btn btn-danger" href="<?php echo base_url() ?>Journal/delete/<?php echo escape_output($this->custom->encrypt_decrypt($item->id, 'encrypt')); ?>" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="<?php echo lang('delete'); ?>">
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
