<section class="main-content-wrapper">
    <?php $this->load->view('sales_document/alerts'); ?>

    <section class="content-header">
        <div class="row">
            <div class="col-sm-12">
                <h3 class="top-left-header"><?php echo lang('warranties'); ?></h3>
                <input type="hidden" class="datatable_name" data-title="<?php echo lang('warranties'); ?>" data-id_name="datatable">
            </div>
        </div>
    </section>

    <div class="box-wrapper">
        <div class="table-box">
            <form method="get" action="<?php echo base_url(); ?>Warranty/index">
                <div class="row m-2 align-items-end">
                    <div class="col-sm-12 col-md-5 mb-2">
                        <label><?php echo lang('search'); ?></label>
                        <input type="text" name="search" class="form-control" placeholder="<?php echo lang('search_warranties'); ?>" value="<?php echo escape_output($filters['search']); ?>">
                    </div>
                    <div class="col-sm-12 col-md-3 mb-2">
                        <label><?php echo lang('status'); ?></label>
                        <select name="status" class="form-control select2">
                            <option value=""><?php echo lang('all_status'); ?></option>
                            <?php foreach (array('Active', 'Expired', 'Claimed') as $status): ?>
                                <option value="<?php echo escape_output($status); ?>" <?php echo ($filters['status'] === $status) ? 'selected' : ''; ?>><?php echo lang('warranty_status_' . strtolower($status)); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-sm-12 col-md-4 mb-2 d-flex flex-wrap gap-2">
                        <button type="submit" class="btn bg-blue-btn" data-loading-text="<?php echo lang('processing'); ?>"><i data-feather="filter"></i> <?php echo lang('filter'); ?></button>
                        <a href="<?php echo base_url(); ?>Warranty/index" class="btn btn-default"><i data-feather="rotate-ccw"></i> <?php echo lang('reset'); ?></a>
                        <a href="<?php echo base_url(); ?>Warranty/addEdit" class="btn bg-blue-btn ms-auto"><i data-feather="plus"></i> <?php echo lang('add_warranty'); ?></a>
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                <table id="datatable" class="table table-responsive">
                    <thead>
                    <tr>
                        <th class="ir_w_1"><?php echo lang('sn'); ?></th>
                        <th><?php echo lang('warranty_number'); ?></th>
                        <th><?php echo lang('product_service'); ?></th>
                        <th><?php echo lang('customer'); ?></th>
                        <th><?php echo lang('start_date'); ?></th>
                        <th><?php echo lang('end_date'); ?></th>
                        <th><?php echo lang('status'); ?></th>
                        <th class="ir_w5_txt_center not-export-col"><?php echo lang('actions'); ?></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php $number = count($warranties); ?>
                    <?php foreach ($warranties as $warranty): ?>
                        <tr>
                            <td class="c_center"><?php echo escape_output($number--); ?></td>
                            <td><b><?php echo escape_output($warranty->warranty_no); ?></b></td>
                            <td><?php echo escape_output($warranty->product_service_name ?: '-'); ?></td>
                            <td><?php echo escape_output($warranty->customer_name ?: '-'); ?></td>
                            <td><?php echo $warranty->start_date ? escape_output(date('d M Y', strtotime($warranty->start_date))) : '-'; ?></td>
                            <td><?php echo $warranty->end_date ? escape_output(date('d M Y', strtotime($warranty->end_date))) : '-'; ?></td>
                            <td><span class="badge sales-document-badge warranty-badge-<?php echo escape_output(strtolower($warranty->status)); ?>"><?php echo lang('warranty_status_' . strtolower($warranty->status)); ?></span></td>
                            <td>
                                <div class="btn_group_wrap sales-document-actions">
                                    <a class="btn btn-warning" href="<?php echo base_url(); ?>Warranty/addEdit/<?php echo escape_output($this->custom->encrypt_decrypt($warranty->id, 'encrypt')); ?>" data-bs-toggle="tooltip" data-bs-original-title="<?php echo lang('edit'); ?>"><i class="far fa-edit"></i></a>
                                    <?php if (checkAccess('514', 'update')): ?>
                                    <?php echo form_open(base_url('Warranty/updateStatus/' . $this->custom->encrypt_decrypt($warranty->id, 'encrypt')), array('class' => 'd-inline', 'data-sales-document-form' => '')); ?><select name="status" class="form-select form-select-sm ms-1" style="width:auto;display:inline-block" onchange="this.form.submit()">
                                        <?php foreach (array('Active', 'Expired', 'Claimed') as $w_status): ?><option value="<?php echo escape_output($w_status); ?>" <?php echo $warranty->status === $w_status ? 'selected' : ''; ?>><?php echo lang('warranty_status_' . strtolower($w_status)); ?></option><?php endforeach; ?>
                                    </select><?php echo form_close(); ?>
                                    <?php endif; ?>
                                    <?php if (checkAccess('514', 'delete')): ?>
                                    <a class="delete btn btn-danger" href="<?php echo base_url(); ?>Warranty/delete/<?php echo escape_output($this->custom->encrypt_decrypt($warranty->id, 'encrypt')); ?>" data-bs-toggle="tooltip" data-bs-original-title="<?php echo lang('delete'); ?>"><i class="fa-regular fa-trash-can"></i></a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($warranties)): ?>
                        <?php $this->load->view('sales_document/empty_table', array('colspan' => 8, 'title' => lang('no_warranties_title'), 'message' => lang('no_warranties_message'), 'icon' => 'shield')); ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<?php $this->view('common/footer_js'); ?>
