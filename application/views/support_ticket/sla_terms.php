<section class="main-content-wrapper">
    <?php $this->load->view('sales_document/alerts'); ?>

    <section class="content-header">
        <div class="row align-items-center">
            <div class="col-sm-12 col-md-8">
                <h3 class="top-left-header"><?php echo lang('sla_terms'); ?></h3>
                <input type="hidden" class="datatable_name" data-title="<?php echo lang('sla_terms'); ?>" data-id_name="datatable">
            </div>
            <div class="col-sm-12 col-md-4 text-md-end">
                <a href="<?php echo base_url(); ?>Support_ticket/index" class="btn btn-default"><i data-feather="arrow-left"></i> <?php echo lang('back'); ?></a>
            </div>
        </div>
    </section>

    <div class="box-wrapper">
        <div class="table-box">
            <?php if (checkAccess('509', 'add')): ?>
            <div class="row m-2 align-items-end">
                <div class="col-sm-12">
                    <?php echo form_open(base_url('Support_ticket/saveSlaTerm')); ?>
                    <div class="row align-items-end">
                        <div class="col-sm-12 col-md-4 mb-2">
                            <label><?php echo lang('sla_name'); ?> <span class="required_star">*</span></label>
                            <input type="text" name="sla_name" class="form-control" placeholder="<?php echo lang('sla_name'); ?>" maxlength="100">
                        </div>
                        <div class="col-sm-12 col-md-3 mb-2">
                            <label><?php echo lang('response_hours'); ?> <span class="required_star">*</span></label>
                            <input type="number" name="response_hours" class="form-control" min="1" value="24">
                        </div>
                        <div class="col-sm-12 col-md-3 mb-2">
                            <label><?php echo lang('resolution_hours'); ?> <span class="required_star">*</span></label>
                            <input type="number" name="resolution_hours" class="form-control" min="1" value="72">
                        </div>
                        <div class="col-sm-12 col-md-2 mb-2">
                            <button type="submit" class="btn bg-blue-btn w-100" data-loading-text="<?php echo lang('processing'); ?>"><i data-feather="plus"></i> <?php echo lang('add_sla_term'); ?></button>
                        </div>
                    </div>
                    <?php echo form_close(); ?>
                </div>
            </div>
            <?php endif; ?>

            <div class="table-responsive">
                <table id="datatable" class="table table-responsive">
                    <thead>
                    <tr>
                        <th class="ir_w_1"><?php echo lang('sn'); ?></th>
                        <th><?php echo lang('sla_name'); ?></th>
                        <th><?php echo lang('response_hours'); ?></th>
                        <th><?php echo lang('resolution_hours'); ?></th>
                        <th class="ir_w5_txt_center not-export-col"><?php echo lang('actions'); ?></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php $number = count($sla_terms); ?>
                    <?php foreach ($sla_terms as $sla): ?>
                        <tr>
                            <td class="c_center"><?php echo escape_output($number--); ?></td>
                            <td><b><?php echo escape_output($sla->sla_name); ?></b></td>
                            <td><?php echo escape_output($sla->response_hours); ?> <?php echo lang('hours'); ?></td>
                            <td><?php echo escape_output($sla->resolution_hours); ?> <?php echo lang('hours'); ?></td>
                            <td><div class="btn_group_wrap sales-document-actions">
                                <?php if (checkAccess('509', 'update')): ?>
                                <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#editSlaModal" data-id="<?php echo escape_output($this->custom->encrypt_decrypt($sla->id, 'encrypt')); ?>" data-name="<?php echo escape_output($sla->sla_name); ?>" data-response="<?php echo escape_output($sla->response_hours); ?>" data-resolution="<?php echo escape_output($sla->resolution_hours); ?>"><i class="far fa-edit"></i></button>
                                <?php endif; ?>
                                <?php if (checkAccess('509', 'delete')): ?>
                                <?php echo form_open(base_url('Support_ticket/deleteSlaTerm/' . $this->custom->encrypt_decrypt($sla->id, 'encrypt')), array('class' => 'd-inline', 'data-sales-document-form' => '')); ?><button type="submit" class="btn btn-danger" onclick="return confirm('<?php echo lang('delete_confirm'); ?>')"><i class="fa-regular fa-trash-can"></i></button><?php echo form_close(); ?>
                                <?php endif; ?>
                            </div></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($sla_terms)): ?>
                        <?php $this->load->view('sales_document/empty_table', array('colspan' => 5, 'title' => lang('no_sla_terms_title'), 'message' => lang('no_sla_terms_message'), 'icon' => 'clock')); ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <?php if (checkAccess('509', 'update')): ?>
    <div class="modal fade" id="editSlaModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document"><div class="modal-content">
            <form method="post" action="<?php echo base_url(); ?>Support_ticket/saveSlaTerm/" id="editSlaForm" data-sales-document-form>
            <div class="modal-header"><h5 class="modal-title"><i data-feather="clock"></i> <?php echo lang('edit_sla_term'); ?></h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
            <div class="modal-body">
                <div class="mb-2"><label><?php echo lang('sla_name'); ?> <span class="text-danger">*</span></label><input type="text" name="sla_name" class="form-control" required maxlength="100"></div>
                <div class="mb-2"><label><?php echo lang('response_hours'); ?> <span class="text-danger">*</span></label><input type="number" name="response_hours" class="form-control" min="1" required></div>
                <div class="mb-2"><label><?php echo lang('resolution_hours'); ?> <span class="text-danger">*</span></label><input type="number" name="resolution_hours" class="form-control" min="1" required></div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-default" data-bs-dismiss="modal"><?php echo lang('close'); ?></button><button type="submit" class="btn btn-primary" data-loading-text="<?php echo lang('processing'); ?>"><?php echo lang('submit'); ?></button></div>
            </form>
        </div></div>
    </div>
    <?php endif; ?>
</section>

<script>
(function () {
    var modal = document.getElementById('editSlaModal');
    if (modal) {
        modal.addEventListener('show.bs.modal', function (event) {
            var btn = event.relatedTarget;
            var form = modal.querySelector('form');
            if (!btn || !btn.dataset.id) {
                return;
            }
            form.action = "<?php echo base_url(); ?>Support_ticket/saveSlaTerm/" + btn.dataset.id;
            form.querySelector('input[name="sla_name"]').value = btn.dataset.name || '';
            form.querySelector('input[name="response_hours"]').value = btn.dataset.response || '24';
            form.querySelector('input[name="resolution_hours"]').value = btn.dataset.resolution || '72';
        });
    }
})();
</script>

<?php $this->view('common/footer_js'); ?>
