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
    $company = getCompanyInfo();
    ?>

    <section class="content-header">
        <div class="row">
            <div class="col-sm-12 col-md-8">
                <h3 class="top-left-header"><?php echo lang('closing'); ?> </h3>
            </div>
            <div class="col-sm-12 col-md-4">
                <button type="button" class="btn bg-blue-btn w-100" data-bs-toggle="modal" data-bs-target="#closePeriodModal">
                    <i data-feather="lock"></i>
                    <?php echo lang('close_period'); ?>
                </button>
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
                        <th><?php echo lang('period'); ?></th>
                        <th><?php echo lang('status'); ?></th>
                        <th><?php echo lang('closed_by'); ?></th>
                        <th><?php echo lang('closed_date'); ?></th>
                        <th><?php echo lang('notes'); ?></th>
                        <th class="ir_w5_txt_center not-export-col"><?php echo lang('actions'); ?></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php
                    if ($closings && !empty($closings)) {
                        $i = count($closings);
                    }
                    foreach ($closings as $item) {
                        ?>
                        <tr>
                            <td class="c_center"><?php echo escape_output($i--); ?></td>
                            <td><b><?php echo escape_output($item->period); ?></b></td>
                            <td>
                                <?php if ($item->status === 'Closed'): ?>
                                    <span class="badge bg-danger"><?php echo lang('closed'); ?></span>
                                <?php else: ?>
                                    <span class="badge bg-success"><?php echo lang('open'); ?></span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo escape_output($item->closed_by_name); ?></td>
                            <td><?php echo $item->closed_date ? escape_output(date('d M Y H:i', strtotime($item->closed_date))) : '-'; ?></td>
                            <td><?php echo escape_output($item->notes); ?></td>
                            <td>
                                <?php if ($item->status === 'Closed'): ?>
                                    <form method="post" action="<?php echo base_url(); ?>Closing/reopenPeriod" class="d-inline">
                                        <input type="hidden" name="period" value="<?php echo escape_output($item->period); ?>">
                                        <button type="submit" class="btn btn-warning" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="<?php echo lang('reopen_period'); ?>">
                                            <i class="fa fa-unlock"></i>
                                        </button>
                                    </form>
                                <?php endif; ?>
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

<!-- Close Period Modal -->
<div class="modal fade" id="closePeriodModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <?php echo form_open(base_url('Closing/closePeriod')); ?>
            <div class="modal-header">
                <h5 class="modal-title"><?php echo lang('close_period'); ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="form-group mb-2">
                    <label><?php echo lang('period'); ?> <span class="required_star">*</span></label>
                    <input type="month" name="period" class="form-control" value="<?php echo escape_output(date('Y-m')); ?>" required>
                </div>
                <div class="form-group mb-2">
                    <label><?php echo lang('notes'); ?></label>
                    <textarea name="notes" class="form-control" rows="2" placeholder="<?php echo lang('notes'); ?>"></textarea>
                </div>
                <p class="text-muted small"><i data-feather="info"></i> <?php echo lang('close_period_hint'); ?></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-bs-dismiss="modal"><?php echo lang('close'); ?></button>
                <button type="submit" name="submit" value="submit" class="btn bg-blue-btn">
                    <i data-feather="lock"></i>
                    <?php echo lang('close_period'); ?>
                </button>
            </div>
            <?php echo form_close(); ?>
        </div>
    </div>
</div>

<?php $this->view('common/footer_js'); ?>
