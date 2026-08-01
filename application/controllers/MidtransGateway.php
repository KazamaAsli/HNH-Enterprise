<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MidtransGateway extends Cl_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('midtrans_service');
    }

    public function createTransaction()
    {
        if ($this->input->method(true) !== 'POST') {
            return $this->jsonResponse(array('success' => false, 'error' => 'Method not allowed.'), 405);
        }

        $encoded_sale_id = trim((string) $this->input->post('order_id'));
        $sale = $this->resolveSale($encoded_sale_id, $this->input->post('sale_no', true));
        if (!$sale) {
            return $this->jsonResponse(array('success' => false, 'error' => 'Pesanan tidak ditemukan.'), 404);
        }
        if (!$this->ownsSale($sale)) {
            return $this->jsonResponse(array('success' => false, 'error' => 'Pesanan bukan milik sesi ini.'), 403);
        }
        if ($this->midtrans_service->isPaidMidtransSale($sale)) {
            return $this->jsonResponse(array(
                'success' => true,
                'paid' => true,
                'payment_method_id' => $this->ensureGatewayPaymentMethod($sale->company_id),
                'payment_method_name' => 'Midtrans',
                'http_code' => 200,
            ), 200);
        }

        if ($encoded_sale_id === '') {
            $encoded_sale_id = d((string) $sale->id, 1);
        }
        $result = $this->midtrans_service->createForKitchenSale($sale->id, $encoded_sale_id);
        if (!empty($result['success'])) {
            $result['encoded_sale_id'] = $encoded_sale_id;
        }
        return $this->jsonResponse($result, isset($result['http_code']) ? $result['http_code'] : 500);
    }

    public function status()
    {
        if ($this->input->method(true) !== 'POST') {
            return $this->jsonResponse(array('success' => false, 'error' => 'Method not allowed.'), 405);
        }

        $encoded_sale_id = trim((string) $this->input->post('order_id'));
        $sale = $this->resolveSale($encoded_sale_id, $this->input->post('sale_no', true));
        if (!$sale) {
            return $this->jsonResponse(array('success' => false, 'error' => 'Pesanan tidak ditemukan.'), 404);
        }
        if (!$this->ownsSale($sale)) {
            return $this->jsonResponse(array('success' => false, 'error' => 'Pesanan bukan milik sesi ini.'), 403);
        }

        $result = $this->midtrans_service->refreshKitchenSale($sale->id);
        if (!empty($result['paid'])) {
            $result['payment_method_id'] = $this->ensureGatewayPaymentMethod($sale->company_id);
            $result['payment_method_name'] = 'Midtrans';
        }
        return $this->jsonResponse($result, isset($result['http_code']) ? $result['http_code'] : 500);
    }

    public function notification()
    {
        if ($this->input->method(true) !== 'POST') {
            return $this->textResponse('Method not allowed', 405);
        }

        $result = $this->midtrans_service->handleNotification($this->input->raw_input_stream);
        if (!$result['success']) {
            log_message('error', 'Midtrans notification rejected: ' . $result['error']);
            return $this->textResponse($result['error'], $result['http_code']);
        }

        return $this->textResponse('OK', 200);
    }

    public function finish()
    {
        $encoded_sale_id = trim((string) $this->input->get('order_id', true));
        $sale_id = $this->decodeSaleId($encoded_sale_id);
        if (!$sale_id) {
            redirect('payment-fail');
            return;
        }

        $sale = $this->midtrans_service->getKitchenSale($sale_id);
        if (!$this->ownsSale($sale)) {
            redirect('payment-fail');
            return;
        }

        $result = $this->midtrans_service->refreshKitchenSale($sale_id);
        if (!empty($result['paid'])) {
            redirect('order-success/' . rawurlencode($encoded_sale_id));
            return;
        }

        redirect('midtrans/pending/' . rawurlencode($encoded_sale_id));
    }

    public function pending($encoded_sale_id)
    {
        $sale_id = $this->decodeSaleId($encoded_sale_id);
        $sale = $sale_id ? $this->midtrans_service->getKitchenSale($sale_id) : null;
        if (!$sale) {
            show_404();
            return;
        }
        if (!$this->ownsSale($sale)) {
            show_error('Pesanan bukan milik pelanggan ini.', 403);
            return;
        }

        if ($sale->del_status === 'Live' && $this->midtrans_service->isPaidMidtransSale($sale)) {
            redirect('order-success/' . rawurlencode($encoded_sale_id));
            return;
        }
        if ($sale->del_status === 'Live') {
            show_error('Pesanan ini tidak menggunakan Midtrans.', 409);
            return;
        }

        $payment_details = json_decode((string) $sale->online_payment_details, true);
        $data = array(
            'orderData' => $sale,
            'payment_details' => is_array($payment_details) ? $payment_details : array(),
            'encoded_sale_id' => $encoded_sale_id,
        );
        $data['header_content'] = $this->load->view('frontend/header_section_menu', $data, true);
        $data['main_content'] = $this->load->view('frontend/midtrans_pending', $data, true);
        $this->load->view('frontend/website_layout', $data);
    }

    protected function decodeSaleId($encoded_sale_id)
    {
        if ($encoded_sale_id === '') {
            return 0;
        }
        $decoded = d($encoded_sale_id, 2);
        return ctype_digit((string) $decoded) && (int) $decoded > 0 ? (int) $decoded : 0;
    }

    protected function ownsSale($sale)
    {
        $customer_id = (int) $this->session->userdata('customer_id');
        if (!$sale) {
            return false;
        }
        if ($customer_id > 0 && $customer_id === (int) $sale->customer_id) {
            return true;
        }

        $company_id = (int) $this->session->userdata('company_id');
        $outlet_id = (int) $this->session->userdata('outlet_id');
        $user_id = (int) $this->session->userdata('user_id');
        if ($user_id > 0
            && $company_id === (int) $sale->company_id
            && $outlet_id === (int) $sale->outlet_id) {
            return true;
        }

        $self_order_code = (string) $this->session->userdata('self_order_ran_code');
        return strcasecmp((string) $sale->is_self_order, 'Yes') === 0
            && $self_order_code !== ''
            && hash_equals($self_order_code, (string) $sale->self_order_ran_code)
            && $outlet_id === (int) $sale->outlet_id;
    }

    protected function resolveSale($encoded_sale_id, $sale_no)
    {
        $sale_id = $this->decodeSaleId($encoded_sale_id);
        if ($sale_id) {
            return $this->midtrans_service->getKitchenSale($sale_id);
        }

        $sale_no = trim((string) $sale_no);
        if ($sale_no === '') {
            return null;
        }
        return $this->db
            ->where('sale_no', $sale_no)
            ->where('del_status', 'Live')
            ->get('tbl_kitchen_sales')
            ->row();
    }

    protected function ensureGatewayPaymentMethod($company_id)
    {
        $method = $this->db
            ->where('company_id', (int) $company_id)
            ->where("LOWER(name) = " . $this->db->escape('midtrans'), null, false)
            ->where('del_status', 'Live')
            ->get('tbl_payment_methods')
            ->row();
        if ($method) {
            return (int) $method->id;
        }

        $this->db->insert('tbl_payment_methods', array(
            'name' => 'Midtrans',
            'description' => 'Payment Gateway Midtrans',
            'user_id' => (int) $this->session->userdata('user_id'),
            'company_id' => (int) $company_id,
            'order_by' => 99,
            'del_status' => 'Live',
        ));
        return (int) $this->db->insert_id();
    }

    protected function jsonResponse($payload, $status_code)
    {
        return $this->output
            ->set_status_header((int) $status_code)
            ->set_content_type('application/json', 'utf-8')
            ->set_output(json_encode($payload, JSON_UNESCAPED_SLASHES));
    }

    protected function textResponse($text, $status_code)
    {
        return $this->output
            ->set_status_header((int) $status_code)
            ->set_content_type('text/plain', 'utf-8')
            ->set_output($text);
    }
}
