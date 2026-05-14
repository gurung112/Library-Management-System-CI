<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('User_model');
    }

    public function login() {

        // If user is already logged in, redirect them away
        if ($this->session->userdata('user_id')) {
            $this->redirect_by_role();
            return;
        }

        // If form was submitted (POST request)
        if ($this->input->post()) {

            // Form validation rules
            $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
            $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');

            if ($this->form_validation->run() === FALSE) {
                // Validation failed - reload form with errors
                $this->load->view('auth/login');
            } else {
                // Validation passed - check credentials
                $email    = $this->input->post('email', TRUE);   
                $password = $this->input->post('password', TRUE);

                $user = $this->User_model->get_user_by_email($email);

                if ($user && password_verify($password, $user->password)) {
                    // Password matches - set session data
                    $session_data = [
                        'user_id'   => $user->id,
                        'user_name' => $user->name,
                        'user_email'=> $user->email,
                        'user_role' => $user->role,
                        'logged_in' => TRUE
                    ];
                    $this->session->set_userdata($session_data);

                    // Redirect based on role
                    $this->redirect_by_role();

                } else {
                    // Wrong email or password
                    $this->session->set_flashdata('error', 'Invalid email or password.');
                    $this->load->view('auth/login');
                }
            }

        } else {
            // Just a GET request - show the login form
            $this->load->view('auth/login');
        }
    }

    public function register() {

        if ($this->session->userdata('user_id')) {
            $this->redirect_by_role();
            return;
        }

        if ($this->input->post()) {

            $this->form_validation->set_rules('name', 'Name', 'required|min_length[2]|max_length[100]');
            $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
            $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
            $this->form_validation->set_rules('confirm_password', 'Confirm Password', 'required|matches[password]');

            if ($this->form_validation->run() === FALSE) {
                $this->load->view('auth/register');
            } else {
                $email = $this->input->post('email', TRUE);

                $data = [
                    'name'     => $this->input->post('name', TRUE),
                    'email'    => $email,
                    'password' => password_hash(
                                    $this->input->post('password', TRUE),
                                    PASSWORD_DEFAULT
                                  ),
                    'role'     => 'user' 
                ];

                $this->User_model->register_user($data);
                $this->session->set_flashdata('success', 'Account created! Please login.');
                redirect('auth/login');
                
            }

        } else {
            $this->load->view('auth/register');
        }
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('auth/login');
    }

    private function redirect_by_role() {
        $role = $this->session->userdata('user_role');
        if ($role === 'admin') {
            redirect('admin/dashboard');
        } else {
            redirect('user/dashboard');
        }
    }

}