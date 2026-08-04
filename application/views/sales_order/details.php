<section class="main-content-wrapper">
    <?php
    $this->load->view('sales_document/alerts');
    $company = getCompanyInfo();
    $status_meta = salesDocumentStatusMeta('sales_order', $item->status);
    ?>

    <section class="content-header">
        <div class="row">
            <div class="col-sm-12 col-md-8">
                <h3 class="top-left-header"><?php echo lang('sales_order_details'); ?></h3>
            </div>
            <div class="col-sm-12 col-md-4 sales-document-header-actions">
                <?php if (in_array($item->status, array('Confirmed', 'In Progress', 'Completed'), true) && checkAccess('475', 'add')): ?>
                    <?php echo form_open(base_url('Project/convertFromSalesOrder/' . escape_output($this->custom->encrypt_decrypt($item->id, 'encrypt'))), array('class' => 'd-inline', 'data-sales-document-form' => '')); ?><button type="submit" class="btn btn-success" data-loading-text="<?php echo lang('processing'); ?>" onclick="return confirm('<?php echo lang('create_project_from_sales_order_confirm'); ?>')"><i data-feather="briefcase"></i> <?php echo lang('create_project'); ?></button><?php echo form_close(); ?>
                <?php endif; ?>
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
                    <span class="badge sales-document-badge <?php echo escape_output($status_meta['class']); ?>"><?php echo escape_output($status_meta['label']); ?></span>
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
                    <?php if (empty($items)): ?>
                        <?php $this->load->view('sales_document/empty_table', array('colspan' => 8, 'title' => lang('no_items_title'), 'message' => lang('no_items_message'))); ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="row m-2"><div class="col-sm-12 col-lg-5 offset-lg-7">
                <table class="table sales-document-summary">
                    <tbody>
                    <tr><td class="text-muted"><?php echo lang('subtotal'); ?></td><td class="text-end"><?php echo escape_output(formatAmountForCompany($item->subtotal, $company)); ?></td></tr>
                    <tr><td class="text-muted"><?php echo lang('discount'); ?></td><td class="text-end"><?php echo escape_output(formatAmountForCompany($item->total_discount, $company)); ?></td></tr>
                    <tr><td class="text-muted"><?php echo lang('ppn'); ?> (<?php echo escape_output(number_format((float)$item->ppn_percent, 2)); ?>%)</td><td class="text-end"><?php echo escape_output(formatAmountForCompany($item->tax_amount, $company)); ?></td></tr>
                    <tr class="fw-bold sales-document-grand-total"><td><?php echo lang('grand_total'); ?></td><td class="text-end text-primary"><?php echo escape_output(formatAmountForCompany($item->grand_total, $company)); ?></td></tr>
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
                            <?php $event_meta = salesDocumentStatusMeta('sales_order', $event->new_status); ?>
                            <td><span class="badge sales-document-badge <?php echo escape_output($event_meta['class']); ?>"><?php echo escape_output($event_meta['label']); ?></span></td>
                            <td><?php echo escape_output($event->notes ?: '-'); ?></td>
                            <td><?php echo escape_output($event->changed_by_name ?: '-'); ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($timeline)): ?>
                        <?php $this->load->view('sales_document/empty_table', array('colspan' => 4, 'title' => lang('no_timeline_title'), 'message' => lang('no_timeline_message'), 'icon' => 'clock')); ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
