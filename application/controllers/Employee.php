<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Employee extends CI_Controller
{
    // public function __construct() {
    //     parent::__construct();
    //     if (!$this->session->userdata('user') || $this->session->userdata('user')['role'] !== 'admin') {
    //         redirect('auth');
    //     }
    //     $this->load->model('Employee_model');
    // }

    public function __construct()
    {
        parent::__construct();
        // Only redirect to auth if no user session and not on auth page
        if (!$this->session->userdata('user') && $this->uri->segment(1) !== 'auth') {
            redirect('auth');
        } elseif ($this->session->userdata('user') && $this->session->userdata('user')['role'] !== 'admin' && $this->uri->segment(1) !== 'auth') {
            // Redirect non-admin users to a default page (e.g., dashboard) instead of looping
            redirect('dashboard');
        }
        $this->load->model('Employee_model');
    }

    // public function index() {
    //     $data['employees'] = $this->Employee_model->get_all_employees();
    //     $data['title'] = 'View Employees';
    //     $this->load->view('layouts/main', ['content' => 'employee/index', 'data' => $data]);
    // }

    public function index()
    {
        $user = $this->session->userdata('user');
        if ($user && $user['role'] === 'admin') {
            $data['employees'] = $this->Employee_model->get_all_employees();
            $data['departments'] = $this->Employee_model->get_departments();
            $data['designations'] = $this->Employee_model->get_designations();
            $data['title'] = 'View Employees';
            $this->load->view('layouts/main', ['content' => 'employee/index', 'data' => $data]);
        } else {
            redirect('auth');
        }
    }


    public function create()
    {
        $this->form_validation->set_rules('first_name', 'First Name', 'required|trim');
        $this->form_validation->set_rules('last_name', 'Last Name', 'required|trim');
        $this->form_validation->set_rules('nic', 'NIC', 'required|trim');
        $this->form_validation->set_rules('phone', 'Phone', 'required|trim');
        $this->form_validation->set_rules('join_date', 'Join Date', 'required|trim');
        $this->form_validation->set_rules('designation_id', 'Designation', 'required|numeric');
        $this->form_validation->set_rules('department_id', 'Department', 'required|numeric');

        if ($this->form_validation->run() == FALSE) {
            $data['designations'] = $this->Employee_model->get_designations();
            $data['departments'] = $this->Employee_model->get_departments();
            $this->load->view('layouts/main', ['content' => 'employee/create', 'data' => $data]);
        } else {
            $data = $this->input->post();
            if ($this->Employee_model->create_employee($data)) {
                $this->session->set_flashdata('success', 'Employee created with default password: default123');
                redirect('dashboard');
            }
        }
    }

    public function view($id) {
    $user = $this->session->userdata('user');
    if ($user && $user['role'] === 'admin') {
        $data['employee'] = $this->Employee_model->get_employee_by_id($id);
        if ($data['employee']) {
            $data['title'] = 'View Employee';
            $this->load->view('layouts/main', ['content' => 'employee/view', 'data' => $data]);
        } else {
            $this->session->set_flashdata('error', 'Employee not found.');
            redirect('employee');
        }
    } else {
        redirect('auth');
    }
}

    public function edit($id)
    {
        $this->form_validation->set_rules('first_name', 'First Name', 'required|trim');
        $this->form_validation->set_rules('last_name', 'Last Name', 'required|trim');
        $this->form_validation->set_rules('nic', 'NIC', 'required|trim');
        $this->form_validation->set_rules('phone', 'Phone', 'required|trim');
        $this->form_validation->set_rules('join_date', 'Join Date', 'required|trim');
        $this->form_validation->set_rules('designation_id', 'Designation', 'required|numeric');
        $this->form_validation->set_rules('department_id', 'Department', 'required|numeric');

        if ($this->form_validation->run() == FALSE) {
            $data['employee'] = $this->Employee_model->get_employee($id);
            $data['designations'] = $this->Employee_model->get_designations();
            $data['departments'] = $this->Employee_model->get_departments();
            $this->load->view('layouts/main', ['content' => 'employee/edit', 'data' => $data]);
        } else {
            $data = $this->input->post();
            if ($this->Employee_model->update_employee($id, $data)) {
                $this->session->set_flashdata('success', 'Employee updated successfully');
                redirect('dashboard');
            }
        }
    }

    public function delete($id)
    {
        if ($this->Employee_model->delete_employee($id)) {
            $this->session->set_flashdata('success', 'Employee deleted successfully');
            redirect('dashboard');
        }
    }


    // public function create_designation() {
    //     $this->form_validation->set_rules('name', 'Designation Name', 'required|trim');
    //     if ($this->form_validation->run()) {
    //         $name = $this->input->post('name');
    //         if ($this->Employee_model->create_designation($name)) {
    //             $this->session->set_flashdata('designation_success', 'Designation added successfully');
    //         } else {
    //             $this->session->set_flashdata('designation_error', 'Designation already exists');
    //         }
    //     }
    //     redirect('employee/create');
    // }

    // public function delete_designation($id) {
    //     if ($this->Employee_model->delete_designation($id)) {
    //         $this->session->set_flashdata('designation_success', 'Designation deleted successfully');
    //     } else {
    //         $this->session->set_flashdata('designation_error', 'Failed to delete designation');
    //     }
    //     redirect('employee/create');
    // }

    public function create_designation()
    {
        $this->form_validation->set_rules('name', 'Designation Name', 'required|trim');
        if ($this->form_validation->run()) {
            $name = $this->input->post('name');
            if ($this->Employee_model->create_designation($name)) {
                $this->session->set_flashdata('designation_success', 'Designation added successfully');
            } else {
                $this->session->set_flashdata('designation_error', 'Designation already exists');
            }
        }
        redirect('designation');
    }


    public function delete_designation($id)
    {
        if ($this->Employee_model->delete_designation($id)) {
            $this->session->set_flashdata('designation_success', 'Designation deleted successfully');
        } else {
            $this->session->set_flashdata('designation_error', 'Failed to delete designation');
        }
        redirect('designation');
    }

    // public function create_department() {
    //     $this->form_validation->set_rules('name', 'Department Name', 'required|trim');
    //     if ($this->form_validation->run()) {
    //         $name = $this->input->post('name');
    //         if ($this->Employee_model->create_department($name)) {
    //             $this->session->set_flashdata('department_success', 'Department added successfully');
    //         } else {
    //             $this->session->set_flashdata('department_error', 'Department already exists');
    //         }
    //     }
    //     redirect('employee/create');
    // }

    // public function delete_department($id) {
    //     if ($this->Employee_model->delete_department($id)) {
    //         $this->session->set_flashdata('department_success', 'Department deleted successfully');
    //     } else {
    //         $this->session->set_flashdata('department_error', 'Failed to delete department');
    //     }
    //     redirect('employee/create');
    // }

    public function create_department()
    {
        $this->form_validation->set_rules('name', 'Department Name', 'required|trim');
        if ($this->form_validation->run()) {
            $name = $this->input->post('name');
            if ($this->Employee_model->create_department($name)) {
                $this->session->set_flashdata('department_success', 'Department added successfully');
            } else {
                $this->session->set_flashdata('department_error', 'Department already exists');
            }
        }
        redirect('department');
    }

    public function delete_department($id)
    {
        if ($this->Employee_model->delete_department($id)) {
            $this->session->set_flashdata('department_success', 'Department deleted successfully');
        } else {
            $this->session->set_flashdata('department_error', 'Failed to delete department');
        }
        redirect('department');
    }

    public function department()
    {
        $data['departments'] = $this->Employee_model->get_departments();
        $data['title'] = 'View Departments';
        $this->load->view('layouts/main', ['content' => 'department/index', 'data' => $data]);
    }

    // public function designation() {
    //     $data['designations'] = $this->Employee_model->get_designations();
    //     $data['title'] = 'View Designations';
    //     $this->load->view('layouts/main', ['content' => 'designation/index', 'data' => $data]);
    // }

    public function designation()
    {
        $user = $this->session->userdata('user');
        if ($user && $user['role'] === 'admin') {
            $data['designations'] = $this->Employee_model->get_designations();
            $data['title'] = 'View Designations';
            $this->load->view('layouts/main', ['content' => 'designation/index', 'data' => $data]);
        } else {
            redirect('auth');
        }
    }



}