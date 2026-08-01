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
                <h3 class="top-left-header"><?php echo lang('timeline'); ?></h3>
                <input type="hidden" class="datatable_name" data-title="<?php echo lang('timeline'); ?>" data-id_name="datatable">
            </div>
        </div>
    </section>

    <div class="box-wrapper">
        <div class="table-box">
            <form method="get" action="<?php echo base_url(); ?>Crm_timeline/index">
                <div class="row m-2">
                    <div class="col-sm-12 col-md-4">
                        <select name="lead_id" class="form-control select2">
                            <option value=""><?php echo lang('all_leads'); ?></option>
                            <?php foreach ($leads as $l): ?>
                                <option value="<?php echo escape_output($l->id); ?>" <?php echo ($selected_lead_id && $selected_lead_id == $l->id) ? 'selected' : ''; ?>><?php echo escape_output($l->lead_number); ?> - <?php echo escape_output($l->company_name); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-sm-12 col-md-2">
                        <button type="submit" class="btn bg-blue-btn w-100"><i data-feather="filter"></i> <?php echo lang('filter'); ?></button>
                    </div>
                </div>
            </form>

            <div class="row m-2">
                <div class="col-sm-12">
                    <div class="crm-timeline-wrap">
                        <?php
                        if ($timeline && !empty($timeline)) {
                            foreach ($timeline as $t) {
                                ?>
                                <div class="crm-timeline-item">
                                    <div class="crm-timeline-marker crm-tl-<?php echo strtolower(str_replace(' ', '-', escape_output($t->event_type))); ?>"></div>
                                    <div class="crm-timeline-content">
                                        <div class="crm-timeline-head">
                                            <strong><?php echo escape_output($t->title); ?></strong>
                                            <span class="crm-timeline-date"><?php echo escape_output(date('d M Y H:i', strtotime($t->event_date))); ?></span>
                                        </div>
                                        <?php if ($t->company_name): ?>
                                            <div class="crm-timeline-lead">
                                                <a href="<?php echo base_url() ?>Crm_leads/addEdit/<?php echo escape_output($this->custom->encrypt_decrypt($t->lead_id, 'encrypt')); ?>">
                                                    <?php echo escape_output($t->lead_number); ?> - <?php echo escape_output($t->company_name); ?>
                                                </a>
                                            </div>
                                        <?php endif; ?>
                                        <?php if ($t->description): ?>
                                            <div class="crm-timeline-desc"><?php echo escape_output($t->description); ?></div>
                                        <?php endif; ?>
                                        <div class="crm-timeline-by"><?php echo lang('by'); ?>: <?php echo escape_output($t->created_by_name); ?></div>
                                    </div>
                                </div>
                                <?php
                            }
                        } else {
                            ?>
                            <div class="text-center py-4"><?php echo lang('no_data'); ?></div>
                            <?php
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .crm-timeline-wrap {
        position: relative;
        padding-left: 28px;
        border-left: 2px solid #e5e7eb;
        margin-left: 12px;
    }
    .crm-timeline-item {
        position: relative;
        margin-bottom: 22px;
    }
    .crm-timeline-marker {
        position: absolute;
        left: -35px;
        top: 4px;
        width: 14px;
        height: 14px;
        border-radius: 50%;
        border: 3px solid #fff;
        box-shadow: 0 0 0 2px #cbd5e1;
    }
    .crm-tl-lead-created { background: #2563eb; }
    .crm-tl-status-changed { background: #d97706; }
    .crm-tl-activity { background: #0891b2; }
    .crm-tl-follow-up { background: #7c3aed; }
    .crm-timeline-content {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 12px 14px;
        box-shadow: 0 1px 3px rgba(0,0,0,.04);
    }
    .crm-timeline-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 6px;
    }
    .crm-timeline-date { font-size: 12px; color: #6b7280; }
    .crm-timeline-lead { margin-top: 6px; font-size: 13px; }
    .crm-timeline-desc { margin-top: 4px; color: #374151; font-size: 13px; }
    .crm-timeline-by { margin-top: 6px; font-size: 11px; color: #9ca3af; }
</style>

<?php $this->view('common/footer_js'); ?>
