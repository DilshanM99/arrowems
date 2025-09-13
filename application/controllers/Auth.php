<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('Auth_model');
        $this->load->helper('cookie');
    }

    public function index() {
        $this->load->view('auth/login');
    }

    public function login() {
        $this->form_validation->set_rules('username', 'Username', 'required|trim');
        $this->form_validation->set_rules('password', 'Password', 'required|trim');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('auth/login');
        } else {
            $username = $this->input->post('username');
            $password = $this->input->post('password');
            $remember = $this->input->post('remember');

            $user = $this->Auth_model->login($username, $password);
            if ($user) {
                $this->session->set_userdata('user', $user);
                if ($remember) {
                    set_cookie('remember_me', $username, time() + 3600 * 24 * 30);
                }
                redirect('dashboard');
            } else {
                $this->session->set_flashdata('error', 'Invalid credentials');
                redirect('auth');
            }
        }
    }

    public function signup() {
        $this->form_validation->set_rules('username', 'Username/Email', 'required|trim|is_unique[users.username]');
        $this->form_validation->set_rules('password', 'Password', 'required|trim|min_length[8]');
        $this->form_validation->set_rules('confirm_password', 'Confirm Password', 'required|matches[password]');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('auth/signup');
        } else {
            $data = [
                'username' => $this->input->post('username'),
                'password' => $this->input->post('password'),
                'role' => 'employee'
            ];
            if ($this->Auth_model->register($data)) {
                $this->session->set_flashdata('success', 'Registered successfully. Please login.');
                redirect('auth');
            } else {
                $this->session->set_flashdata('error', 'Registration failed');
                redirect('auth/signup');
            }
        }
    }

    public function forgot_password() {
        $this->form_validation->set_rules('username', 'Email', 'required|trim');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('auth/forgot_password');
        } else {
            $email = $this->input->post('username');
            $user = $this->Auth_model->get_user_by_email($email);
            if ($user) {
                $new_pw = 'default123';
                $this->Auth_model->update_password($user['id'], $new_pw);
                $this->session->set_flashdata('success', 'Password reset to ' . $new_pw . '. Check email in real app.');
                redirect('auth');
            } else {
                $this->session->set_flashdata('error', 'Email not found');
                redirect('auth/forgot_password');
            }
        }
    }

    public function logout() {
        $this->session->unset_userdata('user');
        delete_cookie('remember_me');
        redirect('auth');
    }
}