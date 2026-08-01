<?php
$payment_url = isset($payment_details['redirect_url']) ? $payment_details['redirect_url'] : '';
$status = isset($payment_details['transaction_status']) ? $payment_details['transaction_status'] : 'pending';
?>

<div class="section payment_success_section">
    <div class="container">
        <div class="row d-flex justify-content-center">
            <div class="col-12 success_col">
                <div class="payment-success">
                    <div class="payment_success">
                        <p>Pembayaran Midtrans belum selesai</p>
                        <p><?php echo escape_output(getAmtCustom($orderData->total_payable)); ?></p>
                    </div>
                    <hr class="payment_success_hr">
                    <div class="order-details">
                        <header class="order-header">
                            <div class="d-flex justify-content-between payment-info">
                                <p><?php echo lang('sale_no'); ?></p>
                                <p><?php echo escape_output($orderData->sale_no); ?></p>
                            </div>
                            <div class="d-flex justify-content-between payment-info">
                                <p><?php echo lang('status'); ?></p>
                                <p class="pending"><?php echo escape_output(ucfirst($status)); ?></p>
                            </div>
                        </header>
                    </div>
                </div>
                <div class="payment-success-btn">
                    <?php if ($payment_url && stripos($payment_url, 'https://') === 0): ?>
                        <a href="<?php echo escape_output($payment_url); ?>" class="btn-custom primary">
                            Lanjutkan pembayaran
                        </a>
                    <?php endif; ?>
                    <a href="<?php echo base_url(); ?>" class="btn-custom">
                        <?php echo lang('Back to Home'); ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

