<?php
/*
  ###########################################################
  # PRODUCT NAME: 	Door Knock
  ###########################################################
  # AUTHER:		HNH Enterprise
  ###########################################################
  # EMAIL:		info@hnh-enterprise.com
  ###########################################################
  # COPYRIGHTS:		RESERVED BY HNH ENTERPRISE
  ###########################################################
  # WEBSITE:		https://hnh-enterprise.com
  ###########################################################
  # This is PaymentController Controller
  ###########################################################
 */
if (!defined('BASEPATH')) exit('No direct script access allowed'); 
 
require_once(APPPATH . 'libraries/paypal-php-sdk/vendor/autoload.php'); 

use PayPal\Api\ItemList;
use PayPal\Api\Payment;
use PayPal\Api\RedirectUrls;
use PayPal\Api\Amount;
use PayPal\Api\PaymentExecution;
use PayPal\Api\RefundRequest;
use PayPal\Api\Sale;
use PayPal\Rest\ApiContext; 

class PaymentController extends Cl_Controller
{
    public $_api_context;

    function  __construct()
    {
        parent::__construct();
        
        $this->load->model('Payment_model');
        $this->load->model('Common_model');
        $this->load->model('Frontend_model'); 
        // paypal credentials
        $this->config->load('paypal');
        // Load Stripe library
        $this->load->library('stripe_lib');
    }
 

    public function add_kitchen_sale_by_ajax(){
        /*This variable could not be escaped because this is json data*/
        $order = $this->input->post('order');
        $order_details = (json_decode($order));

        $pricing = $this->prepareOnlineOrder($order_details);
        if (!$pricing['success']) {
            return $this->checkoutError($pricing['error'], 422);
        }
        $order_details = $pricing['order'];
        $order = json_encode($order_details, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        $sale_no = $order_details->sale_no;
        $data = array();
        $data['customer_id'] = trim($order_details->customer_id);
        $data['counter_id'] = trim($order_details->counter_id);
        $item_list = array();
        $data['is_online_order'] = "Yes";
        $data['is_accept'] = 2;
        $data['online_order_receiving_id'] = getOnlineOrderReceivingId($order_details->outlet_id);
        
        $designation = $this->session->userdata('designation');

        if($designation!="Admin" && $designation!="Super Admin"){
            $data['order_receiving_id'] = '';
            $data['order_receiving_id_admin'] =$this->Frontend_model->getOrderReceivingIdAdmin();
        }
        $data['self_order_content'] = $order;
        $data['del_address'] = trim($order_details->customer_address)!="undefined"?trim($order_details->customer_address):"";
        $data['delivery_partner_id'] = trim($order_details->delivery_partner_id);
        $data['rounding_amount_hidden'] = trim($order_details->rounding_amount_hidden);
        $data['previous_due_tmp'] = trim($order_details->previous_due_tmp);
        $data['total_items'] = trim($order_details->total_items_in_cart);
        $data['sub_total'] = trim($order_details->sub_total);
        $data['charge_type'] = "delivery";
        $data['vat'] = trim($order_details->total_vat);
        $data['total_payable'] = trim($order_details->total_payable);
        $data['total_item_discount_amount'] = trim($order_details->total_item_discount_amount);
        $data['sub_total_with_discount'] = trim($order_details->sub_total_with_discount);
        $data['sub_total_discount_amount'] = trim($order_details->sub_total_discount_amount);
        $data['total_discount_amount'] = trim($order_details->total_discount_amount);
        $data['delivery_charge'] = trim($order_details->delivery_charge);
        $data['delivery_charge_actual_charge'] = trim($order_details->delivery_charge_actual_charge);
        $data['tips_amount'] = trim($order_details->tips_amount);
        $data['tips_amount_actual_charge'] = trim($order_details->tips_amount_actual_charge);
        $data['sub_total_discount_value'] = trim($order_details->sub_total_discount_value);
        $data['sub_total_discount_type'] = trim($order_details->sub_total_discount_type);
        $data['orders_table_text'] = '';
        $data['waiter_id'] = trim($order_details->waiter_id);
        $data['outlet_id'] = $order_details->outlet_id;
        $data['company_id'] = $this->session->userdata('online_selected_company');
        $data['sale_date'] = trim(isset($order_details->open_invoice_date_hidden) && $order_details->open_invoice_date_hidden?$order_details->open_invoice_date_hidden:date('Y-m-d'));
        $data['date_time'] = date('Y-m-d H:i:s',strtotime($order_details->date_time));
        $data['order_time'] = date("H:i:s",strtotime($order_details->order_time));
        $data['order_status'] = trim($order_details->order_status);
        $data['sale_no'] = $sale_no;
        $data['is_pickup_sale'] = 1;
        $payment_method = $this->input->post('payment_method');
        if (!in_array(
            $payment_method,
            array('cash_on_delivery', 'paypal', 'stripe', 'midtrans', 'razorpay'),
            true
        )) {
            return $this->checkoutError('Metode pembayaran tidak valid.', 422);
        }
        $del_status_value = "Deleted";
        if($payment_method=="cash_on_delivery"){
            $del_status_value = "Live";
        }
        
        $data['del_status'] = $del_status_value;
       
        //update customer information 
        $customer_info['address'] = preg_replace("/[\n\r]/"," ",escape_output($data['del_address'])); #remove new line from address
        $this->Common_model->updateInformation($customer_info, $data['customer_id'], "tbl_customers");

        $return_data['customer_address'] = $customer_info['address'];
        $this->session->set_userdata($return_data);

        $data['vat'] = $order_details->total_vat;
        $data['sale_vat_objects'] = json_encode($order_details->sale_vat_objects);
        $data['order_type'] = trim($order_details->order_type);
        $this->db->trans_begin();
        $data['user_id'] = 0;
        $data['random_code'] = $order_details->random_code;
        $this->db->insert('tbl_kitchen_sales', $data);
        $sale_id = $this->db->insert_id();
       
        if($sale_id>0 && count($order_details->items)>0){
            $previous_food_id = 0;
            $arr_item_id = array();
            foreach($order_details->items as $key_counter=>$item){
                $tmp_var_111 = isset($item->p_qty) && $item->p_qty && $item->p_qty!='undefined'?$item->p_qty:0;
                $tmp = $item->qty-$tmp_var_111;
                $tmp_var = 0;
                if($tmp>0){
                    $tmp_var = $tmp;
                }

                $item_data = array();
                $item_data['food_menu_id'] = $item->food_menu_id;
                $item_data['menu_name'] = $item->menu_name;
                if($item->is_free==1){
                    $item_data['is_free_item'] = $previous_food_id;
                }else{
                    $item_data['is_free_item'] = 0;
                }
                $inline_array = array();
                $inline_array['ItemName'] = $item->menu_name;
                $inline_array['Quantity'] = $item->qty;
                $inline_array['UnitPrice'] = $item->menu_unit_price;
                $item_list[] = $inline_array;

                $item_data['qty'] = $item->qty;
                $item_data['tmp_qty'] = $tmp_var;
                $item_data['menu_price_without_discount'] = $item->menu_unit_price;
                $item_data['menu_price_with_discount'] = $item->menu_unit_price;
                $item_data['menu_unit_price'] = $item->menu_unit_price;
                $item_data['menu_taxes'] = json_encode($item->item_vat);
                $item_data['menu_discount_value'] = $item->menu_discount_value;
                $item_data['discount_type'] = $item->discount_type;
                $item_data['menu_note'] = $item->item_note;
                $item_data['menu_combo_items'] = $item->menu_combo_items;
                $item_data['discount_amount'] = $item->item_discount_amount;
                $item_data['item_type'] = "Kitchen Item";
                $item_data['cooking_status'] = ($item->item_cooking_status=="")?NULL:$item->item_cooking_status;
                $item_data['cooking_start_time'] = ($item->item_cooking_start_time=="" || $item->item_cooking_start_time=="0000-00-00 00:00:00")?'0000-00-00 00:00:00':date('Y-m-d H:i:s',strtotime($item->item_cooking_start_time));
                $item_data['cooking_done_time'] = ($item->item_cooking_done_time=="" || $item->item_cooking_done_time=="0000-00-00 00:00:00")?'0000-00-00 00:00:00':date('Y-m-d H:i:s',strtotime($item->item_cooking_done_time));
                $item_data['previous_id'] = ($item->item_previous_id=="")?0:$item->item_previous_id;
                $item_data['sales_id'] = $sale_id;
                $item_data['user_id'] = 0;
                $item_data['outlet_id'] = trim($order_details->outlet_id);
                if($order_details->customer_id!=1){
                    $item_data['loyalty_point_earn'] = ($item->qty * getLoyaltyPointByFoodMenu($item->food_menu_id,''));
                }
                $item_data['del_status'] = $del_status_value;
                $item_data['cooking_status'] = 'New';

                $sales_details_id = '';
                $this->db->insert('tbl_kitchen_sales_details', $item_data);
                $sales_details_id = $this->db->insert_id();

                $previous_food_id = $sales_details_id;
                $update_previous_id = array();
                $update_previous_id['previous_id'] = $previous_food_id;
                $this->Common_model->updateInformation($update_previous_id, $sales_details_id, "tbl_kitchen_sales_details");


                $modifier_id_array = ($item->modifiers_id!="")?explode(",",$item->modifiers_id):null;
                $modifier_name_array = ($item->modifiers_name!="")?explode(",",$item->modifiers_name):null;
                $modifier_price_array = ($item->modifiers_price!="")?explode(",",$item->modifiers_price):null;
                $modifier_vat_array = (isset($item->modifier_vat) && $item->modifier_vat!="")?explode("|||",$item->modifier_vat):null;
                if(!empty($modifier_id_array)>0){
                    $i = 0;
                    foreach($modifier_id_array as $key1=>$single_modifier_id){
                        $inline_array = array();
                        $inline_array['ItemName'] = $modifier_name_array[$i];
                        $inline_array['Quantity'] = $item->qty;
                        $inline_array['UnitPrice'] = ($modifier_price_array[$i]/$item->qty);
                        $item_list[] = $inline_array;


                        $modifier_data = array();
                        $modifier_data['modifier_id'] =$single_modifier_id;
                        $modifier_data['modifier_price'] = $modifier_price_array[$i];
                        $modifier_data['food_menu_id'] = $item->food_menu_id;
                        $modifier_data['sales_id'] = $sale_id;
                        $modifier_data['sales_details_id'] = $sales_details_id;
                        $modifier_data['menu_taxes'] = isset($modifier_vat_array[$key1]) && $modifier_vat_array[$key1]?$modifier_vat_array[$key1]:'';
                        $modifier_data['user_id'] = 0;
                        $modifier_data['outlet_id'] = trim($order_details->outlet_id);
                        $modifier_data['customer_id'] =$order_details->customer_id;
                        $this->db->insert('tbl_kitchen_sales_details_modifiers', $modifier_data);

                        $i++;
                    }
                }
            }
        }
        $this->db->trans_complete();
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
        } else {
            $this->db->trans_commit();
            $return['status'] = true;
            $return['order_id'] = d($sale_id,1);

            if($payment_method=="cash_on_delivery"){
                $notification = "a new online order has been placed, Order Number is: ".$sale_no;
                $notification_data = array();
                $notification_data['notification'] = $notification;
                $notification_data['sale_id'] = $sale_id;
                $notification_data['waiter_id'] = trim_checker($order_details->waiter_id);
                $notification_data['outlet_id'] = trim($order_details->outlet_id);
                $this->db->insert('tbl_notifications', $notification_data);
            }


            echo json_encode($return);
        }
    }

    /**
     * Rebuild every monetary field from live catalog data. Browser totals are
     * used only to detect a stale/tampered cart and never become the amount
     * stored or sent to a payment gateway.
     */
    protected function prepareOnlineOrder($order)
    {
        if (!is_object($order) || empty($order->items) || !is_array($order->items)) {
            return array('success' => false, 'error' => 'Data keranjang tidak valid.');
        }

        $company_id = (int) $this->session->userdata('online_selected_company');
        $outlet_id = (int) $this->session->userdata('online_selected_outlet_updated');
        $customer_id = (int) $this->session->userdata('customer_id');
        if ($company_id <= 0 || $outlet_id <= 0 || $customer_id <= 0) {
            return array('success' => false, 'error' => 'Sesi checkout tidak valid. Silakan masuk kembali.');
        }
        if ((int) $order->outlet_id !== $outlet_id || (int) $order->customer_id !== $customer_id) {
            return array('success' => false, 'error' => 'Data pelanggan atau outlet tidak cocok dengan sesi.');
        }

        $outlet = $this->db
            ->where('id', $outlet_id)
            ->where('company_id', $company_id)
            ->where('del_status', 'Live')
            ->get('tbl_outlets')
            ->row();
        $company = $this->db
            ->where('id', $company_id)
            ->where('del_status', 'Live')
            ->get('tbl_companies')
            ->row();
        $customer = $this->db
            ->where('id', $customer_id)
            ->where('company_id', $company_id)
            ->where('del_status', 'Live')
            ->get('tbl_customers')
            ->row();
        if (!$outlet
            || !$company
            || !$customer
            || strcasecmp((string) $outlet->active_status, 'active') !== 0) {
            return array('success' => false, 'error' => 'Pelanggan, perusahaan, atau outlet tidak aktif.');
        }

        $allowed_foods = $this->onlineFoodIds($outlet->available_online_foods);
        if (!$allowed_foods) {
            return array('success' => false, 'error' => 'Outlet belum memiliki menu online yang aktif.');
        }

        $tax_totals = array();
        $sanitized_items = array();
        $seen_foods = array();
        $sub_total = 0.0;
        $total_quantity = 0;
        $collect_tax = strcasecmp((string) $company->collect_tax, 'Yes') === 0;
        $tax_type = (int) $company->tax_type;

        foreach ($order->items as $item) {
            $food_id = isset($item->food_menu_id) ? (int) $item->food_menu_id : 0;
            $qty = isset($item->qty) ? (float) $item->qty : 0;
            if ($food_id <= 0 || $qty <= 0 || $qty > 1000 || floor($qty) != $qty) {
                return array('success' => false, 'error' => 'ID menu atau jumlah pesanan tidak valid.');
            }
            if (isset($seen_foods[$food_id])) {
                return array('success' => false, 'error' => 'Menu yang sama tidak boleh dikirim sebagai baris terpisah.');
            }

            $food = $this->db
                ->where('id', $food_id)
                ->where('company_id', $company_id)
                ->where('del_status', 'Live')
                ->get('tbl_food_menus')
                ->row();
            if (!$food
                || (!isset($allowed_foods[$food_id])
                    && !isset($allowed_foods[(int) $food->parent_id]))) {
                return array('success' => false, 'error' => 'Salah satu menu tidak tersedia di outlet ini.');
            }

            $seen_foods[$food_id] = true;
            $unit_price = max(0, (float) $food->sale_price);
            $line_total = $unit_price * $qty;
            $sub_total += $line_total;
            $total_quantity += (int) $qty;
            if ($collect_tax) {
                $this->mergeTaxTotals(
                    $tax_totals,
                    $this->calculateTaxes($food->tax_information, $line_total, $tax_type)
                );
            }

            $modifier_ids = $this->parseIntegerList(
                isset($item->modifiers_id) ? $item->modifiers_id : ''
            );
            $modifier_names = array();
            $modifier_prices = array();
            $modifier_taxes = array();
            foreach ($modifier_ids as $modifier_id) {
                $modifier = $this->db
                    ->select('m.id, m.name, m.price, m.tax_information')
                    ->from('tbl_food_menus_modifiers fm')
                    ->join('tbl_modifiers m', 'm.id = fm.modifier_id')
                    ->where('fm.food_menu_id', $food_id)
                    ->where('fm.modifier_id', $modifier_id)
                    ->where('fm.company_id', $company_id)
                    ->where('fm.del_status', 'Live')
                    ->where('m.company_id', $company_id)
                    ->where('m.del_status', 'Live')
                    ->get()
                    ->row();
                if (!$modifier) {
                    return array('success' => false, 'error' => 'Modifier tidak valid untuk menu yang dipilih.');
                }

                $modifier_line_total = max(0, (float) $modifier->price) * $qty;
                $sub_total += $modifier_line_total;
                if ($collect_tax) {
                    $this->mergeTaxTotals(
                        $tax_totals,
                        $this->calculateTaxes(
                            $modifier->tax_information,
                            $modifier_line_total,
                            $tax_type
                        )
                    );
                }
                $modifier_names[] = $modifier->name;
                $modifier_prices[] = $modifier_line_total;
                $modifier_taxes[] = (string) $modifier->tax_information;
            }

            $parent_name = '';
            if ((int) $food->parent_id > 0) {
                $parent = $this->db
                    ->select('name')
                    ->where('id', (int) $food->parent_id)
                    ->where('company_id', $company_id)
                    ->get('tbl_food_menus')
                    ->row();
                $parent_name = $parent ? trim((string) $parent->name) . ' ' : '';
            }

            $safe_item = clone $item;
            $safe_item->food_menu_id = $food_id;
            $safe_item->menu_name = trim($parent_name . (string) $food->name);
            $safe_item->is_free = 0;
            $safe_item->qty = (int) $qty;
            $safe_item->p_qty = (int) $qty;
            $safe_item->tmp_qty = (int) $qty;
            $safe_item->menu_unit_price = $unit_price;
            $safe_item->menu_price_without_discount = $line_total;
            $safe_item->menu_price_with_discount = $line_total;
            $safe_item->menu_discount_value = 0;
            $safe_item->discount_type = 'fixed';
            $safe_item->item_discount_amount = 0;
            $safe_item->item_vat = $this->itemTaxMetadata($food->tax_information);
            $safe_item->modifiers_id = implode(',', $modifier_ids);
            $safe_item->modifiers_name = implode(',', $modifier_names);
            $safe_item->modifiers_price = implode(',', $modifier_prices);
            $safe_item->modifier_vat = implode('|||', $modifier_taxes);
            $safe_item->item_note = isset($item->item_note)
                ? substr(trim(strip_tags((string) $item->item_note)), 0, 500)
                : '';
            $safe_item->menu_combo_items = '';
            $safe_item->item_previous_id = '';
            $safe_item->item_cooking_status = '';
            $safe_item->item_cooking_start_time = '';
            $safe_item->item_cooking_done_time = '';
            $sanitized_items[] = $safe_item;
        }

        $precision = max(0, min(4, (int) $company->precision));
        foreach ($tax_totals as $name => $amount) {
            $tax_totals[$name] = round($amount, $precision);
        }
        $item_vat = $collect_tax ? array_sum($tax_totals) : 0.0;
        $delivery_charge = $this->calculateCharge($company->delivery_amount, $sub_total);
        $delivery_taxes = array();
        if ($collect_tax && (int) $company->apply_on_delivery_charge === 2) {
            $delivery_taxes = $this->calculateDeliveryTaxes(
                $company->tax_setting,
                $delivery_charge
            );
            $this->mergeTaxTotals($tax_totals, $delivery_taxes);
        }
        foreach ($tax_totals as $name => $amount) {
            $tax_totals[$name] = round($amount, $precision);
        }
        $delivery_vat = array_sum($delivery_taxes);
        $total_vat = $collect_tax ? array_sum($tax_totals) : 0.0;
        $sub_total = round($sub_total, $precision);
        $total_vat = round($total_vat, $precision);
        $delivery_charge = round(max(0, $delivery_charge), $precision);
        $total_payable = round(
            $sub_total
            + ($tax_type === 1 ? $item_vat : 0)
            + $delivery_charge
            + $delivery_vat,
            $precision
        );

        $browser_total = isset($order->total_payable) ? (float) $order->total_payable : -1;
        $tolerance = max(0.01, pow(10, -$precision) * 2);
        if (!is_finite($browser_total) || abs($browser_total - $total_payable) > $tolerance) {
            return array(
                'success' => false,
                'error' => 'Harga keranjang berubah atau tidak valid. Muat ulang halaman checkout.',
            );
        }

        $vat_objects = array();
        foreach ($tax_totals as $name => $amount) {
            $vat_objects[] = (object) array(
                'tax_field_id' => 1,
                'tax_field_type' => $name,
                'tax_field_amount' => $amount,
            );
        }

        $order->customer_id = $customer_id;
        $order->outlet_id = $outlet_id;
        $order->counter_id = 0;
        $order->items = $sanitized_items;
        $order->total_items_in_cart = count($sanitized_items);
        $order->total_items_in_cart_qty = $total_quantity;
        $order->sub_total = $sub_total;
        $order->total_vat = $total_vat;
        $order->total_payable = $total_payable;
        $order->total_item_discount_amount = 0;
        $order->sub_total_with_discount = $sub_total;
        $order->sub_total_discount_amount = 0;
        $order->total_discount_amount = 0;
        $order->sub_total_discount_value = 0;
        $order->sub_total_discount_type = '';
        $order->delivery_charge = $delivery_charge;
        $order->delivery_charge_actual_charge = $delivery_charge;
        $order->tips_amount = 0;
        $order->tips_amount_actual_charge = 0;
        $order->sale_vat_objects = $vat_objects;
        $order->order_type = 3;
        $order->order_status = 1;
        $order->is_online_order = 'Yes';
        $order->sale_no = $this->newOnlineSaleNumber($outlet_id);
        $order->random_code = bin2hex(random_bytes(12));
        $order->sale_date = date('Y-m-d');
        $order->open_invoice_date_hidden = date('Y-m-d');
        $order->date_time = date('Y-m-d H:i:s');
        $order->order_time = date('H:i:s');

        return array('success' => true, 'order' => $order);
    }

    protected function onlineFoodIds($available_online_foods)
    {
        $ids = array();
        foreach (explode(',', (string) $available_online_foods) as $entry) {
            if (preg_match('/^1_([0-9]+)$/', trim($entry), $matches)) {
                $ids[(int) $matches[1]] = true;
            }
        }
        return $ids;
    }

    protected function parseIntegerList($value)
    {
        if ($value === '' || $value === null) {
            return array();
        }
        $ids = array();
        foreach (explode(',', (string) $value) as $part) {
            if (!ctype_digit(trim($part)) || (int) $part <= 0) {
                continue;
            }
            $ids[(int) $part] = (int) $part;
        }
        return array_values($ids);
    }

    protected function calculateTaxes($tax_json, $amount, $tax_type)
    {
        $taxes = array();
        $definitions = json_decode((string) $tax_json, true);
        if (!is_array($definitions)) {
            return $taxes;
        }
        foreach ($definitions as $definition) {
            $name = isset($definition['tax_field_name'])
                ? trim((string) $definition['tax_field_name'])
                : '';
            $percentage = isset($definition['tax_field_percentage'])
                ? (float) $definition['tax_field_percentage']
                : 0;
            if ($name === '' || $percentage <= 0 || $percentage > 100) {
                continue;
            }
            $taxes[$name] = $tax_type === 1
                ? ($amount * $percentage) / 100
                : $amount - ($amount / (1 + ($percentage / 100)));
        }
        return $taxes;
    }

    protected function calculateDeliveryTaxes($tax_json, $amount)
    {
        $taxes = array();
        $definitions = json_decode((string) $tax_json, true);
        if (!is_array($definitions)) {
            return $taxes;
        }
        foreach ($definitions as $definition) {
            $name = isset($definition['tax'])
                ? trim((string) $definition['tax'])
                : '';
            $percentage = isset($definition['tax_rate'])
                ? (float) $definition['tax_rate']
                : 0;
            if ($name === '' || $percentage <= 0 || $percentage > 100) {
                continue;
            }
            $taxes[$name] = ($amount * $percentage) / 100;
        }
        return $taxes;
    }

    protected function mergeTaxTotals(&$totals, $taxes)
    {
        foreach ($taxes as $name => $amount) {
            if (!isset($totals[$name])) {
                $totals[$name] = 0.0;
            }
            $totals[$name] += $amount;
        }
    }

    protected function itemTaxMetadata($tax_json)
    {
        $metadata = array();
        $definitions = json_decode((string) $tax_json, true);
        if (!is_array($definitions)) {
            return $metadata;
        }
        foreach ($definitions as $definition) {
            $metadata[] = (object) array(
                'tax_field_id' => isset($definition['tax_field_id'])
                    ? (int) $definition['tax_field_id']
                    : 1,
                'tax_field_type' => isset($definition['tax_field_name'])
                    ? (string) $definition['tax_field_name']
                    : '',
                'tax_field_amount' => isset($definition['tax_field_percentage'])
                    ? (float) $definition['tax_field_percentage']
                    : 0,
            );
        }
        return $metadata;
    }

    protected function calculateCharge($charge, $base)
    {
        $charge = trim((string) $charge);
        if ($charge === '') {
            return 0.0;
        }
        if (substr($charge, -1) === '%') {
            return $base * max(0, (float) rtrim($charge, "% \t\n\r\0\x0B")) / 100;
        }
        return max(0, (float) $charge);
    }

    protected function newOnlineSaleNumber($outlet_id)
    {
        do {
            $sale_no = 'ONL-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(4)));
            $exists = $this->db
                ->where('outlet_id', (int) $outlet_id)
                ->where('sale_no', $sale_no)
                ->count_all_results('tbl_kitchen_sales') > 0;
        } while ($exists);
        return $sale_no;
    }

    protected function checkoutError($message, $status_code)
    {
        return $this->output
            ->set_status_header((int) $status_code)
            ->set_content_type('application/json', 'utf-8')
            ->set_output(json_encode(array(
                'status' => false,
                'error' => $message,
            ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
    }
  
    public function paymentError() {
        $this->session->set_flashdata('error', lang('payment_fail'));
        redirect('checkout');
    }

    public function paymentSuccess() {
        $order_id_p = d($this->session->userdata('order_id_p'),2);
        $order_id_p_redirect = $this->session->userdata('order_id_p');
        $order_amount_p = $this->session->userdata('order_amount_p');
        $order_trans_p = $this->session->userdata('order_trans_p');
        
        if($order_id_p){
            $data_payment = array(
                'customer_id' => "",
                'order_id' => $order_id_p,
                'payment_type' => "PayPal",
                'card_type' => "",
                'amount' => $order_amount_p,
                'payment_date' => date("Y-m-d"),
                'details' => "",
                'txn_id' => $order_trans_p,
            );
            

            //update success order row
            $data = array();
            $data['del_status'] = "Live"; 
            $data['online_payment_details'] = json_encode($data_payment); 
            $this->Common_model->updateInformation($data, $order_id_p, "tbl_kitchen_sales");

            $data_1['del_status'] = "Live"; 
            $this->db->where('sales_id ', $order_id_p);
            $this->db->update('tbl_kitchen_sales_details', $data_1);


            $this->session->unset_userdata('order_id_p');
            $this->session->unset_userdata('order_amount_p');
            $this->session->unset_userdata('order_trans_p');
        }

        $this->session->set_flashdata('success', lang('payment_success'));
        redirect('order-success/'.$order_id_p_redirect);
    }

    public function payment()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'GET'){
            redirect('/');
        }
         
        $check_stripe = isset($_POST['check_stripe']) && escape_output($_POST['check_stripe'])?escape_output($_POST['check_stripe']):'';
        if($check_stripe=="yes"){
            $order_id_str = escape_output($_POST['order_id_str']);
            $data = array();
            $data['total_payable_str'] = escape_output($_POST['total_payable_str']);
            $data['description'] = escape_output($_POST['item_description_str']);
            $data['order_id_str'] = $order_id_str;


            $data['header_content'] = $this->load->view('frontend/header_section_menu2', $data, TRUE);
            $data['main_content'] = $this->load->view('frontend/stripe', $data, TRUE);
            $this->load->view('frontend/website_layout', $data);

        }else{
            $config_for_paypal = $this->Payment_model->paymentConfig('paypal');
            $this->_api_context = new \PayPal\Rest\ApiContext(
                new \PayPal\Auth\OAuthTokenCredential(
                    $config_for_paypal[1], $config_for_paypal[2]
                )
            );
            $data_config_array = $this->config->item('settings');
            $data_config_array['mode'] = $config_for_paypal[0];
            $this->_api_context->setConfig($data_config_array);
            $payer['payment_method'] = 'paypal';
            //for check last order complete before payment
            $order_id_p = htmlspecialchars($this->input->post('order_id_p'));
            
           

            $item1["name"] = "".htmlspecialchars($this->input->post('item_name'))."";
            $item1["sku"] = isset($item_number) && $item_number?$item_number:1;  // Similar to `item_number` in Classic API
            $item1["description"] = htmlspecialchars($this->input->post('item_description'));
            $item1["currency"] ="USD";
            $item1["quantity"] =1;
            $item1["price"] = htmlspecialchars($this->input->post('item_price'));
            $itemList = new ItemList();
            $itemList->setItems(array($item1));
            $details['tax'] = 0;
            $details['subtotal'] = htmlspecialchars($this->input->post('item_price'));
            $amount['currency'] = "USD";
            $amount['total'] = htmlspecialchars($this->input->post('item_price'));
            $amount['details'] = $details;
            $transaction['description'] ='Payment description';
            $transaction['amount'] = $amount;
            $transaction['invoice_number'] = uniqid();


            $login_session['order_id_p'] = $order_id_p;
            $login_session['order_amount_p'] = $amount;
            $login_session['order_trans_p'] = $transaction['invoice_number'];
            $this->session->set_userdata($login_session);


            $transaction['item_list'] = $itemList;
            $baseUrl = base_url();
            $redirectUrls = new RedirectUrls(); 
            $redirectUrls->setReturnUrl($baseUrl."payment-success")->setCancelUrl($baseUrl."payment-fail");
            $payment = new Payment();
            $payment->setIntent("sale")
                ->setPayer($payer)
                ->setRedirectUrls($redirectUrls)
                ->setTransactions(array($transaction));

            try {
                $payment->create($this->_api_context);
            } catch (Exception $ex) {
                // NOTE: PLEASE DO NOT USE RESULTPRINTER CLASS IN YOUR ORIGINAL CODE. FOR SAMPLE ONLY
                echo "Payment Configuration Error";exit; 
            }
            foreach($payment->getLinks() as $link) {
                if($link->getRel() == 'approval_url') {
                    $redirect_url = $link->getHref();
                    break;
                }
            }

            if(isset($redirect_url)) {
                /** redirect to paypal **/
                redirect($redirect_url);
            }

            $this->session->set_flashdata('error', lang('payment_fail'));
            redirect('checkout');
        }
    }

    
    public function stripePayment(){
        if ($_SERVER['REQUEST_METHOD'] === 'GET'){
            redirect('/');
        }
 
        // If payment form is submitted with token
        if(htmlspecialchars($this->input->post('stripeToken'))){
            $order_id_str = escape_output($_POST['order_id_str']);
            $this->session->set_userdata('order_id_p', $order_id_str);

            // Retrieve stripe token and user info from the posted form data
            $postData = $this->input->post();
            // Make payment
            $paymentID = $this->paymentStripeData($postData);
            // If payment successful
            if($paymentID){
                redirect('payment-success');
            }else{
                redirect('payment-fail');
            }
        }
    }
    public function updateOrderSuccess(){
        if ($_SERVER['REQUEST_METHOD'] === 'GET'){
            redirect('/');
        }
            // Insert tansaction data into the database
            $data_payment = array(
                'customer_id' => "",
                'order_id' => $_POST['last_order_id'],
                'payment_type' => "Rezorpay",
                'card_type' => "",
                'amount' => $_POST['total_amount'],
                'payment_date' => date("Y-m-d"),
                'details' => "",
                'txn_id' => $_POST['razorpay_payment_id'],
            );

            
            //update success order row
            $data = array();
            $data['del_status'] = "Live"; 
            $data['online_payment_details'] = json_encode($data_payment); 
            $this->Common_model->updateInformation($data, d(($_POST['last_order_id']),2), "tbl_kitchen_sales");
           
            $data_1['del_status'] = "Live"; 
            $this->db->where('sales_id ', d(($_POST['last_order_id']),2));
            $this->db->update('tbl_kitchen_sales_details', $data_1);

 
            $return['status'] = "Success";
            echo json_encode($return);

    }

    public  function paymentStripeData($postData){
        // If post data is not empty
        if(!empty($postData)){
            // Retrieve stripe token and user info from the submitted form data
            $token  = $postData['stripeToken'];
            $email = $postData['email'];
            $price = $postData['payable_amount'];
            $description = $postData['description'];

            // Add customer to stripe
            $customer = $this->stripe_lib->addCustomer($email, $token);

            if($customer){
                // Charge a credit or a debit card
                $charge = $this->stripe_lib->createCharge($customer->id, $description, $price);
          
                if($charge){
                    // Check whether the charge is successful
                    if($charge['amount_refunded'] == 0 && empty($charge['failure_code']) && $charge['paid'] == 1 && $charge['captured'] == 1){
                        // Transaction details
                        $brand =  $charge['payment_method_details']['card']['brand'];
                        $type = $charge['payment_method_details']['type'];

                        $transactionID = $charge['balance_transaction'];
                        $paidAmount = $charge['amount'];
                        $paidAmount = ($paidAmount/100);
                        $payment_status = $charge['status'];
                        // If the order is successful
                        if($payment_status == 'succeeded'){
                            // Insert tansaction data into the database
                            $data_payment = array(
                                'customer_id' => $this->session->userdata('c_id'),
                                'order_id' => d(escape_output($this->session->userdata('order_id_str')),2),
                                'payment_type' => "Stripe",
                                'card_type' => $brand."-".$type,
                                'amount' => $paidAmount,
                                'payment_date' => date("Y-m-d"),
                                'details' => $description,
                                'txn_id' => $transactionID
                            );
                            
                            //update success order row
                            $data = array();
                            $data['del_status'] = "Live"; 
                            $data['online_payment_details'] = json_encode($data_payment); 

                            $data_1['del_status'] = "Live"; 
                            $this->db->where('sales_id ', d(escape_output($this->session->userdata('order_id_str')),2));
                            $this->db->update('tbl_kitchen_sales_details', $data_1);


                            $this->Common_model->updateInformation($data, d(escape_output($this->session->userdata('order_id_str')),2), "tbl_kitchen_sales");

                            return true;;
                        }
                    }
                }
            }
        }else{

        }
        return false;
    }



    public function payment_saas()
    {
        $is_front_signup = $this->session->userdata('is_front_signup');
        if ($_SERVER['REQUEST_METHOD'] === 'GET'){
            if(isset($is_front_signup) && $is_front_signup=="Yes"){
                redirect('plan');
            }else{
                redirect('Service/companies');
            }
        }
        $check_stripe = isset($_POST['check_stripe']) && $_POST['check_stripe']?$_POST['check_stripe']:'';
        $payment_company_id = isset($_POST['payment_company_id']) && $_POST['payment_company_id']?$_POST['payment_company_id']:'';
        if($check_stripe=="yes"){
            if(isset($is_front_signup) && $is_front_signup=="Yes"){
                $data = array();
                $data['company'] = $this->Common_model->getDataById($payment_company_id, "tbl_companies");
                $this->load->view('saas/stripe_front', $data);
            }else{
                $data = array();
                $data['company'] = $this->Common_model->getDataById($payment_company_id, "tbl_companies");
                $data['main_content'] = $this->load->view('saas/stripe', $data,True);
                $this->load->view('userHome', $data);
            }

        }else{
            // setup PayPal api context
            //get configuration from db
            $config_for_paypal = $this->Payment_model->paymentConfig('paypal');


            $this->_api_context = new \PayPal\Rest\ApiContext(
                new \PayPal\Auth\OAuthTokenCredential(
                    $config_for_paypal[1], $config_for_paypal[2]
                )
            );
            $data_config_array = $this->config->item('settings');
            $data_config_array['mode'] = $config_for_paypal[0];
            $this->_api_context->setConfig($data_config_array);

// ### Payer
// A resource representing a Payer that funds a payment
// For direct credit card payments, set payment method
// to 'credit_card' and add an array of funding instruments.

            $payer['payment_method'] = 'paypal';

// ### Itemized information
// (Optional) Lets you specify item wise
// information
            //for check last order complete before payment
            $this->session->set_userdata('payment_company_id_p', $payment_company_id);


            $item1["name"] = "".$this->input->post('item_name')."";
            $item1["sku"] = isset($item_number) && $item_number?$item_number:1;  // Similar to `item_number` in Classic API
            $item1["description"] = $this->input->post('item_description');
            $item1["currency"] ="USD";
            $item1["quantity"] =1;
            $item1["price"] = $this->input->post('item_price');
            $itemList = new ItemList();
            $itemList->setItems(array($item1));

// ### Additional payment details
// Use this optional field to set additional
// payment information such as tax, shipping
// charges etc.
            $details['tax'] = 0;
            $details['subtotal'] = $this->input->post('item_price');
// ### Amount
// Lets you specify a payment amount.
// You can also specify additional details
// such as shipping, tax.
            $amount['currency'] = "USD";
            $amount['total'] = $this->input->post('item_price');
            $amount['details'] = $details;
// ### Transaction
// A transaction defines the contract of a
// payment - what is the payment for and who
// is fulfilling it.
            $transaction['description'] ='Payment description';
            $transaction['amount'] = $amount;
            $transaction['invoice_number'] = uniqid();
            $transaction['item_list'] = $itemList;

            // ### Redirect urls
// Set the urls that the buyer must be redirected to after
// payment approval/ cancellation.
            $baseUrl = base_url();
            $redirectUrls = new RedirectUrls();
            $redirectUrls->setReturnUrl($baseUrl."paymentStatus")
                ->setCancelUrl($baseUrl."paymentStatus");

// ### Payment
// A Payment Resource; create one using
// the above types and intent set to sale 'sale'
            $payment = new Payment();
            $payment->setIntent("sale")
                ->setPayer($payer)
                ->setRedirectUrls($redirectUrls)
                ->setTransactions(array($transaction));
    /*print("<pre>");
    print_r($this->_api_context);exit;*/
            try {
                $payment->create($this->_api_context);
            } catch (Exception $ex) {
                // NOTE: PLEASE DO NOT USE RESULTPRINTER CLASS IN YOUR ORIGINAL CODE. FOR SAMPLE ONLY
                echo "Payment Configuration Error";exit;
            }
            foreach($payment->getLinks() as $link) {
                if($link->getRel() == 'approval_url') {
                    $redirect_url = $link->getHref();
                    break;
                }
            }

            if(isset($redirect_url)) {
                /** redirect to paypal **/
                redirect($redirect_url);
            }

            $this->session->set_flashdata('success_msg','Unknown error occurred');
            redirect('/');
        }
    }

    public function stripePaymentSaas(){
        if ($_SERVER['REQUEST_METHOD'] === 'GET'){
            $is_front_signup = $this->session->userdata('is_front_signup');
            $this->session->unset_userdata('is_front_signup');
            if(isset($is_front_signup) && $is_front_signup=="Yes"){
                redirect('plan');
            }else{
                redirect('Service/companies');
            }
        }
        // If payment form is submitted with token
        if($this->input->post('stripeToken')){
            $payment_company_id = $_POST['payment_company_id'];
            $this->session->set_userdata('payment_company_id_p', $payment_company_id);

            // Retrieve stripe token and user info from the posted form data
            $postData = $this->input->post();
            // Make payment
            $paymentID = $this->paymentStripeDataSaas($postData);

            // If payment successful
            if($paymentID){
                $is_front_signup = $this->session->userdata('is_front_signup');
                $this->session->unset_userdata('is_front_signup');
                if(isset($is_front_signup) && $is_front_signup=="Yes"){
                    $this->session->set_flashdata('exception', lang('payment_success'));
                    redirect('authentication');
                }else{
                    $this->session->set_flashdata('exception', lang('payment_success'));
                    redirect('Service/companies');
                }
            }else{
                $is_front_signup = $this->session->userdata('is_front_signup');
                $this->session->unset_userdata('is_front_signup');
                if(isset($is_front_signup) && $is_front_signup=="Yes"){
                    $this->session->set_flashdata('exception_1', lang('payment_fail'));
                    redirect('authentication');
                }else{
                    $this->session->set_flashdata('exception_1', lang('payment_fail'));
                    redirect('Service/companies');
                }

            }
        }

    }


    public function paymentStatus()
    {
        $msg = isset($_GET['msg']) && $_GET['msg']?$_GET['msg']:'';
        $payment_company_id = isset($_GET['payment_company_id']) && $_GET['payment_company_id']?$_GET['payment_company_id']:'';
        $is_front_signup = $this->session->userdata('is_front_signup');
        $this->session->unset_userdata('is_front_signup');

        if($msg=="payment_failed"){
            if(isset($is_front_signup) && $is_front_signup=="Yes"){
                $this->session->set_flashdata('exception_1', lang('payment_fail'));
                redirect('authentication');
            }else{
                $this->session->set_flashdata('exception_1', lang('payment_fail'));
                redirect('Service/companies');
            }
        }else if($msg=="payment_success"){
            //update company table
            $data = array();
            $data['del_status'] = "Live";
            $data['payment_clear'] = "Yes";
            $this->Common_model->updateInformation($data, $payment_company_id, "tbl_companies");

            //update company table
            $data = array();
            $data['del_status'] = "Live";
            $this->db->where('company_id', $payment_company_id);
            $this->db->update('tbl_users', $data);
            $this->session->unset_userdata('payment_company_id_p');

            //send success message for supper admin
            $company = getMainCompany();
            $smtEmail = isset($company->email_settings) && $company->email_settings?json_decode($company->email_settings):'';
            $send_to = isset($smtEmail->email_send_to) && $smtEmail->email_send_to?$smtEmail->email_send_to:'';
            $companies_info = $this->Common_model->getDataById($payment_company_id, "tbl_companies");

            $business = $companies_info->business_name;
            $txt = 'Congratulations, "'.$business.'" restaurant sign-up has been successful.';
            sendEmailOnly($txt,trim($send_to),$attached='',$business,"Restaurant SignUp Success");
            //send success message for restaurant admin
            $restaurantAdminUser = $this->Common_model->getRestaurantAdminUser($payment_company_id);
            $txt = 'Congratulations, "'.$business.'" restaurant sign-up has been successful.
            For active your account- <a target="_blank" href="'.base_url().'authentication/active_company/'.$companies_info->active_code.'">Active Now</a>';

            $send_to = $restaurantAdminUser->email_address;
            sendEmailOnly($txt,trim($send_to),$attached='',$business,"Restaurant SignUp Success");

            if(isset($is_front_signup) && $is_front_signup=="Yes"){
                $this->session->set_flashdata('exception', lang('payment_success'));
                redirect('authentication');
            }else{
                $this->session->set_flashdata('exception', lang('payment_success'));
                redirect('Service/companies');
            }
        }else{
            // paypal credentials
            $config_for_paypal = $this->Payment_model->paymentConfig('paypal');
            $this->_api_context = new \PayPal\Rest\ApiContext(
                new \PayPal\Auth\OAuthTokenCredential(
                    $config_for_paypal[1], $config_for_paypal[2]
                )
            );
            $data_config_array = $this->config->item('settings');
            $data_config_array['mode'] = $config_for_paypal[0];
            $this->_api_context->setConfig($data_config_array);

            /** Get the payment ID before session clear **/
            $payment_id = $this->input->get("paymentId") ;
            $PayerID = $this->input->get("PayerID") ;
            $token = $this->input->get("token") ;
            /** clear the session payment ID **/

            if (empty($PayerID) || empty($token)) {
                if(isset($is_front_signup) && $is_front_signup=="Yes"){
                    $this->session->set_flashdata('exception_1', lang('payment_fail'));
                    redirect('authentication');
                }else{
                    $this->session->set_flashdata('exception_1', lang('payment_fail'));
                    redirect('Service/companies');
                }
            }
            $payment = Payment::get($payment_id,$this->_api_context);
            /** PaymentExecution object includes information necessary **/
            /** to execute a PayPal account payment. **/
            /** The payer_id is added to the request query parameters **/
            /** when the user is redirected from paypal back to your site **/
            $execution = new PaymentExecution();
            $execution->setPayerId($this->input->get('PayerID'));

            /**Execute the payment **/
            $result = $payment->execute($execution,$this->_api_context);

            //  DEBUG RESULT, remove it later **/
            if ($result->getState() == 'approved') {
                $trans = $result->getTransactions();

                $relatedResources = $trans[0]->getRelatedResources();
                $sale = $relatedResources[0]->getSale();
                // sale info //
                $saleId = $sale->getId();
                $payment_company_id_p = $this->session->userdata('payment_company_id_p');
                $Total = $sale->getAmount()->getTotal();
                //payment history
                $data = array();
                $data['payment_type'] = "Paypal";
                $data['company_id'] = $payment_company_id_p;
                $data['amount'] = $Total;
                $data['payment_date'] = date("Y-m-d",strtotime('today'));
                $data['trans_id'] = $saleId;
                $this->Common_model->insertInformation($data, "tbl_payment_histories");

                //update company table
                $data = array();
                $data['del_status'] = "Live";
                $data['payment_clear'] = "Yes";
                $this->Common_model->updateInformation($data, $payment_company_id_p, "tbl_companies");

                //update company table
                $data = array();
                $data['del_status'] = "Live";
                $this->db->where('company_id', $payment_company_id_p);
                $this->db->update('tbl_users', $data);


                //send success message for supper admin
                $company = getMainCompany();
                $smtEmail = isset($company->email_settings) && $company->email_settings?json_decode($company->email_settings):'';
                $send_to = isset($smtEmail->email_send_to) && $smtEmail->email_send_to?$smtEmail->email_send_to:'';
                $companies_info = $this->Common_model->getDataById($payment_company_id_p, "tbl_companies");

                $business = $companies_info->business_name;
                $txt = 'Congratulations, "'.$business.'" restaurant sign-up has been successful.';
                sendEmailOnly($txt,trim($send_to),$attached='',$business,"Restaurant SignUp Success");
                //send success message for restaurant admin
                $restaurantAdminUser = $this->Common_model->getRestaurantAdminUser($payment_company_id_p);
                $txt = 'Congratulations, "'.$business.'" restaurant sign-up has been successful.
            For active your account- <a target="_blank" href="'.base_url().'authentication/active_company/'.$companies_info->active_code.'">Active Now</a>';

                $send_to = $restaurantAdminUser->email_address;
                sendEmailOnly($txt,trim($send_to),$attached='',$business,"Restaurant SignUp Success");

                $this->session->unset_userdata('payment_company_id_p');

                if(isset($is_front_signup) && $is_front_signup=="Yes"){
                    $this->session->set_flashdata('exception', lang('payment_success'));
                    redirect('authentication');
                }else{
                    $this->session->set_flashdata('exception', lang('payment_success'));
                    redirect('Service/companies');
                }
            }
            if(isset($is_front_signup) && $is_front_signup=="Yes"){
                $this->session->set_flashdata('exception_1', lang('payment_fail'));
                redirect('authentication');
            }else{
                $this->session->set_flashdata('exception_1', lang('payment_fail'));
                redirect('Service/companies');
            }
        }

    }

    public  function paymentStripeDataSaas($postData){

        // If post data is not empty
        if(!empty($postData)){
            // Retrieve stripe token and user info from the submitted form data
            $token  = $postData['stripeToken'];
            $email = $postData['email'];
            $price = $postData['payable_amount'];
            $description = $postData['description'];
            // Add customer to stripe
            $customer = $this->stripe_lib->addCustomer($email, $token);

            if($customer){
                // Charge a credit or a debit card
                $charge = $this->stripe_lib->createCharge($customer->id, $description, $price);

                if($charge){
                    // Check whether the charge is successful
                    if($charge['amount_refunded'] == 0 && empty($charge['failure_code']) && $charge['paid'] == 1 && $charge['captured'] == 1){
                        // Transaction details
                        $brand =  $charge['payment_method_details']['card']['brand'];
                        $type = $charge['payment_method_details']['type'];

                        $transactionID = $charge['balance_transaction'];
                        $paidAmount = $charge['amount'];
                        $paidAmount = ($paidAmount/100);
                        $payment_status = $charge['status'];
                        // If the order is successful
                        if($payment_status == 'succeeded'){
                            $payment_company_id_p = $this->session->userdata('payment_company_id_p');
                            //payment history
                            $data = array();
                            $data['payment_type'] = "Stripe";
                            $data['company_id'] = $payment_company_id_p;
                            $data['amount'] = $paidAmount;
                            $data['payment_date'] = date("Y-m-d",strtotime('today'));
                            $data['trans_id'] = $transactionID;
                            $this->Common_model->insertInformation($data, "tbl_payment_histories");

                            //update company table
                            $data = array();
                            $data['del_status'] = "Live";
                            $this->db->where('company_id', $payment_company_id_p);
                            $this->db->update('tbl_users', $data);


                            //update company table
                            $data = array();
                            $data['del_status'] = "Live";
                            $data['payment_clear'] = "Yes";
                            $this->Common_model->updateInformation($data, $payment_company_id_p, "tbl_companies");
                            $this->session->unset_userdata('payment_company_id_p');

                            //send success message for supper admin
                            $company = getMainCompany();
                            $smtEmail = isset($company->email_settings) && $company->email_settings?json_decode($company->email_settings):'';
                            $send_to = isset($smtEmail->email_send_to) && $smtEmail->email_send_to?$smtEmail->email_send_to:'';
                            $companies_info = $this->Common_model->getDataById($payment_company_id_p, "tbl_companies");

                            $business = $companies_info->business_name;
                            $txt = 'Congratulations, "'.$business.'" restaurant sign-up has been successful.';
                            sendEmailOnly($txt,trim($send_to),$attached='',$business,"Restaurant SignUp Success");
                            //send success message for restaurant admin
                            $restaurantAdminUser = $this->Common_model->getRestaurantAdminUser($payment_company_id_p);
                            $txt = 'Congratulations, "'.$business.'" restaurant sign-up has been successful.
            For active your account- <a target="_blank" href="'.base_url().'authentication/active_company/'.$companies_info->active_code.'">Active Now</a>';

                            $send_to = $restaurantAdminUser->email_address;
                            sendEmailOnly($txt,trim($send_to),$attached='',$business,"Restaurant SignUp Success");

                            return $payment_company_id_p;
                        }
                    }
                }
            }
        }else{

        }
        return false;
    }









}
