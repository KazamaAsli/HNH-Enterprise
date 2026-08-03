<section class="main-content-wrapper">
    <?php
    if ($this->session->flashdata('exception')) {
        echo '<section class="alert-wrapper"><div class="alert alert-success alert-dismissible fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button><div class="alert-body"><p class="m-0"><i class="icon fa fa-check"></i> ';
        echo escape_output($this->session->flashdata('exception'));
        unset($_SESSION['exception']);
        echo '</p></div></div></section>';
    }
    if ($this->session->flashdata('exception_er')) {
        echo '<section class="alert-wrapper"><div class="alert alert-danger alert-dismissible fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button><div class="alert-body"><p class="m-0"><i class="icon fa fa-exclamation-triangle"></i> ';
        echo escape_output($this->session->flashdata('exception_er'));
        unset($_SESSION['exception_er']);
        echo '</p></div></div></section>';
    }
    $company = getCompanyInfo();
    $status_classes = array('Draft' => 'bg-secondary', 'Confirmed' => 'bg-primary', 'In Progress' => 'bg-info', 'Completed' => 'bg-success', 'Cancelled' => 'bg-danger');
    ?>

    <section class="content-header">
        <div class="row">
            <div class="col-sm-12 col-md-8">
                <h3 class="top-left-header"><?php echo lang('sales_order_details'); ?></h3>
            </div>
            <div class="col-sm-12 col-md-4 d-flex gap-2 justify-content-md-end">
                <a href="<?php echo base_url(); ?>SalesOrder/addEdit/<?php echo escape_output($this->custom->encrypt_decrypt($item->id, 'encrypt')); ?>" class="btn bg-blue-btn"><i data-feather="edit"></i> <?php echo lang('edit'); ?></a>
                <a href="<?php echo base_url(); ?>SalesOrder/index" class="btn btn-default"><i data-feather="arrow-left"></i> <?php echo lang('back'); ?></a>
            </div>
        </div>
    </section>

    <div class="box-wrapper">
        <div class="table-box">
            <div class="row m-2 align-items-center">
                <div class="col-sm-12 col-md-8">
                    <h4 class="box-title mb-0"><i data-feather="file-text"></i> <?php echo lang('sales_order_number'); ?>: <b><?php echo escape_output($item->sales_order_no); ?></b></h4>
                </div>
                <div class="col-sm-12 col-md-4 text-md-end">
                    <span class="badge <?php echo escape_output(isset($status_classes[$item->status]) ? $status_classes[$item->status] : 'bg-secondary'); ?>"><?php echo escape_output($item->status); ?></span>
                </div>
            </div>
            <div class="row m-2">
                <div class="col-sm-12 col-md-3"><label class="text-muted small"><?php echo lang('sales_order_date'); ?></label><div><b><?php echo escape_output(date('d M Y', strtotime($item->sales_order_date))); ?></b></div></div>
                <div class="col-sm-12 col-md-3"><label class="text-muted small"><?php echo lang('quotation_reference'); ?></label><div><a href="<?php echo base_url(); ?>Quotation/details/<?php echo escape_output($this->custom->encrypt_decrypt($item->quotation_id, 'encrypt')); ?>"><b><?php echo escape_output($item->quotation_no); ?></b></a></div></div>
                <div class="col-sm-12 col-md-3"><label class="text-muted small"><?php echo lang('customer_pic'); ?></label><div><b><?php echo escape_output($item->customer_pic ?: '-'); ?></b></div></div>
                <div class="col-sm-12 col-md-3"><label class="text-muted small"><?php echo lang('grand_total'); ?></label><div class="text-primary"><b><?php echo escape_output(formatAmountForCompany($item->grand_total, $company)); ?></b></div></div>
            </div>
        </div>
    </div>

    <div class="box-wrapper mt-3">
        <div class="table-box">
            <div class="row m-2"><div class="col-sm-12"><h4 class="box-title"><i data-feather="user"></i> <?php echo lang('customer_information'); ?></h4></div></div>
            <div class="row m-2">
                <div class="col-sm-12 col-md-4 mb-2"><label class="text-muted small"><?php echo lang('customer_code'); ?></label><div><b><?php echo escape_output($item->customer_code ?: '-'); ?></b></div></div>
                <div class="col-sm-12 col-md-4 mb-2"><label class="text-muted small"><?php echo lang('company_name'); ?></label><div><b><?php echo escape_output($item->customer_name ?: '-'); ?></b></div></div>
                <div class="col-sm-12 col-md-4 mb-2"><label class="text-muted small"><?php echo lang('contact_person'); ?></label><div><?php echo escape_output($item->master_customer_pic ?: '-'); ?></div></div>
                <div class="col-sm-12 col-md-4 mb-2"><label class="text-muted small"><?php echo lang('phone'); ?></label><div><?php echo escape_output($item->phone ?: '-'); ?></div></div>
                <div class="col-sm-12 col-md-4 mb-2"><label class="text-muted small"><?php echo lang('email'); ?></label><div><?php echo escape_output($item->email ?: '-'); ?></div></div>
                <div class="col-sm-12 col-md-4 mb-2"><label class="text-muted small"><?php echo lang('address'); ?></label><div><?php echo escape_output($item->address ?: '-'); ?></div></div>
                <?php if ($item->notes_customer): ?><div class="col-sm-12 mt-2"><label class="text-muted small"><?php echo lang('notes_customer'); ?></label><div><?php echo escape_output($item->notes_customer); ?></div></div><?php endif; ?>
            </div>
        </div>
    </div>

    <div class="box-wrapper mt-3">
        <div class="table-box">
            <div class="row m-2"><div class="col-sm-12"><h4 class="box-title"><i data-feather="list"></i> <?php echo lang('detail_items'); ?></h4></div></div>
            <div class="table-responsive">
                <table class="table table-responsive">
                    <thead><tr><th class="ir_w_1"><?php echo lang('sn'); ?></th><th><?php echo lang('product_service'); ?></th><th><?php echo lang('item_name'); ?></th><th><?php echo lang('description'); ?></th><th><?php echo lang('qty'); ?></th><th><?php echo lang('price'); ?></th><th><?php echo lang('discount'); ?></th><th><?php echo lang('subtotal'); ?></th></tr></thead>
                    <tbody>
                    <?php $number = 1; foreach ($items as $line): ?>
                        <tr>
                            <td class="c_center"><?php echo escape_output($number++); ?></td>
                            <td><?php echo escape_output($line->product_name ?: '-'); ?></td>
                            <td><?php echo escape_output($line->item_name ?: '-'); ?></td>
                            <td><?php echo escape_output($line->description ?: '-'); ?></td>
                            <td><?php echo escape_output(number_format((float)$line->qty, 2)); ?></td>
                            <td><?php echo escape_output(formatAmountForCompany($line->price, $company)); ?></td>
                            <td><?php echo escape_output(formatAmountForCompany($line->discount, $company)); ?></td>
                            <td><b><?php echo escape_output(formatAmountForCompany($line->subtotal, $company)); ?></b></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="row m-2"><div class="col-sm-12 col-lg-5 offset-lg-7">
                <table class="table">
                    <tbody>
                    <tr><td class="text-muted"><?php echo lang('subtotal'); ?></td><td class="text-end"><?php echo escape_output(formatAmountForCompany($item->subtotal, $company)); ?></td></tr>
                    <tr><td class="text-muted"><?php echo lang('discount'); ?></td><td class="text-end"><?php echo escape_output(formatAmountForCompany($item->total_discount, $company)); ?></td></tr>
                    <tr><td class="text-muted"><?php echo lang('ppn'); ?> (<?php echo escape_output(number_format((float)$item->ppn_percent, 2)); ?>%)</td><td class="text-end"><?php echo escape_output(formatAmountForCompany($item->tax_amount, $company)); ?></td></tr>
                    <tr class="fw-bold"><td><?php echo lang('grand_total'); ?></td><td class="text-end text-primary"><?php echo escape_output(formatAmountForCompany($item->grand_total, $company)); ?></td></tr>
                    </tbody>
                </table>
            </div></div>
        </div>
    </div>

    <div class="box-wrapper mt-3">
        <div class="table-box">
            <div class="row m-2"><div class="col-sm-12"><h4 class="box-title"><i data-feather="calendar"></i> <?php echo lang('execution'); ?></h4></div></div>
            <div class="row m-2">
                <div class="col-sm-12 col-md-3 mb-2"><label class="text-muted small"><?php echo lang('start_date'); ?></label><div><b><?php echo $item->start_date ? escape_output(date('d M Y', strtotime($item->start_date))) : '-'; ?></b></div></div>
                <div class="col-sm-12 col-md-3 mb-2"><label class="text-muted small"><?php echo lang('target_completion_date'); ?></label><div><b><?php echo $item->target_completion_date ? escape_output(date('d M Y', strtotime($item->target_completion_date))) : '-'; ?></b></div></div>
                <div class="col-sm-12 col-md-3 mb-2"><label class="text-muted small"><?php echo lang('internal_pic'); ?></label><div><b><?php echo escape_output($item->internal_pic_name ?: lang('not_assigned')); ?></b></div></div>
                <div class="col-sm-12 mt-2"><label class="text-muted small"><?php echo lang('internal_notes'); ?></label><div><?php echo escape_output($item->internal_notes ?: '-'); ?></div></div>
            </div>
        </div>
    </div>

    <div class="box-wrapper mt-3">
        <div class="table-box">
            <div class="row m-2"><div class="col-sm-12"><h4 class="box-title"><i data-feather="clock"></i> <?php echo lang('timeline'); ?></h4></div></div>
            <div class="table-responsive">
                <table class="table table-responsive">
                    <thead><tr><th><?php echo lang('date'); ?></th><th><?php echo lang('status'); ?></th><th><?php echo lang('notes'); ?></th><th><?php echo lang('updated_by'); ?></th></tr></thead>
                    <tbody>
                    <?php foreach ($timeline as $event): ?>
                        <tr>
                            <td><?php echo escape_output(date('d M Y H:i', strtotime($event->changed_date))); ?></td>
                            <td><span class="badge <?php echo escape_output(isset($status_classes[$event->new_status]) ? $status_classes[$event->new_status] : 'bg-secondary'); ?>"><?php echo escape_output($event->new_status); ?></span></td>
                            <td><?php echo escape_output($event->notes ?: '-'); ?></td>
                            <td><?php echo escape_output($event->changed_by_name ?: '-'); ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

