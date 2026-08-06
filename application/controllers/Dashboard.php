<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends Cl_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Common_model');
        $this->load->model('Company_model');
        $this->load->model('Finance_model');
        $this->load->model('Sales_invoice_model');
        $this->load->model('Project_model');
        $this->Common_model->setDefaultTimezone();

        if (!$this->session->has_userdata('user_id')) {
            redirect('Authentication/index');
        }
        if (!$this->session->has_userdata('outlet_id')) {
            $this->session->set_flashdata('exception_2', lang('please_click_green_button'));
            $this->session->set_userdata('clicked_controller', $this->uri->segment(1));
            $this->session->set_userdata('clicked_method', $this->uri->segment(2));
            redirect('Outlet/outlets');
        }

        $this->session->set_userdata(array('active_menu_tmp' => ''));
    }

    public function dashboard() {
        if ($this->uri->segment(2) !== 'dashboard' || !checkAccess('1', 'view')) {
            $this->session->set_flashdata('exception_er', lang('menu_not_permit_access'));
            redirect('Authentication/userProfile');
            return;
        }

        $company_id = $this->session->userdata('company_id');
        $company_info = getCompanyInfo();
        $data = array(
            'company_info' => $company_info,
            'company_profile' => $this->Company_model->getCompanyProfileRow($company_id),
        );

        // ---- Phase 6.0: premium business widgets (data stays server-rendered) ----
        $data['cash_balance'] = $this->Finance_model->getCashBalance($company_id);
        $data['month_income'] = $this->Finance_model->getMonthIncome($company_id);
        $data['month_expense'] = $this->Finance_model->getMonthExpense($company_id);
        $data['monthly_series'] = $this->Finance_model->getMonthlyIncomeExpense($company_id, 6);
        $data['recent_transactions'] = $this->Finance_model->getRecentTransactions($company_id, 5);
        $data['has_transactions'] = $this->Finance_model->hasAnyTransaction($company_id);

        // Receivables: total outstanding + overdue count/amount from live invoices
        $receivables = $this->Sales_invoice_model->getCustomerReceivables($company_id);
        $data['receivables'] = $receivables ? $receivables : array();
        $data['receivable_total'] = 0;
        $data['receivable_customers'] = 0;
        if ($receivables) {
            $data['receivable_total'] = array_sum(array_map(function ($r) {
                return (float)$r->balance_due;
            }, $receivables));
            $data['receivable_customers'] = count($receivables);
        }
        $overdue = $this->Sales_invoice_model->getOverdueInvoices($company_id);
        $data['overdue_count'] = $overdue ? count($overdue) : 0;
        $data['overdue_total'] = $overdue ? array_sum(array_map(function ($o) {
            return (float)$o->balance_due;
        }, $overdue)) : 0;

        // Projects: active count + recent projects with progress
        $projects = $this->Project_model->getProjectsByCompanyId($company_id);
        $data['project_count'] = $projects ? count($projects) : 0;
        $data['project_active'] = 0;
        if ($projects) {
            foreach ($projects as $p) {
                if (in_array($p->status, array('Not Started', 'In Progress', 'On Hold'), true)) {
                    $data['project_active']++;
                }
            }
        }
        $data['recent_projects'] = $projects ? array_slice($projects, 0, 5) : array();

        $app_version = $this->session->userdata('system_version_number');
        if (!$app_version) {
            $version_file = FCPATH . 'version';
            $app_version = is_file($version_file) ? trim(file_get_contents($version_file)) : '1.0.0';
        }
        $data['system_status'] = array(
            'app_version' => $app_version,
            'php_version' => PHP_VERSION,
            'ci_version' => CI_VERSION,
            'db_driver' => $this->db->platform(),
            'timezone' => date_default_timezone_get(),
            'server_time' => date('Y-m-d H:i:s'),
            'app_mode' => defined('APPLICATION_MODE') ? APPLICATION_MODE : 'live',
        );

        $data['main_content'] = $this->load->view('dashboard/enterprise_dashboard', $data, true);
        $this->load->view('userHome', $data);
    }
}
