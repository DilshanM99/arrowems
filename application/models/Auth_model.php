<?php
class Auth_model extends CI_Model {
    public function register($data) {
        $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);
        return $this->db->insert('users', $data);
    }

    public function login($username, $password) {
        $user = $this->db->get_where('users', ['username' => $username])->row_array();
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }

    public function get_user_by_email($email) {
        return $this->db->get_where('users', ['username' => $email])->row_array();
    }

    public function update_password($id, $new_password) {
        $hashed = password_hash($new_password, PASSWORD_BCRYPT);
        $this->db->where('id', $id)->update('users', ['password' => $hashed]);
    }
}