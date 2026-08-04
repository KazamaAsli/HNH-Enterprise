<section class="main-content-wrapper">
    <?php
    $this->load->view('sales_document/alerts');
    $company = getCompanyInfo();
    $invoice_statuses = array('Draft', 'Unpaid', 'Partially Paid', 'Paid', 'Cancelled');
    ?>

    <section class="content-header">
        <div class="row align-items-center">
            <div class="col-sm-12 col-md-8">
                <h3 class="top-left-header"><?php echo lang('sales_invoices'); ?></h3>
                <input type="hidden" class="datatable_name" data-title="<?php echo lang('sales_invoices'); ?>" data-id_name="datatable">
            </div>
            <div class="col-sm-12 col-md-4 text-md-end">
                <?php if (checkAccess('461', 'add')): ?>
                    <a href="<?php echo base_url(); ?>SalesInvoice/add" class="btn bg-blue-btn"><i data-feather="plus"></i> <?php echo lang('add_sales_invoice'); ?></a>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <div class="box-wrapper">
        <div class="table-box">
            <form method="get" action="<?php echo base_url(); ?>SalesInvoice/index" data-sales-document-form>
                <div class="row m-2 align-items-end">
                    <div class="col-sm-12 col-md-3 mb-2">
                        <label><?php echo lang('search'); ?></label>
                        <input type="text" name="search" class="form-control" placeholder="<?php echo lang('search_sales_invoices'); ?>" value="<?php echo escape_output($filters['search']); ?>">
                    </div>
                    <div class="col-sm-12 col-md-3 mb-2">
                        <label><?php echo lang('customer'); ?></label>
                        <select name="customer_id" class="form-control select2">
                            <option value=""><?php echo lang('all_customers'); ?></option>
                            <?php foreach ($customers as $customer): ?>
                                <option value="<?php echo escape_output($customer->id); ?>" <?php echo (string)$filters['customer_id'] === (string)$customer->id ? 'selected' : ''; ?>><?php echo escape_output($customer->customer_code . ' - ' . $customer->company_name); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-sm-12 col-md-2 mb-2">
                        <label><?php echo lang('status'); ?></label>
                        <select name="status" class="form-control select2">
                            <option value=""><?php echo lang('all_status'); ?></option>
                            <?php foreach ($invoice_statuses as $status): $status_meta = salesDocumentStatusMeta('sales_invoice', $status); ?>
                                <option value="<?php echo escape_output($status); ?>" <?php echo $filters['status'] === $status ? 'selected' : ''; ?>><?php echo escape_output($status_meta['label']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-sm-12 col-md-2 mb-2">
                        <label><?php echo lang('start_date'); ?></label>
                        <input type="text" name="date_from" class="form-control customDatepicker" placeholder="yyyy-mm-dd" value="<?php echo escape_output($filters['date_from']); ?>">
                    </div>
                    <div class="col-sm-12 col-md-2 mb-2">
                        <label><?php echo lang('end_date'); ?></label>
                        <input type="text" name="date_to" class="form-control customDatepicker" placeholder="yyyy-mm-dd" value="<?php echo escape_output($filters['date_to']); ?>">
                    </div>
                    <div class="col-sm-12 mb-2 d-flex gap-2">
                        <button type="submit" class="btn bg-blue-btn" data-loading-text="<?php echo lang('processing'); ?>"><i data-feather="filter"></i> <?php echo lang('filter'); ?></button>
                        <a href="<?php echo base_url(); ?>SalesInvoice/index" class="btn btn-default"><i data-feather="rotate-ccw"></i> <?php echo lang('reset'); ?></a>
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                <table id="datatable" class="table table-responsive">
                    <thead><tr>
                        <th class="ir_w_1"><?php echo lang('sn'); ?></th>
                        <th><?php echo lang('invoice_number'); ?></th>
                        <th><?php echo lang('invoice_date'); ?></th>
                        <th><?php echo lang('sales_order'); ?></th>
                        <th><?php echo lang('customer'); ?></th>
                        <th><?php echo lang('status'); ?></th>
                        <th><?php echo lang('grand_total'); ?></th>
                        <th><?php echo lang('balance_due'); ?></th>
                        <th class="ir_w5_txt_center not-export-col"><?php echo lang('actions'); ?></th>
                    </tr></thead>
                    <tbody>
                    <?php $number = count($invoices); foreach ($invoices as $invoice): ?>
                        <tr>
                            <td class="c_center"><?php echo escape_output($number--); ?></td>
                            <td><b><?php echo escape_output($invoice->invoice_no); ?></b></td>
                            <td><?php echo escape_output(date('d M Y', strtotime($invoice->invoice_date))); ?></td>
                            <td><?php echo escape_output($invoice->sales_order_no ?: '-'); ?></td>
                            <td><?php echo escape_output($invoice->customer_name ?: $invoice->billing_name ?: '-'); ?></td>
                            <?php $status_meta = salesDocumentStatusMeta('sales_invoice', $invoice->status); ?>
                            <td><span class="badge sales-document-badge <?php echo escape_output($status_meta['class']); ?>"><?php echo escape_output($status_meta['label']); ?></span></td>
                            <td><?php echo escape_output(formatAmountForCompany($invoice->grand_total, $company)); ?></td>
                            <td><b><?php echo escape_output(formatAmountForCompany($invoice->balance_due, $company)); ?></b></td>
                            <td><div class="btn_group_wrap sales-document-actions">
                                <a class="btn btn-info" href="<?php echo base_url(); ?>SalesInvoice/details/<?php echo escape_output($this->custom->encrypt_decrypt($invoice->id, 'encrypt')); ?>" data-bs-toggle="tooltip" data-bs-original-title="<?php echo lang('detail'); ?>"><i class="fa fa-eye"></i></a>
                                <a class="btn btn-secondary" target="_blank" href="<?php echo base_url(); ?>SalesInvoice/printInvoice/<?php echo escape_output($this->custom->encrypt_decrypt($invoice->id, 'encrypt')); ?>" data-bs-toggle="tooltip" data-bs-original-title="<?php echo lang('print_invoice'); ?>"><i class="fa fa-print"></i></a>
                            </div></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($invoices)): ?>
                        <?php $this->load->view('sales_document/empty_table', array('colspan' => 9, 'title' => lang('no_sales_invoices_title'), 'message' => lang('no_sales_invoices_message'))); ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<?php $this->view('common/footer_js'); ?>
