<!-- Main content -->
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
    $q_company = getCompanyInfo();
    ?>

    <section class="content-header">
        <div class="row">
            <div class="col-sm-12 col-md-8">
                <h3 class="top-left-header"><?php echo lang('quotation_details'); ?> </h3>
            </div>
            <div class="col-sm-12 col-md-4 d-flex flex-wrap gap-2 justify-content-md-end">
                <?php if ($item->status === 'Approved' || $item->status === 'Converted'): ?>
                    <?php echo form_open(base_url('SalesOrder/convert/' . $this->custom->encrypt_decrypt($item->id, 'encrypt')), array('class' => 'd-inline')); ?>
                    <button type="submit" class="btn btn-success" id="convert-to-sales-order">
                        <i data-feather="arrow-right-circle"></i>
                        <?php echo $item->status === 'Converted' ? lang('view_sales_order') : lang('convert_to_sales_order'); ?>
                    </button>
                    <?php echo form_close(); ?>
                <?php else: ?>
                    <button type="button" class="btn btn-secondary" disabled title="<?php echo lang('quotation_must_be_approved'); ?>">
                        <i data-feather="arrow-right-circle"></i> <?php echo lang('convert_to_sales_order'); ?>
                    </button>
                <?php endif; ?>
                <a href="<?php echo base_url(); ?>Quotation/addEdit/<?php echo escape_output($this->custom->encrypt_decrypt($item->id, 'encrypt')); ?>" class="btn bg-blue-btn">
                    <i data-feather="edit"></i>
                    <?php echo lang('edit'); ?>
                </a>
                <a href="<?php echo base_url(); ?>Quotation/index" class="btn btn-default">
                    <i data-feather="arrow-left"></i>
                    <?php echo lang('back'); ?>
                </a>
            </div>
        </div>
    </section>

    <!-- Header summary card -->
    <div class="box-wrapper">
        <div class="table-box">
            <div class="row m-2">
                <div class="col-sm-12 col-md-8">
                    <h4 class="box-title mb-0"><i data-feather="file-text"></i> <?php echo lang('quotation_number'); ?>: <b><?php echo escape_output($item->quotation_no); ?></b></h4>
                </div>
                <div class="col-sm-12 col-md-4 text-md-end">
                    <span class="badge qtn-status qtn-status-<?php echo strtolower(escape_output($item->status)); ?>"><?php echo escape_output($item->status); ?></span>
                </div>
            </div>
            <div class="row m-2">
                <div class="col-sm-12 col-md-3">
                    <div class="form-group">
                        <label class="text-muted small"><?php echo lang('quotation_date'); ?></label>
                        <div><b><?php echo escape_output(date('d M Y', strtotime($item->quotation_date))); ?></b></div>
                    </div>
                </div>
                <div class="col-sm-12 col-md-3">
                    <div class="form-group">
                        <label class="text-muted small"><?php echo lang('valid_until'); ?></label>
                        <div><b><?php echo $item->valid_until ? escape_output(date('d M Y', strtotime($item->valid_until))) : '-'; ?></b></div>
                    </div>
                </div>
                <div class="col-sm-12 col-md-3">
                    <div class="form-group">
                        <label class="text-muted small"><?php echo lang('pic'); ?></label>
                        <div><b><?php echo escape_output($item->pic ? $item->pic : '-'); ?></b></div>
                    </div>
                </div>
                <div class="col-sm-12 col-md-3">
                    <div class="form-group">
                        <label class="text-muted small"><?php echo lang('grand_total'); ?></label>
                        <div class="qtn-grand-value"><b><?php echo escape_output(formatAmountForCompany($item->grand_total, $q_company)); ?></b></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Customer information -->
    <div class="box-wrapper mt-3">
        <div class="table-box">
            <div class="row m-2">
                <div class="col-sm-12">
                    <h4 class="box-title mb-0"><i data-feather="user"></i> <?php echo lang('customer_information'); ?></h4>
                </div>
            </div>
            <div class="row m-2">
                <div class="col-sm-12 col-md-4">
                    <div class="form-group">
                        <label class="text-muted small"><?php echo lang('customer_code'); ?></label>
                        <div><b><?php echo escape_output($item->customer_code ? $item->customer_code : '-'); ?></b></div>
                    </div>
                </div>
                <div class="col-sm-12 col-md-4">
                    <div class="form-group">
                        <label class="text-muted small"><?php echo lang('company_name'); ?></label>
                        <div><b><?php echo escape_output($item->customer_name ? $item->customer_name : '-'); ?></b></div>
                    </div>
                </div>
                <div class="col-sm-12 col-md-4">
                    <div class="form-group">
                        <label class="text-muted small"><?php echo lang('contact_person'); ?></label>
                        <div><?php echo escape_output($item->customer_pic ? $item->customer_pic : '-'); ?></div>
                    </div>
                </div>
                <div class="col-sm-12 col-md-4">
                    <div class="form-group">
                        <label class="text-muted small"><?php echo lang('phone'); ?></label>
                        <div><?php echo escape_output($item->phone ? $item->phone : '-'); ?></div>
                    </div>
                </div>
                <div class="col-sm-12 col-md-4">
                    <div class="form-group">
                        <label class="text-muted small"><?php echo lang('email'); ?></label>
                        <div><?php echo escape_output($item->email ? $item->email : '-'); ?></div>
                    </div>
                </div>
                <div class="col-sm-12 col-md-4">
                    <div class="form-group">
                        <label class="text-muted small"><?php echo lang('address'); ?></label>
                        <div><?php echo escape_output($item->address ? $item->address : '-'); ?></div>
                    </div>
                </div>
                <?php if ($item->notes): ?>
                <div class="col-sm-12 col-md-6">
                    <div class="form-group">
                        <label class="text-muted small"><?php echo lang('notes'); ?></label>
                        <div><?php echo escape_output($item->notes); ?></div>
                    </div>
                </div>
                <?php endif; ?>
                <?php if ($item->notes_customer): ?>
                <div class="col-sm-12 col-md-6">
                    <div class="form-group">
                        <label class="text-muted small"><?php echo lang('notes_customer'); ?></label>
                        <div><?php echo escape_output($item->notes_customer); ?></div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Items -->
    <div class="box-wrapper mt-3">
        <div class="table-box">
            <div class="row m-2">
                <div class="col-sm-12">
                    <h4 class="box-title mb-0"><i data-feather="list"></i> <?php echo lang('detail_items'); ?></h4>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-responsive">
                    <thead>
                    <tr>
                        <th class="ir_w_1"><?php echo lang('sn'); ?></th>
                        <th><?php echo lang('product_service'); ?></th>
                        <th><?php echo lang('item_name'); ?></th>
                        <th><?php echo lang('description'); ?></th>
                        <th><?php echo lang('qty'); ?></th>
                        <th><?php echo lang('price'); ?></th>
                        <th><?php echo lang('discount'); ?></th>
                        <th><?php echo lang('subtotal'); ?></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php
                    if ($items && !empty($items)) {
                        $i = 1;
                        foreach ($items as $li) {
                            ?>
                            <tr>
                                <td class="c_center"><?php echo escape_output($i++); ?></td>
                                <td><?php echo escape_output($li->product_name ? $li->product_name : '-'); ?></td>
                                <td><?php echo escape_output($li->item_name ? $li->item_name : '-'); ?></td>
                                <td><?php echo escape_output($li->description ? $li->description : '-'); ?></td>
                                <td><?php echo escape_output(number_format((float)$li->qty, 2)); ?></td>
                                <td><?php echo escape_output(formatAmountForCompany($li->price, $q_company)); ?></td>
                                <td><?php echo escape_output(formatAmountForCompany($li->discount, $q_company)); ?></td>
                                <td><b><?php echo escape_output(formatAmountForCompany($li->subtotal, $q_company)); ?></b></td>
                            </tr>
                            <?php
                        }
                    } else {
                        ?>
                        <tr><td colspan="8" class="text-center"><?php echo lang('no_data_yet'); ?></td></tr>
                        <?php
                    }
                    ?>
                    </tbody>
                </table>
            </div>
            <!-- Totals -->
            <div class="row m-2">
                <div class="col-sm-12 col-md-6 col-lg-5 offset-lg-7">
                    <table class="table qtn-totals-table">
                        <tbody>
                        <tr>
                            <td class="text-muted"><?php echo lang('subtotal'); ?></td>
                            <td class="text-end"><?php echo escape_output(formatAmountForCompany($item->subtotal, $q_company)); ?></td>
                        </tr>
                        <tr>
                            <td class="text-muted"><?php echo lang('discount'); ?></td>
                            <td class="text-end"><?php echo escape_output(formatAmountForCompany($item->total_discount, $q_company)); ?></td>
                        </tr>
                        <tr>
                            <td class="text-muted"><?php echo lang('ppn'); ?> <span class="text-muted small">(<?php echo escape_output(number_format((float)$item->ppn_percent, 2)); ?>%)</span></td>
                            <td class="text-end"><?php echo escape_output(formatAmountForCompany($item->tax_amount, $q_company)); ?></td>
                        </tr>
                        <tr class="qtn-grand-row">
                            <td class="fw-bold"><?php echo lang('grand_total'); ?></td>
                            <td class="text-end fw-bold qtn-grand-value"><?php echo escape_output(formatAmountForCompany($item->grand_total, $q_company)); ?></td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Simple timeline -->
    <div class="box-wrapper mt-3">
        <div class="table-box">
            <div class="row m-2">
                <div class="col-sm-12">
                    <h4 class="box-title mb-0"><i data-feather="clock"></i> <?php echo lang('timeline'); ?></h4>
                </div>
            </div>
            <div class="row m-2">
                <div class="col-sm-12">
                    <div class="qtn-timeline">
                        <div class="qtn-timeline-item">
                            <span class="qtn-timeline-dot qtn-dot-created"></span>
                            <div>
                                <div class="qtn-timeline-title"><?php echo lang('created'); ?></div>
                                <div class="qtn-timeline-meta"><?php echo escape_output(date('d M Y H:i', strtotime($item->created_date))); ?></div>
                            </div>
                        </div>
                        <div class="qtn-timeline-item">
                            <span class="qtn-timeline-dot qtn-dot-status"></span>
                            <div>
                                <div class="qtn-timeline-title"><?php echo lang('last_updated'); ?></div>
                                <div class="qtn-timeline-meta"><?php echo escape_output(date('d M Y H:i', strtotime($item->updated_date))); ?></div>
                            </div>
                        </div>
                        <div class="qtn-timeline-item">
                            <span class="qtn-timeline-dot qtn-dot-status"></span>
                            <div>
                                <div class="qtn-timeline-title"><?php echo lang('status'); ?></div>
                                <div class="qtn-timeline-meta">
                                    <span class="badge qtn-status qtn-status-<?php echo strtolower(escape_output($item->status)); ?>"><?php echo escape_output($item->status); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .qtn-status { font-size: 11px; padding: 4px 9px; color: #fff; }
    .qtn-status-draft { background: #64748b; }
    .qtn-status-sent { background: #2563eb; }
    .qtn-status-approved { background: #16a34a; }
    .qtn-status-rejected { background: #dc2626; }
    .qtn-status-expired { background: #d97706; }
    .qtn-status-converted { background: #7c3aed; }
    .qtn-grand-value { color: #2563eb; font-size: 18px; }
    .qtn-totals-table td { border-top: none; padding: 6px 8px; }
    .qtn-grand-row td { border-top: 2px solid #e2e8f0 !important; font-size: 15px; }
    .qtn-grand-row .qtn-grand-value { font-size: 18px; }
    .qtn-timeline { border-left: 2px solid #e2e8f0; padding-left: 20px; margin-left: 8px; }
    .qtn-timeline-item { position: relative; padding-bottom: 18px; }
    .qtn-timeline-item:last-child { padding-bottom: 0; }
    .qtn-timeline-dot { position: absolute; left: -27px; top: 2px; width: 12px; height: 12px; border-radius: 50%; }
    .qtn-dot-created { background: #2563eb; }
    .qtn-dot-status { background: #16a34a; }
    .qtn-timeline-title { font-weight: 600; color: #0f172a; }
    .qtn-timeline-meta { font-size: 12px; color: #64748b; }
</style>
