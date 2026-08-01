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
                <h3 class="top-left-header"><?php echo lang('crm_companies'); ?> </h3>
                <input type="hidden" class="datatable_name" data-title="<?php echo lang('crm_companies'); ?>" data-id_name="datatable">
            </div>
            <div class="col-sm-12 col-md-4">
                <a href="<?php echo base_url(); ?>Crm_companies/addEdit" class="btn bg-blue-btn w-100">
                    <i data-feather="plus"></i>
                    <?php echo lang('add_crm_company'); ?>
                </a>
            </div>
        </div>
    </section>

    <div class="box-wrapper">
        <div class="table-box">
            <div class="table-responsive">
                <table id="datatable" class="table table-responsive">
                    <thead>
                    <tr>
                        <th class="ir_w_1"><?php echo lang('sn'); ?></th>
                        <th><?php echo lang('name'); ?></th>
                        <th><?php echo lang('business_type'); ?></th>
                        <th><?php echo lang('owner'); ?></th>
                        <th><?php echo lang('phone'); ?></th>
                        <th><?php echo lang('whatsapp'); ?></th>
                        <th><?php echo lang('email'); ?></th>
                        <th><?php echo lang('website'); ?></th>
                        <th class="ir_w5_txt_center not-export-col"><?php echo lang('actions'); ?></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php
                    if ($companies && !empty($companies)) {
                        $i = count($companies);
                    }
                    foreach ($companies as $item) {
                        ?>
                        <tr>
                            <td class="c_center"><?php echo escape_output($i--); ?></td>
                            <td><?php echo escape_output($item->name); ?></td>
                            <td><?php echo escape_output($item->business_type); ?></td>
                            <td><?php echo escape_output($item->owner ? $item->owner : (isset($item->owner_user_name) ? $item->owner_user_name : '')); ?></td>
                            <td><?php echo escape_output($item->phone); ?></td>
                            <td><?php echo escape_output($item->whatsapp); ?></td>
                            <td><?php echo escape_output($item->email); ?></td>
                            <td><?php echo escape_output($item->website); ?></td>
                            <td>
                                <div class="btn_group_wrap">
                                    <a class="btn btn-warning" href="<?php echo base_url() ?>Crm_companies/addEdit/<?php echo escape_output($this->custom->encrypt_decrypt($item->id, 'encrypt')); ?>" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="<?php echo lang('edit'); ?>">
                                        <i class="far fa-edit"></i>
                                    </a>
                                    <a class="delete btn btn-danger" href="<?php echo base_url() ?>Crm_companies/delete/<?php echo escape_output($this->custom->encrypt_decrypt($item->id, 'encrypt')); ?>" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="<?php echo lang('delete'); ?>">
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

<?php $this->view('common/footer_js'); ?>
