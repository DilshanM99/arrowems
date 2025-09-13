<?php
class Employee_model extends CI_Model
{
    public function get_all_employees()
    {
        $this->db->select('users.*, designations.name as designation_name, departments.name as department_name');
        $this->db->from('users');
        $this->db->join('designations', 'users.designation_id = designations.id', 'left');
        $this->db->join('departments', 'users.department_id = departments.id', 'left');
        return $this->db->get()->result_array();
    }

    public function get_employee_by_id($id)
    {
        $this->db->select('users.*, designations.name as designation_name, departments.name as department_name');
        $this->db->from('users');
        $this->db->join('designations', 'users.designation_id = designations.id', 'left');
        $this->db->join('departments', 'users.department_id = departments.id', 'left');
        $this->db->where('users.id', $id);
        $query = $this->db->get();
        return $query->row_array(); // Returns a single row as an associative array
    }

    public function get_employee($id)
    {
        $this->db->select('users.*, designations.name as designation_name, departments.name as department_name');
        $this->db->from('users');
        $this->db->join('designations', 'users.designation_id = designations.id', 'left');
        $this->db->join('departments', 'users.department_id = departments.id', 'left');
        $this->db->where('users.id', $id);
        return $this->db->get()->row_array();
    }

    public function get_total_employees()
    {
        return $this->db->count_all('users'); // Adjust table name if different
    }

    public function create_employee($data)
    {
        $data['password'] = password_hash('default123', PASSWORD_BCRYPT);
        $data['role'] = 'employee';
        $data['username'] = strtolower($data['first_name'] . '.' . $data['last_name']);
        return $this->db->insert('users', $data);
    }

    public function update_employee($id, $data)
    {
        if (isset($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);
        }
        return $this->db->where('id', $id)->update('users', $data);
    }

    public function delete_employee($id)
    {
        return $this->db->delete('users', ['id' => $id]);
    }

    public function get_designations()
    {
        return $this->db->get('designations')->result_array();
    }
    public function get_total_designations()
    {
        return $this->db->count_all('designations');
    }

    // public function create_designation($name) {
    //     return $this->db->insert('designations', ['name' => $name]);
    // }

    public function get_departments()
    {
        return $this->db->get('departments')->result_array();
    }

    public function get_total_departments()
    {
        return $this->db->count_all('departments');
    }

    // public function create_department($name) {
    //     return $this->db->insert('departments', ['name' => $name]);
    // }

    public function is_designation_exists($name)
    {
        $this->db->where('name', $name);
        $query = $this->db->get('designations');
        return $query->num_rows() > 0;
    }

    public function create_designation($name)
    {
        if (!$this->is_designation_exists($name)) {
            return $this->db->insert('designations', ['name' => $name]);
        }
        return false;
    }

    public function delete_designation($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('designations');
    }

    public function is_department_exists($name)
    {
        $this->db->where('name', $name);
        $query = $this->db->get('departments');
        return $query->num_rows() > 0;
    }

    public function create_department($name)
    {
        if (!$this->is_department_exists($name)) {
            return $this->db->insert('departments', ['name' => $name]);
        }
        return false;
    }

    public function delete_department($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('departments');
    }

    // public function get_all_employees()
    // {
    //     $this->db->select('e.*, d.name as department_name, des.name as designation_name');
    //     $this->db->from('employees e');
    //     $this->db->join('departments d', 'e.department_id = d.id', 'left');
    //     $this->db->join('designations des', 'e.designation_id = des.id', 'left');
    //     $query = $this->db->get();
    //     return $query->result_array();
    // }

    // public function get_departments()
    // {
    //     $query = $this->db->get('departments');
    //     return $query->result_array();
    // }

    // public function get_designations()
    // {
    //     $query = $this->db->get('designations');
    //     return $query->result_array();
    // }
    
}