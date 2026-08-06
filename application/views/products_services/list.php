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
                <h3 class="top-left-header"><?php echo lang('products_services'); ?> </h3>
                <input type="hidden" class="datatable_name" data-title="<?php echo lang('products_services'); ?>" data-id_name="datatable">
            </div>
            <div class="col-sm-12 col-md-4">
                <a href="<?php echo base_url(); ?>Products_services/addEdit" class="btn bg-blue-btn w-100">
                    <i data-feather="plus"></i>
                    <?php echo lang('add'); ?> <?php echo lang('product_service'); ?>
                </a>
            </div>
        </div>
    </section>

    <!-- Filters -->
    <div class="box-wrapper mb-2">
        <div class="table-box">
            <form method="get" action="<?php echo base_url(); ?>Products_services/index" class="row g-2 align-items-end p-2">
                <div class="col-sm-12 col-md-3">
                    <div class="form-group mb-0">
                        <label><?php echo lang('search'); ?></label>
                        <input type="text" name="search" class="form-control" placeholder="<?php echo lang('name') . ' / ' . lang('sku') . ' / ' . lang('barcode'); ?>" value="<?php echo escape_output(isset($filters['search']) ? $filters['search'] : ''); ?>">
                    </div>
                </div>
                <div class="col-sm-6 col-md-2">
                    <div class="form-group mb-0">
                        <label><?php echo lang('type'); ?></label>
                        <select name="type" class="form-control">
                            <option value=""><?php echo lang('all_types'); ?></option>
                            <option value="PRODUCT" <?php echo (isset($filters['type']) && $filters['type'] == 'PRODUCT') ? 'selected' : ''; ?>><?php echo lang('product'); ?></option>
                            <option value="SERVICE" <?php echo (isset($filters['type']) && $filters['type'] == 'SERVICE') ? 'selected' : ''; ?>><?php echo lang('service'); ?></option>
                        </select>
                    </div>
                </div>
                <div class="col-sm-6 col-md-3">
                    <div class="form-group mb-0">
                        <label><?php echo lang('category'); ?></label>
                        <select name="category_id" class="form-control">
                            <option value=""><?php echo lang('all_categories'); ?></option>
                            <?php foreach ($categories as $c): ?>
                                <option value="<?php echo escape_output($c->id); ?>" <?php echo (isset($filters['category_id']) && $filters['category_id'] == $c->id) ? 'selected' : ''; ?>><?php echo escape_output($c->name); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="col-sm-6 col-md-2">
                    <div class="form-group mb-0">
                        <label><?php echo lang('brand'); ?></label>
                        <select name="brand_id" class="form-control">
                            <option value=""><?php echo lang('all_brands'); ?></option>
                            <?php foreach ($brands as $b): ?>
                                <option value="<?php echo escape_output($b->id); ?>" <?php echo (isset($filters['brand_id']) && $filters['brand_id'] == $b->id) ? 'selected' : ''; ?>><?php echo escape_output($b->name); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="col-sm-6 col-md-2">
                    <button type="submit" class="btn bg-blue-btn w-100"><i data-feather="filter"></i> <?php echo lang('filter'); ?></button>
                </div>
            </form>
        </div>
    </div>

    <div class="box-wrapper">
        <div class="table-box">
            <div class="table-responsive">
                <table id="datatable" class="table table-responsive">
                    <thead>
                    <tr>
                        <th class="ir_w_1"><?php echo lang('sn'); ?></th>
                        <th><?php echo lang('name'); ?></th>
                        <th><?php echo lang('type'); ?></th>
                        <th><?php echo lang('sku'); ?></th>
                        <th><?php echo lang('category'); ?></th>
                        <th><?php echo lang('brand'); ?></th>
                        <th><?php echo lang('unit'); ?></th>
                        <th><?php echo lang('price'); ?></th>
                        <th><?php echo lang('margin'); ?></th>
                        <th><?php echo lang('status'); ?></th>
                        <th class="ir_w5_txt_center not-export-col"><?php echo lang('actions'); ?></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php
                    if ($products_services && !empty($products_services)) {
                        $i = count($products_services);
                    }
                    foreach ($products_services as $item) {
                        ?>
                        <tr>
                            <td class="c_center"><?php echo escape_output($i--); ?></td>
                            <td>
                                <?php echo escape_output($item->name); ?>
                                <?php if ($item->is_bundle == 1): ?>
                                    <span class="badge enterprise-badge-bundle"><?php echo lang('bundle'); ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($item->type == 'PRODUCT'): ?>
                                    <span class="badge enterprise-badge-product"><?php echo lang('product'); ?></span>
                                <?php else: ?>
                                    <span class="badge enterprise-badge-service"><?php echo lang('service'); ?></span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo escape_output($item->sku); ?></td>
                            <td><?php echo escape_output($item->category_name); ?></td>
                            <td><?php echo escape_output($item->brand_name); ?></td>
                            <td><?php echo escape_output($item->unit_name); ?></td>
                            <td><?php echo escape_output(number_format((float)$item->price, 2)); ?></td>
                            <td><?php echo escape_output(number_format((float)$item->margin_percent, 2) . '%'); ?></td>
                            <td>
                                <?php if ($item->status == 'Active'): ?>
                                    <span class="badge enterprise-badge-active"><?php echo lang('active'); ?></span>
                                <?php else: ?>
                                    <span class="badge enterprise-badge-inactive"><?php echo lang('inactive'); ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="btn_group_wrap">
                                    <a class="btn btn-warning" href="<?php echo base_url() ?>Products_services/addEdit/<?php echo escape_output($this->custom->encrypt_decrypt($item->id, 'encrypt')); ?>" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="<?php echo lang('edit'); ?>">
                                        <i class="far fa-edit"></i>
                                    </a>
                                    <a class="delete btn btn-danger" href="<?php echo base_url() ?>Products_services/delete/<?php echo escape_output($this->custom->encrypt_decrypt($item->id, 'encrypt')); ?>" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="<?php echo lang('delete'); ?>">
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
    .enterprise-badge-product { background: #1d4ed8; color: #fff; font-size: 12px; padding: 4px 10px; }
    .enterprise-badge-service { background: #7c3aed; color: #fff; font-size: 12px; padding: 4px 10px; }
    .enterprise-badge-active { background: #16a34a; color: #fff; font-size: 12px; padding: 4px 10px; }
    .enterprise-badge-inactive { background: #6b7280; color: #fff; font-size: 12px; padding: 4px 10px; }
    .enterprise-badge-bundle { background: #d97706; color: #fff; font-size: 11px; padding: 3px 8px; margin-left: 4px; }
</style>

<?php $this->view('common/footer_js'); ?>
