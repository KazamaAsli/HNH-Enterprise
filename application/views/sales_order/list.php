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
    $status_classes = array(
        'Draft' => 'bg-secondary',
        'Confirmed' => 'bg-primary',
        'In Progress' => 'bg-info',
        'Completed' => 'bg-success',
        'Cancelled' => 'bg-danger',
    );
    ?>

    <section class="content-header">
        <div class="row">
            <div class="col-sm-12">
                <h3 class="top-left-header"><?php echo lang('sales_orders'); ?></h3>
                <input type="hidden" class="datatable_name" data-title="<?php echo lang('sales_orders'); ?>" data-id_name="datatable">
            </div>
        </div>
    </section>

    <div class="box-wrapper">
        <div class="table-box">
            <form method="get" action="<?php echo base_url(); ?>SalesOrder/index">
                <div class="row m-2 align-items-end">
                    <div class="col-sm-12 col-md-3 mb-2">
                        <label><?php echo lang('search'); ?></label>
                        <input type="text" name="search" class="form-control" placeholder="<?php echo lang('search_sales_orders'); ?>" value="<?php echo escape_output($filters['search']); ?>">
                    </div>
                    <div class="col-sm-12 col-md-3 mb-2">
                        <label><?php echo lang('customer'); ?></label>
                        <select name="customer_id" class="form-control select2">
                            <option value=""><?php echo lang('all_customers'); ?></option>
                            <?php foreach ($customers as $customer): ?>
                                <option value="<?php echo escape_output($customer->id); ?>" <?php echo ((string)$filters['customer_id'] === (string)$customer->id) ? 'selected' : ''; ?>>
                                    <?php echo escape_output($customer->customer_code . ' - ' . $customer->company_name); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-sm-12 col-md-2 mb-2">
                        <label><?php echo lang('status'); ?></label>
                        <select name="status" class="form-control select2">
                            <option value=""><?php echo lang('all_status'); ?></option>
                            <?php foreach (array('Draft', 'Confirmed', 'In Progress', 'Completed', 'Cancelled') as $status): ?>
                                <option value="<?php echo escape_output($status); ?>" <?php echo ($filters['status'] === $status) ? 'selected' : ''; ?>><?php echo lang(strtolower(str_replace(' ', '_', $status))); ?></option>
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
                    <div class="col-sm-12 mb-2 d-flex flex-wrap gap-2">
                        <button type="submit" class="btn bg-blue-btn"><i data-feather="filter"></i> <?php echo lang('filter'); ?></button>
                        <a href="<?php echo base_url(); ?>SalesOrder/index" class="btn bg-blue-btn"><i data-feather="rotate-ccw"></i> <?php echo lang('reset'); ?></a>
                        <a href="<?php echo base_url(); ?>SalesOrder/export<?php echo array_filter($filters) ? '?' . http_build_query(array_filter($filters)) : ''; ?>" class="btn btn-success ms-auto">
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
                        <th><?php echo lang('sales_order_number'); ?></th>
                        <th><?php echo lang('sales_order_date'); ?></th>
                        <th><?php echo lang('customer'); ?></th>
                        <th><?php echo lang('quotation_reference'); ?></th>
                        <th><?php echo lang('status'); ?></th>
                        <th><?php echo lang('target_completion_date'); ?></th>
                        <th><?php echo lang('grand_total'); ?></th>
                        <th class="ir_w5_txt_center not-export-col"><?php echo lang('actions'); ?></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php $number = count($sales_orders); ?>
                    <?php foreach ($sales_orders as $sales_order): ?>
                        <tr>
                            <td class="c_center"><?php echo escape_output($number--); ?></td>
                            <td><b><?php echo escape_output($sales_order->sales_order_no); ?></b></td>
                            <td><?php echo escape_output(date('d M Y', strtotime($sales_order->sales_order_date))); ?></td>
                            <td><?php echo escape_output($sales_order->customer_name ?: '-'); ?></td>
                            <td><?php echo escape_output($sales_order->quotation_no ?: '-'); ?></td>
                            <td><span class="badge <?php echo escape_output(isset($status_classes[$sales_order->status]) ? $status_classes[$sales_order->status] : 'bg-secondary'); ?>"><?php echo escape_output($sales_order->status); ?></span></td>
                            <td><?php echo $sales_order->target_completion_date ? escape_output(date('d M Y', strtotime($sales_order->target_completion_date))) : '-'; ?></td>
                            <td><?php echo escape_output(formatAmountForCompany($sales_order->grand_total, getCompanyInfo())); ?></td>
                            <td>
                                <div class="btn_group_wrap">
                                    <a class="btn btn-info" href="<?php echo base_url(); ?>SalesOrder/details/<?php echo escape_output($this->custom->encrypt_decrypt($sales_order->id, 'encrypt')); ?>" data-bs-toggle="tooltip" data-bs-original-title="<?php echo lang('detail'); ?>"><i class="fa fa-eye"></i></a>
                                    <a class="btn btn-warning" href="<?php echo base_url(); ?>SalesOrder/addEdit/<?php echo escape_output($this->custom->encrypt_decrypt($sales_order->id, 'encrypt')); ?>" data-bs-toggle="tooltip" data-bs-original-title="<?php echo lang('edit'); ?>"><i class="far fa-edit"></i></a>
                                    <?php if ($sales_order->status !== 'Completed'): ?>
                                        <a class="delete btn btn-danger" href="<?php echo base_url(); ?>SalesOrder/delete/<?php echo escape_output($this->custom->encrypt_decrypt($sales_order->id, 'encrypt')); ?>" data-bs-toggle="tooltip" data-bs-original-title="<?php echo lang('delete'); ?>"><i class="fa-regular fa-trash-can"></i></a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<?php $this->view('common/footer_js'); ?>

