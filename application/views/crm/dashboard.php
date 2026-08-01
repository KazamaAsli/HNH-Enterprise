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
                <h3 class="top-left-header"><?php echo lang('crm_dashboard'); ?></h3>
            </div>
            <div class="col-sm-12 col-md-4">
                <a href="<?php echo base_url(); ?>Crm_leads/addEdit" class="btn bg-blue-btn w-100">
                    <i data-feather="plus"></i>
                    <?php echo lang('add_lead'); ?>
                </a>
            </div>
        </div>
    </section>

    <div class="row">
        <div class="col-sm-12 col-md-6 col-lg-3">
            <div class="enterprise-stat-card">
                <div class="enterprise-stat-icon crm-total">
                    <i data-feather="users"></i>
                </div>
                <div class="enterprise-stat-body">
                    <span class="enterprise-stat-label"><?php echo lang('total_leads'); ?></span>
                    <span class="enterprise-stat-value"><?php echo escape_output($stats['total_leads']); ?></span>
                </div>
            </div>
        </div>
        <div class="col-sm-12 col-md-6 col-lg-3">
            <div class="enterprise-stat-card">
                <div class="enterprise-stat-icon crm-new">
                    <i data-feather="user-plus"></i>
                </div>
                <div class="enterprise-stat-body">
                    <span class="enterprise-stat-label"><?php echo lang('new_leads'); ?></span>
                    <span class="enterprise-stat-value"><?php echo escape_output($stats['new_leads']); ?></span>
                </div>
            </div>
        </div>
        <div class="col-sm-12 col-md-6 col-lg-3">
            <div class="enterprise-stat-card">
                <div class="enterprise-stat-icon crm-follow">
                    <i data-feather="calendar"></i>
                </div>
                <div class="enterprise-stat-body">
                    <span class="enterprise-stat-label"><?php echo lang('follow_up_today'); ?></span>
                    <span class="enterprise-stat-value"><?php echo escape_output($stats['follow_up_today']); ?></span>
                </div>
            </div>
        </div>
        <div class="col-sm-12 col-md-6 col-lg-3">
            <div class="enterprise-stat-card">
                <div class="enterprise-stat-icon crm-meeting">
                    <i data-feather="message-square"></i>
                </div>
                <div class="enterprise-stat-body">
                    <span class="enterprise-stat-label"><?php echo lang('meeting_today'); ?></span>
                    <span class="enterprise-stat-value"><?php echo escape_output($stats['meeting_today']); ?></span>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-3">
        <div class="col-sm-12 col-md-6 col-lg-3">
            <div class="enterprise-stat-card">
                <div class="enterprise-stat-icon crm-won">
                    <i data-feather="check-circle"></i>
                </div>
                <div class="enterprise-stat-body">
                    <span class="enterprise-stat-label"><?php echo lang('won'); ?></span>
                    <span class="enterprise-stat-value"><?php echo escape_output($stats['won']); ?></span>
                </div>
            </div>
        </div>
        <div class="col-sm-12 col-md-6 col-lg-3">
            <div class="enterprise-stat-card">
                <div class="enterprise-stat-icon crm-lost">
                    <i data-feather="x-circle"></i>
                </div>
                <div class="enterprise-stat-body">
                    <span class="enterprise-stat-label"><?php echo lang('lost'); ?></span>
                    <span class="enterprise-stat-value"><?php echo escape_output($stats['lost']); ?></span>
                </div>
            </div>
        </div>
        <div class="col-sm-12 col-md-6 col-lg-3">
            <div class="enterprise-stat-card">
                <div class="enterprise-stat-icon crm-rate">
                    <i data-feather="percent"></i>
                </div>
                <div class="enterprise-stat-body">
                    <span class="enterprise-stat-label"><?php echo lang('conversion_rate'); ?></span>
                    <span class="enterprise-stat-value"><?php echo escape_output($stats['conversion_rate']); ?>%</span>
                </div>
            </div>
        </div>
    </div>

    <div class="box-wrapper mt-3">
        <div class="table-box">
            <div class="row m-2">
                <div class="col-sm-12">
                    <h4 class="box-title mb-0"><?php echo lang('recent_leads'); ?></h4>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-responsive">
                    <thead>
                    <tr>
                        <th class="ir_w_1"><?php echo lang('sn'); ?></th>
                        <th><?php echo lang('lead_number'); ?></th>
                        <th><?php echo lang('company_name'); ?></th>
                        <th><?php echo lang('pic'); ?></th>
                        <th><?php echo lang('whatsapp'); ?></th>
                        <th><?php echo lang('status'); ?></th>
                        <th><?php echo lang('priority'); ?></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php
                    if ($recent_leads && !empty($recent_leads)) {
                        $i = 1;
                        foreach ($recent_leads as $lead) {
                            ?>
                            <tr>
                                <td class="c_center"><?php echo escape_output($i++); ?></td>
                                <td>
                                    <a href="<?php echo base_url() ?>Crm_leads/addEdit/<?php echo escape_output($this->custom->encrypt_decrypt($lead->id, 'encrypt')); ?>"><?php echo escape_output($lead->lead_number); ?></a>
                                </td>
                                <td><?php echo escape_output($lead->company_name); ?></td>
                                <td><?php echo escape_output($lead->pic); ?></td>
                                <td><?php echo escape_output($lead->whatsapp); ?></td>
                                <td>
                                    <span class="badge crm-status crm-status-<?php echo strtolower(escape_output($lead->status)); ?>"><?php echo escape_output($lead->status); ?></span>
                                </td>
                                <td>
                                    <span class="badge crm-priority crm-priority-<?php echo strtolower(escape_output($lead->priority)); ?>"><?php echo escape_output($lead->priority); ?></span>
                                </td>
                            </tr>
                            <?php
                        }
                    } else {
                        ?>
                        <tr>
                            <td colspan="7" class="text-center"><?php echo lang('no_data'); ?></td>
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
    .enterprise-stat-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        padding: 18px;
        display: flex;
        align-items: center;
        gap: 14px;
        box-shadow: 0 1px 3px rgba(0,0,0,.05);
        transition: transform .15s ease, box-shadow .15s ease;
    }
    .enterprise-stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(0,0,0,.08);
    }
    .enterprise-stat-icon {
        width: 46px;
        height: 46px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        flex-shrink: 0;
    }
    .crm-total { background: #2563eb; }
    .crm-new { background: #059669; }
    .crm-follow { background: #d97706; }
    .crm-meeting { background: #7c3aed; }
    .crm-won { background: #16a34a; }
    .crm-lost { background: #dc2626; }
    .crm-rate { background: #0891b2; }
    .enterprise-stat-body {
        display: flex;
        flex-direction: column;
    }
    .enterprise-stat-label {
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: .4px;
        color: #6b7280;
    }
    .enterprise-stat-value {
        font-size: 24px;
        font-weight: 700;
        color: #111827;
        line-height: 1.2;
    }
    .crm-status { font-size: 11px; padding: 4px 9px; color: #fff; }
    .crm-status-new { background: #2563eb; }
    .crm-status-contacted { background: #0891b2; }
    .crm-status-meeting { background: #7c3aed; }
    .crm-status-survey { background: #9333ea; }
    .crm-status-demo { background: #db2777; }
    .crm-status-negotiation { background: #ea580c; }
    .crm-status-quotation { background: #d97706; }
    .crm-status-won { background: #16a34a; }
    .crm-status-lost { background: #dc2626; }
    .crm-priority { font-size: 11px; padding: 4px 9px; color: #fff; }
    .crm-priority-low { background: #16a34a; }
    .crm-priority-medium { background: #d97706; }
    .crm-priority-high { background: #dc2626; }
</style>

<?php $this->view('common/footer_js'); ?>
