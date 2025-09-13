<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {
    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('user')) {
            redirect('auth');
        }
        $this->load->model('Employee_model');
    }

    // public function index() {
    //     $user = $this->session->userdata('user');
    //     if ($user['role'] == 'admin') {
    //         $data['employees'] = $this->Employee_model->get_all_employees();
    //         $this->load->view('layouts/main', ['content' => 'dashboard/admin_dashboard', 'data' => $data]);
    //     } else {
    //         $data['employee'] = $this->Employee_model->get_employee($user['id']);
    //         $this->load->view('layouts/main', ['content' => 'dashboard/employee_dashboard', 'data' => $data]);
    //     }
    // }

    public function index() {
        $user = $this->session->userdata('user');
        if ($user['role'] == 'admin') {
            $data['employees'] = $this->Employee_model->get_all_employees(); // Keep for potential use
            $data['title'] = 'Dashboard Overview';
            $this->load->view('layouts/main', ['content' => 'dashboard/admin_dashboard', 'data' => $data]);
        } else {
            $data['employee'] = $this->Employee_model->get_employee($user['id']);
            $this->load->view('layouts/main', ['content' => 'dashboard/employee_dashboard', 'data' => $data]);
        }
    }
}