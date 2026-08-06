<section class="main-content-wrapper">
    <?php $this->load->view('sales_document/alerts'); ?>

    <section class="content-header">
        <div class="row align-items-center">
            <div class="col-sm-12 col-md-8"><h3 class="top-left-header"><?php echo lang('training_calendar'); ?></h3></div>
            <div class="col-sm-12 col-md-4 text-md-end">
                <a href="<?php echo base_url(); ?>Training/index" class="btn btn-default"><i data-feather="arrow-left"></i> <?php echo lang('back'); ?></a>
            </div>
        </div>
    </section>

    <div class="box-wrapper">
        <div class="table-box">
            <div class="table-responsive">
                <table class="table table-bordered text-center">
                    <thead>
                    <tr>
                        <th><?php echo lang('training_number'); ?></th>
                        <th><?php echo lang('training_title'); ?></th>
                        <th><?php echo lang('customer'); ?></th>
                        <th><?php echo lang('trainer'); ?></th>
                        <th><?php echo lang('location'); ?></th>
                        <th><?php echo lang('schedule_start'); ?></th>
                        <th><?php echo lang('schedule_end'); ?></th>
                        <th><?php echo lang('status'); ?></th>
                        <th class="not-export-col"><?php echo lang('actions'); ?></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($trainings as $training): ?>
                        <tr>
                            <td><b><?php echo escape_output($training->training_no); ?></b></td>
                            <td><?php echo escape_output($training->title); ?></td>
                            <td><?php echo escape_output($training->customer_name ?: '-'); ?></td>
                            <td><?php echo escape_output($training->trainer_name ?: '-'); ?></td>
                            <td><?php echo escape_output($training->location ?: '-'); ?></td>
                            <td><?php echo $training->schedule_start ? escape_output(date('d M Y', strtotime($training->schedule_start))) : '-'; ?></td>
                            <td><?php echo $training->schedule_end ? escape_output(date('d M Y', strtotime($training->schedule_end))) : '-'; ?></td>
                            <td><span class="badge sales-document-badge training-badge-<?php echo escape_output(strtolower(str_replace(' ', '-', $training->status))); ?>"><?php echo lang('training_status_' . strtolower(str_replace(' ', '_', $training->status))); ?></span></td>
                            <td>
                                <a class="btn btn-info" href="<?php echo base_url(); ?>Training/details/<?php echo escape_output($this->custom->encrypt_decrypt($training->id, 'encrypt')); ?>" data-bs-toggle="tooltip" data-bs-original-title="<?php echo lang('detail'); ?>"><i class="fa fa-eye"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($trainings)): ?>
                        <?php $this->load->view('sales_document/empty_table', array('colspan' => 9, 'title' => lang('no_trainings_title'), 'message' => lang('no_trainings_message'), 'icon' => 'calendar')); ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<?php $this->view('common/footer_js'); ?>
