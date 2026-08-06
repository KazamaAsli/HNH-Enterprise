<!DOCTYPE html>
<html lang="<?php echo $this->session->userdata('language') === 'indonesian' ? 'id' : 'en'; ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo escape_output($payment->payment_reference); ?></title>
    <style>
        body{font-family:Arial,sans-serif;color:#1f2937;margin:0;background:#f3f4f6}.page{max-width:900px;margin:24px auto;background:#fff;padding:36px}.head{display:flex;justify-content:space-between;gap:30px;border-bottom:2px solid #111827;padding-bottom:18px}.brand h1,.title h2{margin:0}.title{text-align:right}.meta,.customer{margin-top:22px}.grid{display:grid;grid-template-columns:1fr 1fr;gap:24px}table{width:100%;border-collapse:collapse;margin-top:24px}th,td{padding:9px;border-bottom:1px solid #d1d5db;text-align:left}th{background:#f3f4f6}.number{text-align:right}.totals{width:55%;margin-left:auto}.total{font-weight:bold;font-size:17px}.actions{text-align:center;margin:20px}.actions button{padding:10px 24px}@media print{body{background:#fff}.page{margin:0;max-width:none;padding:0}.actions{display:none}}
    </style>
</head>
<body>
<?php
$company = getCompanyInfo();
$is_posted = $payment->status === 'Posted';
?>
<div class="actions"><button type="button" onclick="window.print()"><?php echo lang('print'); ?></button></div>
<main class="page">
    <div class="head"><div class="brand"><!-- HNH Phase 6.2: brand lockup on print/PDF headers --><img src="<?php echo base_url('assets/branding/horizontal-light.png'); ?>" alt="HNH Enterprise ERP" style="height:44px;width:auto;margin-bottom:8px;display:block"><h1><?php echo escape_output($company->business_name); ?></h1><p><?php echo nl2br(escape_output($company->address)); ?><br><?php echo escape_output($company->phone); ?></p></div><div class="title"><h2><?php echo lang('payment_receipt'); ?></h2><p><strong><?php echo escape_output($payment->payment_reference); ?></strong></p></div></div>
    <div class="grid meta"><div><strong><?php echo lang('received_from'); ?></strong><p><?php echo escape_output($payment->billing_name ?: $payment->customer_name ?: '-'); ?><br><?php echo escape_output($payment->customer_code ?: '-'); ?></p></div><div><table><tr><td><?php echo lang('receipt_date'); ?></td><td class="number"><?php echo escape_output(date('d M Y', strtotime($payment->payment_date))); ?></td></tr><tr><td><?php echo lang('for_invoice'); ?></td><td class="number"><?php echo escape_output($payment->invoice_no); ?></td></tr><tr><td><?php echo lang('payment_method'); ?></td><td class="number"><?php echo escape_output($payment->payment_method ?: '-'); ?></td></tr><tr><td><?php echo lang('finance_reference'); ?></td><td class="number"><?php echo escape_output($payment->finance_transaction_no ?: '-'); ?></td></tr><tr><td><?php echo lang('payment_status'); ?></td><td class="number"><?php echo escape_output($is_posted ? lang('payment_status_posted') : lang('payment_status_voided')); ?></td></tr></table></div></div>
    <table class="totals"><tr class="total"><td><?php echo lang('amount_received'); ?></td><td class="number"><?php echo escape_output(formatAmountForCompany($payment->amount, $company)); ?></td></tr></table>
    <?php if ($payment->notes): ?><div class="customer"><strong><?php echo lang('notes'); ?></strong><p><?php echo nl2br(escape_output($payment->notes)); ?></p></div><?php endif; ?>
    <div class="customer"><strong><?php echo lang('recorded_by'); ?></strong><p><?php echo escape_output($payment->created_by_name ?: '-'); ?></p></div>
</main>
</body>
</html>
