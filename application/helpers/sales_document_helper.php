<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('salesDocumentStatusMeta')) {
    /**
     * Shared presentation metadata for Sales Order and Sales Invoice statuses.
     * Status values remain unchanged; this helper only controls UI rendering.
     */
    function salesDocumentStatusMeta($document_type, $status) {
        $maps = array(
            'sales_order' => array(
                'Draft' => array('class' => 'bg-secondary', 'label' => lang('draft')),
                'Confirmed' => array('class' => 'bg-primary', 'label' => lang('confirmed')),
                'In Progress' => array('class' => 'bg-info', 'label' => lang('in_progress')),
                'Completed' => array('class' => 'bg-success', 'label' => lang('completed')),
                'Cancelled' => array('class' => 'bg-danger', 'label' => lang('cancelled')),
            ),
            'sales_invoice' => array(
                'Draft' => array('class' => 'bg-secondary', 'label' => lang('draft')),
                'Unpaid' => array('class' => 'bg-warning', 'label' => lang('invoice_unpaid')),
                'Partially Paid' => array('class' => 'bg-info', 'label' => lang('invoice_partially_paid')),
                'Paid' => array('class' => 'bg-success', 'label' => lang('invoice_paid')),
                'Cancelled' => array('class' => 'bg-danger', 'label' => lang('invoice_cancelled')),
            ),
        );

        if (isset($maps[$document_type][$status])) {
            return $maps[$document_type][$status];
        }
        return array('class' => 'bg-secondary', 'label' => (string)$status);
    }
}

if (!function_exists('isValidIsoDate')) {
    function isValidIsoDate($value) {
        $date = DateTime::createFromFormat('Y-m-d', (string)$value);
        return $date && $date->format('Y-m-d') === $value;
    }
}
