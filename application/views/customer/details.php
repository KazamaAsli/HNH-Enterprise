<!-- Main content -->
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
                <h3 class="top-left-header"><?php echo lang('customer_details'); ?> </h3>
            </div>
            <div class="col-sm-12 col-md-4 d-flex gap-2">
                <a href="<?php echo base_url(); ?>Customer/addEdit/<?php echo escape_output($this->custom->encrypt_decrypt($item->id, 'encrypt')); ?>" class="btn bg-blue-btn">
                    <i data-feather="edit"></i>
                    <?php echo lang('edit'); ?>
                </a>
                <a href="<?php echo base_url(); ?>Customer/index" class="btn btn-default">
                    <i data-feather="arrow-left"></i>
                    <?php echo lang('back'); ?>
                </a>
            </div>
        </div>
    </section>

    <!-- Customer information card -->
    <div class="box-wrapper">
        <div class="table-box">
            <div class="row m-2">
                <div class="col-sm-12">
                    <h4 class="box-title mb-0"><i data-feather="user"></i> <?php echo lang('customer_information'); ?></h4>
                </div>
            </div>
            <div class="row m-2">
                <div class="col-sm-12 col-md-4">
                    <div class="form-group">
                        <label class="text-muted small"><?php echo lang('customer_code'); ?></label>
                        <div class="fin-balance-value-cd"><b><?php echo escape_output($item->customer_code); ?></b></div>
                    </div>
                </div>
                <div class="col-sm-12 col-md-4">
                    <div class="form-group">
                        <label class="text-muted small"><?php echo lang('company_name'); ?></label>
                        <div><b><?php echo escape_output($item->company_name); ?></b></div>
                    </div>
                </div>
                <div class="col-sm-12 col-md-4">
                    <div class="form-group">
                        <label class="text-muted small"><?php echo lang('status'); ?></label>
                        <div>
                            <span class="badge crm-status crm-status-<?php echo strtolower(escape_output($item->status)); ?>"><?php echo escape_output($item->status); ?></span>
                        </div>
                    </div>
                </div>
                <div class="col-sm-12 col-md-4">
                    <div class="form-group">
                        <label class="text-muted small"><?php echo lang('contact_person'); ?></label>
                        <div><?php echo escape_output($item->contact_person ? $item->contact_person : '-'); ?></div>
                    </div>
                </div>
                <div class="col-sm-12 col-md-4">
                    <div class="form-group">
                        <label class="text-muted small"><?php echo lang('phone'); ?></label>
                        <div><?php echo escape_output($item->phone ? $item->phone : '-'); ?></div>
                    </div>
                </div>
                <div class="col-sm-12 col-md-4">
                    <div class="form-group">
                        <label class="text-muted small"><?php echo lang('whatsapp'); ?></label>
                        <div><?php echo escape_output($item->whatsapp ? $item->whatsapp : '-'); ?></div>
                    </div>
                </div>
                <div class="col-sm-12 col-md-4">
                    <div class="form-group">
                        <label class="text-muted small"><?php echo lang('email'); ?></label>
                        <div><?php echo escape_output($item->email ? $item->email : '-'); ?></div>
                    </div>
                </div>
                <div class="col-sm-12 col-md-4">
                    <div class="form-group">
                        <label class="text-muted small"><?php echo lang('npwp'); ?></label>
                        <div><?php echo escape_output($item->npwp ? $item->npwp : '-'); ?></div>
                    </div>
                </div>
                <div class="col-sm-12 col-md-4">
                    <div class="form-group">
                        <label class="text-muted small"><?php echo lang('address'); ?></label>
                        <div><?php echo escape_output($item->address ? $item->address : '-'); ?></div>
                    </div>
                </div>
                <div class="col-sm-12 col-md-4">
                    <div class="form-group">
                        <label class="text-muted small"><?php echo lang('city'); ?></label>
                        <div><?php echo escape_output($item->city ? $item->city : '-'); ?></div>
                    </div>
                </div>
                <div class="col-sm-12 col-md-4">
                    <div class="form-group">
                        <label class="text-muted small"><?php echo lang('province'); ?></label>
                        <div><?php echo escape_output($item->province ? $item->province : '-'); ?></div>
                    </div>
                </div>
                <div class="col-sm-12 col-md-4">
                    <div class="form-group">
                        <label class="text-muted small"><?php echo lang('postal_code'); ?></label>
                        <div><?php echo escape_output($item->postal_code ? $item->postal_code : '-'); ?></div>
                    </div>
                </div>
                <div class="col-sm-12">
                    <div class="form-group">
                        <label class="text-muted small"><?php echo lang('notes'); ?></label>
                        <div><?php echo escape_output($item->notes ? $item->notes : '-'); ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- History placeholders (populated in future phases: Quotation, SO, Invoice, Payment, Project, Maintenance) -->
    <div class="row mt-3">
        <div class="col-sm-12 col-md-6 col-lg-4 mb-3">
            <div class="box-wrapper h-100">
                <div class="table-box">
                    <h5 class="box-title mb-0"><i data-feather="trending-up"></i> <?php echo lang('history_leads'); ?></h5>
                    <div class="text-muted small mt-3 fin-history-empty">
                        <i data-feather="inbox"></i>
                        <span><?php echo lang('no_data_yet'); ?></span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-12 col-md-6 col-lg-4 mb-3">
            <div class="box-wrapper h-100">
                <div class="table-box">
                    <h5 class="box-title mb-0"><i data-feather="file-text"></i> <?php echo lang('history_quotation'); ?></h5>
                    <div class="text-muted small mt-3 fin-history-empty">
                        <i data-feather="inbox"></i>
                        <span><?php echo lang('no_data_yet'); ?></span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-12 col-md-6 col-lg-4 mb-3">
            <div class="box-wrapper h-100">
                <div class="table-box">
                    <h5 class="box-title mb-0"><i data-feather="file"></i> <?php echo lang('history_invoice'); ?></h5>
                    <div class="text-muted small mt-3 fin-history-empty">
                        <i data-feather="inbox"></i>
                        <span><?php echo lang('no_data_yet'); ?></span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-12 col-md-6 col-lg-4 mb-3">
            <div class="box-wrapper h-100">
                <div class="table-box">
                    <h5 class="box-title mb-0"><i data-feather="briefcase"></i> <?php echo lang('history_project'); ?></h5>
                    <div class="text-muted small mt-3 fin-history-empty">
                        <i data-feather="inbox"></i>
                        <span><?php echo lang('no_data_yet'); ?></span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-12 col-md-6 col-lg-4 mb-3">
            <div class="box-wrapper h-100">
                <div class="table-box">
                    <h5 class="box-title mb-0"><i data-feather="credit-card"></i> <?php echo lang('history_payment'); ?></h5>
                    <div class="text-muted small mt-3 fin-history-empty">
                        <i data-feather="inbox"></i>
                        <span><?php echo lang('no_data_yet'); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .crm-status { font-size: 11px; padding: 4px 9px; color: #fff; }
    .crm-status-active { background: #16a34a; }
    .crm-status-inactive { background: #dc2626; }
    .fin-history-empty {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 18px 12px;
        background: #f8fafc;
        border-radius: 10px;
        border: 1px dashed #cbd5e1;
    }
    .fin-history-empty svg { width: 16px; height: 16px; color: #94a3b8; }
    .fin-balance-value-cd { font-size: 18px; color: #0f172a; }
</style>
