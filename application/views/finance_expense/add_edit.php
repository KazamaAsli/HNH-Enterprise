<!-- Main content -->
<section class="main-content-wrapper">
    <section class="content-header">
        <h3 class="top-left-header">
            <?php echo $item ? lang('edit_expense') : lang('add_expense'); ?>
        </h3>
    </section>

    <div class="box-wrapper">
        <div class="table-box">
            <?php echo form_open(base_url('Finance_expense/addEdit/' . $encrypted_id)); ?>
            <div class="box-body">
                <?php if ($item): ?>
                <div class="row mb-3">
                    <div class="col-sm-12 col-md-3">
                        <div class="form-group">
                            <label><?php echo lang('transaction_no'); ?></label>
                            <input type="text" class="form-control" value="<?php echo escape_output($item->transaction_no); ?>" disabled>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
                <div class="row">
                    <div class="col-sm-12 mb-2 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('category'); ?> <span class="required_star">*</span></label>
                            <select name="category_id" class="form-control select2">
                                <option value=""><?php echo lang('select_category'); ?></option>
                                <?php foreach ($categories as $c): ?>
                                    <option value="<?php echo escape_output($c->id); ?>" <?php echo set_select('category_id', $c->id, ($item && $item->category_id == $c->id)); ?>><?php echo escape_output($c->name); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <?php if (form_error('category_id')) { ?>
                            <div class="callout callout-danger my-2"><?php echo form_error('category_id'); ?></div>
                        <?php } ?>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('amount'); ?> <span class="required_star">*</span></label>
                            <input tabindex="2" autocomplete="off" type="text" name="amount" class="form-control" placeholder="<?php echo lang('amount'); ?>" value="<?php echo escape_output(set_value('amount', ($item ? $item->amount : ''))); ?>">
                        </div>
                        <?php if (form_error('amount')) { ?>
                            <div class="callout callout-danger my-2"><?php echo form_error('amount'); ?></div>
                        <?php } ?>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('transaction_date'); ?> <span class="required_star">*</span></label>
                            <input tabindex="3" autocomplete="off" type="text" name="transaction_date" class="form-control datepicker" placeholder="<?php echo lang('transaction_date'); ?>" value="<?php echo escape_output(set_value('transaction_date', ($item && $item->transaction_date ? $item->transaction_date : date('Y-m-d')))); ?>">
                        </div>
                        <?php if (form_error('transaction_date')) { ?>
                            <div class="callout callout-danger my-2"><?php echo form_error('transaction_date'); ?></div>
                        <?php } ?>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-6">
                        <div class="form-group">
                            <label><?php echo lang('project'); ?></label>
                            <select name="project_id" class="form-control select2">
                                <option value=""><?php echo lang('select_project'); ?></option>
                                <?php foreach ($projects as $p): ?>
                                    <option value="<?php echo escape_output($p->id); ?>" <?php echo set_select('project_id', $p->id, ($item && $item->project_id == $p->id)); ?>><?php echo escape_output($p->project_no . ' - ' . $p->project_name); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-6">
                        <div class="form-group">
                            <label><?php echo lang('note'); ?></label>
                            <textarea tabindex="4" class="form-control" rows="3" name="note" placeholder="<?php echo lang('note'); ?>"><?php echo escape_output(set_value('note', ($item ? $item->note : ''))); ?></textarea>
                        </div>
                    </div>
                </div>
            </div>
            <div class="box-footer">
                <button type="submit" name="submit" value="submit" class="btn bg-blue-btn me-2">
                    <i data-feather="upload"></i>
                    <?php echo lang('submit'); ?>
                </button>
                <a href="<?php echo base_url(); ?>Finance_expense/index" class="btn btn-default">
                    <i data-feather="x"></i>
                    <?php echo lang('cancel'); ?>
                </a>
            </div>
            <?php echo form_close(); ?>
        </div>
    </div>
</section>
