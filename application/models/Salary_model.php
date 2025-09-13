<?php
class Salary_model extends CI_Model {
    public function __construct() {
        parent::__construct();
    }

    // Get all allowances
    public function get_all_allowances() {
        $this->db->select('id, name, amount, type');
        $this->db->from('allowances');
        $this->db->order_by('name', 'ASC');
        $query = $this->db->get();
        return $query->result_array();
    }

    // Get all deductions
    public function get_all_deductions() {
        $this->db->select('id, name, amount, type');
        $this->db->from('deductions');
        $this->db->order_by('name', 'ASC');
        $query = $this->db->get();
        return $query->result_array();
    }

    // Create a new allowance
    public function create_allowance($data) {
        return $this->db->insert('allowances', $data);
    }

    // Create a new deduction
    public function create_deduction($data) {
        return $this->db->insert('deductions', $data);
    }

    // Create a salary template
    public function create_salary_template($data) {
        $this->db->insert('salary_templates', $data);
        return $this->db->insert_id(); // Return the last inserted ID
    }

    // Assign allowance/deduction to a salary template
    public function assign_to_salary_template($data) {
        return $this->db->insert('salary_assignments', $data);
    }

    // Get salary template by employee ID
    public function get_salary_template_by_employee_id($employee_id) {
        $this->db->select('st.*, u.first_name, u.last_name');
        $this->db->from('salary_templates st');
        $this->db->join('users u', 'u.id = st.employee_id', 'left');
        $this->db->where('st.employee_id', $employee_id);
        $query = $this->db->get();
        $template = $query->row_array();

        if ($template) {
            $this->db->select('sa.amount, a.name as allowance_name, a.type as allowance_type');
            $this->db->from('salary_assignments sa');
            $this->db->join('allowances a', 'a.id = sa.allowance_id', 'left');
            $this->db->where('sa.salary_template_id', $template['id']);
            $template['allowances'] = $this->db->get()->result_array();

            $this->db->select('sa.amount, d.name as deduction_name, d.type as deduction_type');
            $this->db->from('salary_assignments sa');
            $this->db->join('deductions d', 'd.id = sa.deduction_id', 'left');
            $this->db->where('sa.salary_template_id', $template['id']);
            $template['deductions'] = $this->db->get()->result_array();
        }

        return $template;
    }

    // Generate salary report
    // public function generate_salary_report($employee_id, $month) {
    //     $template = $this->get_salary_template_by_employee_id($employee_id);
    //     if ($template) {
    //         $gross_salary = $template['basic_salary'];
    //         $total_allowances = array_sum(array_column($template['allowances'], 'amount'));
    //         $total_deductions = array_sum(array_column($template['deductions'], 'amount'));
    //         $net_salary = $gross_salary + $total_allowances - $total_deductions;

    //         $data = [
    //             'employee_id' => $employee_id,
    //             'salary_template_id' => $template['id'],
    //             'gross_salary' => $gross_salary + $total_allowances,
    //             'net_salary' => $net_salary,
    //             'month' => $month
    //         ];
    //         return $this->db->insert('salary_reports', $data);
    //     }
    //     return FALSE;
    // }

    // Get all salary reports for an employee
    public function get_salary_reports_by_employee_id($employee_id) {
        $this->db->select('sr.*, st.basic_salary, u.first_name, u.last_name');
        $this->db->from('salary_reports sr');
        $this->db->join('salary_templates st', 'st.id = sr.salary_template_id', 'left');
        $this->db->join('users u', 'u.id = sr.employee_id', 'left');
        $this->db->where('sr.employee_id', $employee_id);
        $this->db->order_by('sr.month', 'DESC');
        $query = $this->db->get();
        return $query->result_array();
    }

    // Enhanced generate_salary_report to check for existing reports
    public function generate_salary_report($employee_id, $month) {
        $template = $this->get_salary_template_by_employee_id($employee_id);
        if ($template) {
            // Check if report already exists for this month
            $this->db->where('employee_id', $employee_id);
            $this->db->where('month', $month);
            $existing_report = $this->db->get('salary_reports')->row_array();
            if ($existing_report) {
                return FALSE; // Report already exists
            }

            $gross_salary = $template['basic_salary'];
            $total_allowances = array_sum(array_column($template['allowances'], 'amount'));
            $total_deductions = array_sum(array_column($template['deductions'], 'amount'));
            $net_salary = $gross_salary + $total_allowances - $total_deductions;

            $data = [
                'employee_id' => $employee_id,
                'salary_template_id' => $template['id'],
                'gross_salary' => $gross_salary + $total_allowances,
                'net_salary' => $net_salary,
                'month' => $month
            ];
            return $this->db->insert('salary_reports', $data);
        }
        return FALSE;
    }

    // Get allowance by ID
public function get_allowance_by_id($id) {
    $this->db->where('id', $id);
    $query = $this->db->get('allowances');
    return $query->row_array();
}

// Update allowance
public function update_allowance($id, $data) {
    $this->db->where('id', $id);
    return $this->db->update('allowances', $data);
}

// Delete allowance
public function delete_allowance($id) {
    // First check if this allowance is being used in any salary assignments
    $this->db->where('allowance_id', $id);
    $assignments = $this->db->get('salary_assignments')->num_rows();
    
    if ($assignments > 0) {
        return ['status' => false, 'message' => 'Cannot delete allowance. It is currently assigned to one or more employees.'];
    }
    
    $this->db->where('id', $id);
    $result = $this->db->delete('allowances');
    
    return ['status' => $result, 'message' => $result ? 'Allowance deleted successfully.' : 'Failed to delete allowance.'];
}

// Get deduction by ID
public function get_deduction_by_id($id) {
    $this->db->where('id', $id);
    $query = $this->db->get('deductions');
    return $query->row_array();
}

// Update deduction
public function update_deduction($id, $data) {
    $this->db->where('id', $id);
    return $this->db->update('deductions', $data);
}

// Delete deduction
public function delete_deduction($id) {
    // First check if this deduction is being used in any salary assignments
    $this->db->where('deduction_id', $id);
    $assignments = $this->db->get('salary_assignments')->num_rows();
    
    if ($assignments > 0) {
        return ['status' => false, 'message' => 'Cannot delete deduction. It is currently assigned to one or more employees.'];
    }
    
    $this->db->where('id', $id);
    $result = $this->db->delete('deductions');
    
    return ['status' => $result, 'message' => $result ? 'Deduction deleted successfully.' : 'Failed to delete deduction.'];
}
}