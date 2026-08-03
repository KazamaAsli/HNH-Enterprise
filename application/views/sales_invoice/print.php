<!DOCTYPE html>
<html lang="<?php echo $this->session->userdata('language') === 'indonesian' ? 'id' : 'en'; ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo escape_output($item->invoice_no); ?></title>
    <style>
        body{font-family:Arial,sans-serif;color:#1f2937;margin:0;background:#f3f4f6}.page{max-width:900px;margin:24px auto;background:#fff;padding:36px}.head{display:flex;justify-content:space-between;gap:30px;border-bottom:2px solid #111827;padding-bottom:18px}.brand h1,.title h2{margin:0}.title{text-align:right}.meta,.customer{margin-top:22px}.grid{display:grid;grid-template-columns:1fr 1fr;gap:24px}table{width:100%;border-collapse:collapse;margin-top:24px}th,td{padding:9px;border-bottom:1px solid #d1d5db;text-align:left}th{background:#f3f4f6}.number{text-align:right}.totals{width:45%;margin-left:auto}.total{font-weight:bold;font-size:17px}.actions{text-align:center;margin:20px}.actions button{padding:10px 24px}@media print{body{background:#fff}.page{margin:0;max-width:none;padding:0}.actions{display:none}}
    </style>
</head>
<body>
<?php
$company = getCompanyInfo();
$status_labels = array(
    'Draft' => lang('draft'),
    'Unpaid' => lang('invoice_unpaid'),
    'Partially Paid' => lang('invoice_partially_paid'),
    'Paid' => lang('invoice_paid'),
    'Cancelled' => lang('invoice_cancelled'),
);
?>
<div class="actions"><button type="button" onclick="window.print()"><?php echo lang('print'); ?></button></div>
<main class="page">
    <div class="head"><div class="brand"><h1><?php echo escape_output($company->business_name); ?></h1><p><?php echo nl2br(escape_output($company->address)); ?><br><?php echo escape_output($company->phone); ?></p></div><div class="title"><h2><?php echo lang('sales_invoice'); ?></h2><p><strong><?php echo escape_output($item->invoice_no); ?></strong></p></div></div>
    <div class="grid meta"><div><strong><?php echo lang('bill_to'); ?></strong><p><?php echo escape_output($item->billing_name ?: '-'); ?><br><?php echo escape_output($item->billing_contact ?: '-'); ?><br><?php echo nl2br(escape_output($item->billing_address ?: '-')); ?><br><?php echo escape_output($item->billing_phone ?: '-'); ?><br><?php echo escape_output($item->billing_email ?: '-'); ?></p></div><div><table><tr><td><?php echo lang('invoice_date'); ?></td><td class="number"><?php echo escape_output(date('d M Y', strtotime($item->invoice_date))); ?></td></tr><tr><td><?php echo lang('due_date'); ?></td><td class="number"><?php echo $item->due_date ? escape_output(date('d M Y', strtotime($item->due_date))) : '-'; ?></td></tr><tr><td><?php echo lang('sales_order'); ?></td><td class="number"><?php echo escape_output($item->sales_order_no); ?></td></tr><tr><td><?php echo lang('status'); ?></td><td class="number"><?php echo escape_output(isset($status_labels[$item->status]) ? $status_labels[$item->status] : $item->status); ?></td></tr></table></div></div>
    <table><thead><tr><th>#</th><th><?php echo lang('item_name'); ?></th><th><?php echo lang('description'); ?></th><th class="number"><?php echo lang('qty'); ?></th><th class="number"><?php echo lang('price'); ?></th><th class="number"><?php echo lang('discount'); ?></th><th class="number"><?php echo lang('subtotal'); ?></th></tr></thead><tbody><?php $number = 1; foreach ($items as $line): ?><tr><td><?php echo escape_output($number++); ?></td><td><?php echo escape_output($line->item_name ?: $line->product_name ?: '-'); ?></td><td><?php echo escape_output($line->description ?: '-'); ?></td><td class="number"><?php echo escape_output(number_format((float)$line->qty, 2)); ?></td><td class="number"><?php echo escape_output(formatAmountForCompany($line->price, $company)); ?></td><td class="number"><?php echo escape_output(formatAmountForCompany($line->discount, $company)); ?></td><td class="number"><?php echo escape_output(formatAmountForCompany($line->subtotal, $company)); ?></td></tr><?php endforeach; ?></tbody></table>
    <table class="totals"><tr><td><?php echo lang('subtotal'); ?></td><td class="number"><?php echo escape_output(formatAmountForCompany($item->subtotal, $company)); ?></td></tr><tr><td><?php echo lang('discount'); ?></td><td class="number"><?php echo escape_output(formatAmountForCompany($item->total_discount, $company)); ?></td></tr><tr><td><?php echo lang('ppn'); ?> (<?php echo escape_output(number_format((float)$item->ppn_percent, 2)); ?>%)</td><td class="number"><?php echo escape_output(formatAmountForCompany($item->tax_amount, $company)); ?></td></tr><tr><td><?php echo lang('shipping_cost'); ?></td><td class="number"><?php echo escape_output(formatAmountForCompany($item->shipping_cost, $company)); ?></td></tr><tr class="total"><td><?php echo lang('grand_total'); ?></td><td class="number"><?php echo escape_output(formatAmountForCompany($item->grand_total, $company)); ?></td></tr><tr><td><?php echo lang('paid_amount'); ?></td><td class="number"><?php echo escape_output(formatAmountForCompany($item->paid_amount, $company)); ?></td></tr><tr><td><?php echo lang('balance_due'); ?></td><td class="number"><?php echo escape_output(formatAmountForCompany($item->balance_due, $company)); ?></td></tr></table>
    <?php if ($item->notes): ?><div class="customer"><strong><?php echo lang('notes'); ?></strong><p><?php echo nl2br(escape_output($item->notes)); ?></p></div><?php endif; ?>
</main>
</body>
</html>
