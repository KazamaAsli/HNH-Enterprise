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
    $status_classes = array('Draft' => 'bg-secondary', 'Unpaid' => 'bg-warning', 'Partially Paid' => 'bg-info', 'Paid' => 'bg-success', 'Cancelled' => 'bg-danger');
    $status_labels = array('Draft' => lang('draft'), 'Unpaid' => lang('invoice_unpaid'), 'Partially Paid' => lang('invoice_partially_paid'), 'Paid' => lang('invoice_paid'), 'Cancelled' => lang('invoice_cancelled'));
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
            <form method="get" action="<?php echo base_url(); ?>SalesInvoice/index">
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
                            <?php foreach ($status_labels as $status => $label): ?>
                                <option value="<?php echo escape_output($status); ?>" <?php echo $filters['status'] === $status ? 'selected' : ''; ?>><?php echo escape_output($label); ?></option>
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
                        <button type="submit" class="btn bg-blue-btn"><i data-feather="filter"></i> <?php echo lang('filter'); ?></button>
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
                            <td><span class="badge <?php echo escape_output(isset($status_classes[$invoice->status]) ? $status_classes[$invoice->status] : 'bg-secondary'); ?>"><?php echo escape_output(isset($status_labels[$invoice->status]) ? $status_labels[$invoice->status] : $invoice->status); ?></span></td>
                            <td><?php echo escape_output(formatAmountForCompany($invoice->grand_total, $company)); ?></td>
                            <td><b><?php echo escape_output(formatAmountForCompany($invoice->balance_due, $company)); ?></b></td>
                            <td><div class="btn_group_wrap">
                                <a class="btn btn-info" href="<?php echo base_url(); ?>SalesInvoice/details/<?php echo escape_output($this->custom->encrypt_decrypt($invoice->id, 'encrypt')); ?>" data-bs-toggle="tooltip" data-bs-original-title="<?php echo lang('detail'); ?>"><i class="fa fa-eye"></i></a>
                                <a class="btn btn-secondary" target="_blank" href="<?php echo base_url(); ?>SalesInvoice/printInvoice/<?php echo escape_output($this->custom->encrypt_decrypt($invoice->id, 'encrypt')); ?>" data-bs-toggle="tooltip" data-bs-original-title="<?php echo lang('print_invoice'); ?>"><i class="fa fa-print"></i></a>
                            </div></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<?php $this->view('common/footer_js'); ?>
