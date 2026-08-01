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
                <h3 class="top-left-header"><?php echo lang('follow_up'); ?> </h3>
                <input type="hidden" class="datatable_name" data-title="<?php echo lang('follow_up'); ?>" data-id_name="datatable">
            </div>
            <div class="col-sm-12 col-md-4">
                <a href="<?php echo base_url(); ?>Crm_follow_ups/addEdit" class="btn bg-blue-btn w-100">
                    <i data-feather="plus"></i>
                    <?php echo lang('add_follow_up'); ?>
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
                        <th><?php echo lang('lead'); ?></th>
                        <th><?php echo lang('follow_up_date'); ?></th>
                        <th><?php echo lang('follow_up_time'); ?></th>
                        <th><?php echo lang('pic'); ?></th>
                        <th><?php echo lang('reminder'); ?></th>
                        <th><?php echo lang('status'); ?></th>
                        <th class="ir_w5_txt_center not-export-col"><?php echo lang('actions'); ?></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php
                    if ($follow_ups && !empty($follow_ups)) {
                        $i = count($follow_ups);
                    }
                    foreach ($follow_ups as $item) {
                        ?>
                        <tr>
                            <td class="c_center"><?php echo escape_output($i--); ?></td>
                            <td><?php echo escape_output($item->company_name); ?> (<?php echo escape_output($item->lead_number); ?>)</td>
                            <td><?php echo escape_output(date('d M Y', strtotime($item->follow_up_date))); ?></td>
                            <td><?php echo escape_output($item->follow_up_time); ?></td>
                            <td><?php echo escape_output($item->pic_name ? $item->pic_name : (isset($item->pic_user_name) ? $item->pic_user_name : '')); ?></td>
                            <td><?php echo escape_output($item->reminder); ?></td>
                            <td>
                                <span class="badge crm-fu-status crm-fu-<?php echo strtolower(escape_output($item->status)); ?>"><?php echo escape_output($item->status); ?></span>
                            </td>
                            <td>
                                <div class="btn_group_wrap">
                                    <a class="btn btn-warning" href="<?php echo base_url() ?>Crm_follow_ups/addEdit/<?php echo escape_output($this->custom->encrypt_decrypt($item->id, 'encrypt')); ?>" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="<?php echo lang('edit'); ?>">
                                        <i class="far fa-edit"></i>
                                    </a>
                                    <a class="delete btn btn-danger" href="<?php echo base_url() ?>Crm_follow_ups/delete/<?php echo escape_output($this->custom->encrypt_decrypt($item->id, 'encrypt')); ?>" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="<?php echo lang('delete'); ?>">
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
    .crm-fu-status { font-size: 11px; padding: 4px 9px; color: #fff; }
    .crm-fu-pending { background: #d97706; }
    .crm-fu-done { background: #16a34a; }
    .crm-fu-cancelled { background: #6b7280; }
</style>

<?php $this->view('common/footer_js'); ?>
