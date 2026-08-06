<!-- Main content -->
<section class="main-content-wrapper">
    <section class="content-header">
        <h3 class="top-left-header">
            <?php echo $item ? lang('edit_journal') : lang('add_journal'); ?>
        </h3>
    </section>

    <div class="box-wrapper">
        <div class="table-box">
            <?php echo form_open(base_url('Journal/addEdit/' . $encrypted_id)); ?>
            <div class="box-body">
                <div class="row">
                    <div class="col-sm-12 mb-2 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('journal_date'); ?> <span class="required_star">*</span></label>
                            <input tabindex="1" autocomplete="off" type="date" name="journal_date" class="form-control" value="<?php echo escape_output(set_value('journal_date', ($item ? $item->journal_date : date('Y-m-d')))); ?>">
                        </div>
                        <?php if (form_error('journal_date')) { ?>
                            <div class="callout callout-danger my-2"><?php echo form_error('journal_date'); ?></div>
                        <?php } ?>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-8">
                        <div class="form-group">
                            <label><?php echo lang('note'); ?></label>
                            <input tabindex="2" autocomplete="off" type="text" name="note" class="form-control" placeholder="<?php echo lang('note'); ?>" value="<?php echo escape_output(set_value('note', ($item ? $item->note : ''))); ?>">
                        </div>
                        <?php if (form_error('note')) { ?>
                            <div class="callout callout-danger my-2"><?php echo form_error('note'); ?></div>
                        <?php } ?>
                    </div>
                </div>

                <div class="row">
                    <div class="col-sm-12">
                        <h5 class="text-muted mb-2"><?php echo lang('journal_lines'); ?> <span class="required_star">*</span></h5>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                <tr>
                                    <th><?php echo lang('account'); ?></th>
                                    <th class="text-end"><?php echo lang('debit'); ?></th>
                                    <th class="text-end"><?php echo lang('credit'); ?></th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php
                                $line_no = 0;
                                foreach ($lines as $line) {
                                    $line_no++;
                                    ?>
                                    <tr>
                                        <td>
                                            <select name="account_id[]" class="form-control">
                                                <option value=""><?php echo lang('select_account'); ?></option>
                                                <?php foreach ($accounts as $acc): ?>
                                                    <option value="<?php echo escape_output($acc->id); ?>" <?php echo ($line['account_id'] == $acc->id) ? 'selected' : ''; ?>>
                                                        <?php echo escape_output($acc->account_code . ' - ' . $acc->account_name); ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </td>
                                        <td class="text-end">
                                            <input type="number" step="0.01" min="0" name="debit[]" class="form-control text-end" value="<?php echo escape_output($line['debit']); ?>" placeholder="0.00">
                                        </td>
                                        <td class="text-end">
                                            <input type="number" step="0.01" min="0" name="credit[]" class="form-control text-end" value="<?php echo escape_output($line['credit']); ?>" placeholder="0.00">
                                        </td>
                                    </tr>
                                    <?php
                                }
                                ?>
                                </tbody>
                            </table>
                        </div>
                        <p class="text-muted small"><i data-feather="info"></i> <?php echo lang('journal_balance_hint'); ?></p>
                    </div>
                </div>
            </div>
            <div class="box-footer">
                <button type="submit" name="submit" value="submit" class="btn bg-blue-btn me-2">
                    <i data-feather="upload"></i>
                    <?php echo lang('submit'); ?>
                </button>
                <a href="<?php echo base_url(); ?>Journal/index" class="btn btn-default">
                    <i data-feather="x"></i>
                    <?php echo lang('cancel'); ?>
                </a>
            </div>
            <?php echo form_close(); ?>
        </div>
    </div>
</section>
