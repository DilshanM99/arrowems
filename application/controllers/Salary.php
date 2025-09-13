<?php
class Salary extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('Salary_model');
        $this->load->model('Employee_model');
    }

    public function index()
    {
        $user = $this->session->userdata('user');
        if ($user && $user['role'] === 'admin') {
            $data['employees'] = $this->Employee_model->get_all_employees();
            $data['allowances'] = $this->Salary_model->get_all_allowances();
            $data['deductions'] = $this->Salary_model->get_all_deductions();
            $data['title'] = 'Salary Management';
            $this->load->view('layouts/main', ['content' => 'salary/index', 'data' => $data]);
        } else {
            redirect('auth');
        }
    }

    public function manage_salary()
    {
        $user = $this->session->userdata('user');
        if ($user && $user['role'] === 'admin') {
            if ($this->input->post()) {
                $employee_id = $this->input->post('employee_id');
                $basic_salary = $this->input->post('basic_salary');
                $allowance_ids = $this->input->post('allowance_id');
                $deduction_ids = $this->input->post('deduction_id');
                $amounts = $this->input->post('amount');

                $template_data = ['employee_id' => $employee_id, 'basic_salary' => $basic_salary];
                $template_id = $this->Salary_model->create_salary_template($template_data);

                if ($template_id) {
                    for ($i = 0; $i < count($allowance_ids); $i++) {
                        if (!empty($allowance_ids[$i]) && !empty($amounts[$i])) {
                            $this->Salary_model->assign_to_salary_template([
                                'salary_template_id' => $template_id,
                                'allowance_id' => $allowance_ids[$i],
                                'amount' => $amounts[$i]
                            ]);
                        }
                    }
                    for ($i = 0; $i < count($deduction_ids); $i++) {
                        if (!empty($deduction_ids[$i]) && !empty($amounts[$i])) {
                            $this->Salary_model->assign_to_salary_template([
                                'salary_template_id' => $template_id,
                                'deduction_id' => $deduction_ids[$i],
                                'amount' => $amounts[$i]
                            ]);
                        }
                    }
                    $this->session->set_flashdata('success', 'Salary template created successfully.');
                } else {
                    $this->session->set_flashdata('error', 'Failed to create salary template.');
                }
                redirect('salary/manage_salary');
            }

            $data['employees'] = $this->Employee_model->get_all_employees();
            $data['allowances'] = $this->Salary_model->get_all_allowances();
            $data['deductions'] = $this->Salary_model->get_all_deductions();
            $data['title'] = 'Manage Salary Templates';
            $this->load->view('layouts/main', ['content' => 'salary/manage_salary', 'data' => $data]);
        } else {
            redirect('auth');
        }
    }

    public function generate_report($employee_id = NULL)
    {
        $user = $this->session->userdata('user');
        if ($user && $user['role'] === 'admin') {
            $data['employees'] = $this->Employee_model->get_all_employees();
            $data['title'] = 'Generate Salary Report';

            // Only generate report if form is submitted
            if ($this->input->post('employee_id') && $this->input->post('month')) {
                $employee_id = $this->input->post('employee_id');
                $month = date('Y-m-01', strtotime($this->input->post('month')));
                if ($this->Salary_model->generate_salary_report($employee_id, $month)) {
                    $this->session->set_flashdata('success', 'Salary report generated successfully.');
                } else {
                    $this->session->set_flashdata('error', 'Failed to generate salary report (may already exist).');
                }
                redirect('salary/generate_report/' . $employee_id);
            }

            $data['employee_id'] = $employee_id;
            if ($employee_id) {
                $data['reports'] = $this->Salary_model->get_salary_reports_by_employee_id($employee_id);
            }
            $this->load->view('layouts/main', ['content' => 'salary/generate_report', 'data' => $data]);
        } else {
            redirect('auth');
        }
    }

    // ==================== ALLOWANCES MANAGEMENT ====================

    public function manage_allowances()
    {
        $user = $this->session->userdata('user');
        if ($user && $user['role'] === 'admin') {
            $data['allowances'] = $this->Salary_model->get_all_allowances();
            $data['title'] = 'Manage Allowances';
            $this->load->view('layouts/main', ['content' => 'salary/manage_allowances', 'data' => $data]);
        } else {
            redirect('auth');
        }
    }

    public function create_allowance()
    {
        $user = $this->session->userdata('user');
        if ($user && $user['role'] === 'admin') {
            if ($this->input->post()) {
                $data = [
                    'name' => $this->input->post('name'),
                    'amount' => $this->input->post('amount'),
                    'type' => $this->input->post('type')
                ];

                // Basic validation
                if (empty($data['name']) || empty($data['amount']) || empty($data['type'])) {
                    $this->session->set_flashdata('error', 'All fields are required.');
                    redirect('salary/manage_allowances');
                    return;
                }

                if ($data['amount'] <= 0) {
                    $this->session->set_flashdata('error', 'Amount must be greater than 0.');
                    redirect('salary/manage_allowances');
                    return;
                }

                if ($data['type'] == 'percentage' && $data['amount'] > 100) {
                    $this->session->set_flashdata('error', 'Percentage cannot be greater than 100%.');
                    redirect('salary/manage_allowances');
                    return;
                }

                if ($this->Salary_model->create_allowance($data)) {
                    $this->session->set_flashdata('success', 'Allowance created successfully.');
                } else {
                    $this->session->set_flashdata('error', 'Failed to create allowance.');
                }
            }
        }
        redirect('salary/manage_allowances');
    }

    public function update_allowance()
    {
        $user = $this->session->userdata('user');
        if ($user && $user['role'] === 'admin') {
            if ($this->input->post()) {
                $id = $this->input->post('id');
                $data = [
                    'name' => $this->input->post('name'),
                    'amount' => $this->input->post('amount'),
                    'type' => $this->input->post('type')
                ];

                // Basic validation
                if (empty($id) || empty($data['name']) || empty($data['amount']) || empty($data['type'])) {
                    $this->session->set_flashdata('error', 'All fields are required.');
                    redirect('salary/manage_allowances');
                    return;
                }

                if ($data['amount'] <= 0) {
                    $this->session->set_flashdata('error', 'Amount must be greater than 0.');
                    redirect('salary/manage_allowances');
                    return;
                }

                if ($data['type'] == 'percentage' && $data['amount'] > 100) {
                    $this->session->set_flashdata('error', 'Percentage cannot be greater than 100%.');
                    redirect('salary/manage_allowances');
                    return;
                }

                if ($this->Salary_model->update_allowance($id, $data)) {
                    $this->session->set_flashdata('success', 'Allowance updated successfully.');
                } else {
                    $this->session->set_flashdata('error', 'Failed to update allowance.');
                }
            }
        }
        redirect('salary/manage_allowances');
    }

    public function delete_allowance($id)
    {
        $user = $this->session->userdata('user');
        if ($user && $user['role'] === 'admin') {
            if (empty($id)) {
                $this->session->set_flashdata('error', 'Invalid allowance ID.');
                redirect('salary/manage_allowances');
                return;
            }

            $result = $this->Salary_model->delete_allowance($id);
            
            if ($result['status']) {
                $this->session->set_flashdata('success', $result['message']);
            } else {
                $this->session->set_flashdata('error', $result['message']);
            }
        }
        redirect('salary/manage_allowances');
    }

    // ==================== DEDUCTIONS MANAGEMENT ====================

    public function manage_deductions()
    {
        $user = $this->session->userdata('user');
        if ($user && $user['role'] === 'admin') {
            $data['deductions'] = $this->Salary_model->get_all_deductions();
            $data['title'] = 'Manage Deductions';
            $this->load->view('layouts/main', ['content' => 'salary/manage_deductions', 'data' => $data]);
        } else {
            redirect('auth');
        }
    }

    public function create_deduction()
    {
        $user = $this->session->userdata('user');
        if ($user && $user['role'] === 'admin') {
            if ($this->input->post()) {
                $data = [
                    'name' => $this->input->post('name'),
                    'amount' => $this->input->post('amount'),
                    'type' => $this->input->post('type')
                ];

                // Basic validation
                if (empty($data['name']) || empty($data['amount']) || empty($data['type'])) {
                    $this->session->set_flashdata('error', 'All fields are required.');
                    redirect('salary/manage_deductions');
                    return;
                }

                if ($data['amount'] <= 0) {
                    $this->session->set_flashdata('error', 'Amount must be greater than 0.');
                    redirect('salary/manage_deductions');
                    return;
                }

                if ($data['type'] == 'percentage' && $data['amount'] > 100) {
                    $this->session->set_flashdata('error', 'Percentage cannot be greater than 100%.');
                    redirect('salary/manage_deductions');
                    return;
                }

                if ($this->Salary_model->create_deduction($data)) {
                    $this->session->set_flashdata('success', 'Deduction created successfully.');
                } else {
                    $this->session->set_flashdata('error', 'Failed to create deduction.');
                }
            }
        }
        redirect('salary/manage_deductions');
    }

    public function update_deduction()
    {
        $user = $this->session->userdata('user');
        if ($user && $user['role'] === 'admin') {
            if ($this->input->post()) {
                $id = $this->input->post('id');
                $data = [
                    'name' => $this->input->post('name'),
                    'amount' => $this->input->post('amount'),
                    'type' => $this->input->post('type')
                ];

                // Basic validation
                if (empty($id) || empty($data['name']) || empty($data['amount']) || empty($data['type'])) {
                    $this->session->set_flashdata('error', 'All fields are required.');
                    redirect('salary/manage_deductions');
                    return;
                }

                if ($data['amount'] <= 0) {
                    $this->session->set_flashdata('error', 'Amount must be greater than 0.');
                    redirect('salary/manage_deductions');
                    return;
                }

                if ($data['type'] == 'percentage' && $data['amount'] > 100) {
                    $this->session->set_flashdata('error', 'Percentage cannot be greater than 100%.');
                    redirect('salary/manage_deductions');
                    return;
                }

                if ($this->Salary_model->update_deduction($id, $data)) {
                    $this->session->set_flashdata('success', 'Deduction updated successfully.');
                } else {
                    $this->session->set_flashdata('error', 'Failed to update deduction.');
                }
            }
        }
        redirect('salary/manage_deductions');
    }

    public function delete_deduction($id)
    {
        $user = $this->session->userdata('user');
        if ($user && $user['role'] === 'admin') {
            if (empty($id)) {
                $this->session->set_flashdata('error', 'Invalid deduction ID.');
                redirect('salary/manage_deductions');
                return;
            }

            $result = $this->Salary_model->delete_deduction($id);
            
            if ($result['status']) {
                $this->session->set_flashdata('success', $result['message']);
            } else {
                $this->session->set_flashdata('error', $result['message']);
            }
        }
        redirect('salary/manage_deductions');
    }
}