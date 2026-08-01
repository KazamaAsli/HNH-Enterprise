<!-- Main content -->
<section class="main-content-wrapper">
    <section class="content-header">
        <h3 class="top-left-header">
            <?php echo $item ? lang('edit_follow_up') : lang('add_follow_up'); ?>
        </h3>
    </section>

    <div class="box-wrapper">
        <div class="table-box">
            <?php echo form_open(base_url('Crm_follow_ups/addEdit/' . $encrypted_id)); ?>
            <div class="box-body">
                <div class="row">
                    <div class="col-sm-12 mb-2 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('lead'); ?> <span class="required_star">*</span></label>
                            <select tabindex="1" name="lead_id" class="form-control select2">
                                <option value=""><?php echo lang('select_lead'); ?></option>
                                <?php foreach ($leads as $l): ?>
                                    <option value="<?php echo escape_output($l->id); ?>" <?php echo set_select('lead_id', $l->id, ($item && $item->lead_id == $l->id)); ?>><?php echo escape_output($l->lead_number); ?> - <?php echo escape_output($l->company_name); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <?php if (form_error('lead_id')) { ?>
                            <div class="callout callout-danger my-2"><?php echo form_error('lead_id'); ?></div>
                        <?php } ?>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('follow_up_date'); ?> <span class="required_star">*</span></label>
                            <input tabindex="2" autocomplete="off" type="text" name="follow_up_date" class="form-control datepicker" placeholder="<?php echo lang('follow_up_date'); ?>" value="<?php echo escape_output(set_value('follow_up_date', ($item ? $item->follow_up_date : date('Y-m-d')))); ?>">
                        </div>
                        <?php if (form_error('follow_up_date')) { ?>
                            <div class="callout callout-danger my-2"><?php echo form_error('follow_up_date'); ?></div>
                        <?php } ?>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('follow_up_time'); ?></label>
                            <input tabindex="3" autocomplete="off" type="time" name="follow_up_time" class="form-control" value="<?php echo escape_output(set_value('follow_up_time', ($item ? $item->follow_up_time : date('H:i')))); ?>">
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('pic'); ?></label>
                            <input tabindex="4" autocomplete="off" type="text" name="pic_name" class="form-control" list="crm_pic_suggestions" placeholder="<?php echo lang('pic'); ?>" value="<?php echo escape_output(set_value('pic_name', ($item ? ($item->pic_name ? $item->pic_name : (isset($item->pic_user_name) ? $item->pic_user_name : '')) : ''))); ?>">
                            <datalist id="crm_pic_suggestions">
                                <?php foreach ($pic_suggestions as $ps): ?>
                                    <option value="<?php echo escape_output($ps); ?>"></option>
                                <?php endforeach; ?>
                            </datalist>
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('reminder'); ?></label>
                            <input tabindex="5" autocomplete="off" type="text" name="reminder" class="form-control" placeholder="<?php echo lang('reminder'); ?>" value="<?php echo escape_output(set_value('reminder', ($item ? $item->reminder : ''))); ?>">
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('status'); ?> <span class="required_star">*</span></label>
                            <select tabindex="6" name="status" class="form-control select2">
                                <option value="Pending" <?php echo set_select('status', 'Pending', (!$item || $item->status == 'Pending')); ?>><?php echo lang('pending'); ?></option>
                                <option value="Done" <?php echo set_select('status', 'Done', ($item && $item->status == 'Done')); ?>><?php echo lang('done'); ?></option>
                                <option value="Cancelled" <?php echo set_select('status', 'Cancelled', ($item && $item->status == 'Cancelled')); ?>><?php echo lang('cancelled'); ?></option>
                            </select>
                        </div>
                        <?php if (form_error('status')) { ?>
                            <div class="callout callout-danger my-2"><?php echo form_error('status'); ?></div>
                        <?php } ?>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-12">
                        <div class="form-group">
                            <label><?php echo lang('notes'); ?></label>
                            <textarea tabindex="7" name="notes" class="form-control" rows="3" placeholder="<?php echo lang('notes'); ?>"><?php echo escape_output(set_value('notes', ($item ? $item->notes : ''))); ?></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="box-footer">
                <button type="submit" name="submit" value="submit" class="btn bg-blue-btn me-2">
                    <i data-feather="upload"></i>
                    <?php echo lang('submit'); ?>
                </button>
                <a class="btn bg-blue-btn" href="<?php echo base_url() ?>Crm_follow_ups/index">
                    <i data-feather="corner-up-left"></i>
                    <?php echo lang('back'); ?>
                </a>
            </div>
            <?php echo form_close(); ?>
        </div>
    </div>
</section>

<?php $this->view('common/footer_js'); ?>

<script>
    $(document).ready(function () {
        // Initialize datepickers (format: yyyy-mm-dd, any date selectable incl. past)
        if (typeof $.fn.datepicker !== 'undefined') {
            $('.datepicker').each(function () {
                if (!$(this).data('datepicker')) {
                    $(this).datepicker({
                        format: 'yyyy-mm-dd',
                        autoclose: true,
                        todayHighlight: true
                    });
                }
            });
        }
    });
</script>
