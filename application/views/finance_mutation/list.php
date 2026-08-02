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
    $fin_company = getCompanyInfo();
    ?>

    <section class="content-header">
        <div class="row">
            <div class="col-sm-12 col-md-8">
                <h3 class="top-left-header"><?php echo lang('mutation'); ?> </h3>
                <input type="hidden" class="datatable_name" data-title="<?php echo lang('mutation'); ?>" data-id_name="datatable">
            </div>
        </div>
    </section>

    <div class="box-wrapper">
        <div class="table-box">
            <!-- Filter bar -->
            <form method="get" action="<?php echo base_url(); ?>Finance_mutation/index">
                <div class="row m-2 crm-filter-bar">
                    <div class="col-sm-12 col-md-3 mb-2">
                        <input type="text" name="search" class="form-control" placeholder="<?php echo lang('search_transactions'); ?>" value="<?php echo escape_output(isset($filters['search']) ? $filters['search'] : ''); ?>">
                    </div>
                    <div class="col-sm-12 col-md-3 mb-2">
                        <select name="category_id" class="form-control select2">
                            <option value=""><?php echo lang('all_categories'); ?></option>
                            <?php foreach ($categories as $c): ?>
                                <option value="<?php echo escape_output($c->id); ?>" <?php echo (isset($filters['category_id']) && $filters['category_id'] == $c->id) ? 'selected' : ''; ?>><?php echo escape_output($c->name); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-sm-12 col-md-3 mb-2">
                        <select name="period" class="form-control select2">
                            <option value=""><?php echo lang('all_time'); ?></option>
                            <option value="today" <?php echo (isset($filters['period']) && $filters['period'] == 'today') ? 'selected' : ''; ?>><?php echo lang('today'); ?></option>
                            <option value="month" <?php echo (isset($filters['period']) && $filters['period'] == 'month') ? 'selected' : ''; ?>><?php echo lang('this_month'); ?></option>
                        </select>
                    </div>
                    <div class="col-sm-12 col-md-3 mb-2 d-flex flex-wrap gap-2">
                        <button type="submit" class="btn bg-blue-btn me-1"><i data-feather="filter"></i> <?php echo lang('filter'); ?></button>
                        <a href="<?php echo base_url(); ?>Finance_mutation/index" class="btn bg-blue-btn"><i data-feather="rotate-ccw"></i></a>
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                <table id="datatable" class="table table-responsive">
                    <thead>
                    <tr>
                        <th class="ir_w_1"><?php echo lang('sn'); ?></th>
                        <th><?php echo lang('transaction_no'); ?></th>
                        <th><?php echo lang('transaction_type'); ?></th>
                        <th><?php echo lang('category'); ?></th>
                        <th><?php echo lang('amount'); ?></th>
                        <th><?php echo lang('note'); ?></th>
                        <th><?php echo lang('transaction_date'); ?></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php
                    if ($transactions && !empty($transactions)) {
                        $i = count($transactions);
                    }
                    foreach ($transactions as $item) {
                        ?>
                        <tr>
                            <td class="c_center"><?php echo escape_output($i--); ?></td>
                            <td><?php echo escape_output($item->transaction_no); ?></td>
                            <td>
                                <span class="badge fin-type fin-type-<?php echo escape_output($item->type); ?>">
                                    <?php echo ($item->type == 'income') ? lang('income') : lang('expense'); ?>
                                </span>
                            </td>
                            <td><?php echo escape_output($item->category_name); ?></td>
                            <td class="<?php echo ($item->type == 'income') ? 'fin-amount-in' : 'fin-amount-out'; ?>">
                                <?php echo ($item->type == 'income' ? '+' : '-'); ?>
                                <?php echo escape_output(formatAmountForCompany($item->amount, $fin_company)); ?>
                            </td>
                            <td><?php echo escape_output($item->note); ?></td>
                            <td><?php echo escape_output(date('d M Y', strtotime($item->transaction_date))); ?></td>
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
    .crm-filter-bar { align-items: flex-end; }
    .fin-type { font-size: 11px; padding: 4px 9px; color: #fff; }
    .fin-type-income { background: #16a34a; }
    .fin-type-expense { background: #dc2626; }
    .fin-amount-in { color: #16a34a; font-weight: 600; }
    .fin-amount-out { color: #dc2626; font-weight: 600; }
</style>

<?php $this->view('common/footer_js'); ?>
