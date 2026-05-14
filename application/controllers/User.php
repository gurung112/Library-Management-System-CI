<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends CI_Controller {

    public function __construct() {
        parent::__construct();

        // 🔒 Auth guard — must be logged in as 'user'
        if (!$this->session->userdata('logged_in') ||
             $this->session->userdata('user_role') !== 'user') {
            redirect('auth/login');
        }

        $this->load->model('Book_model');
        $this->load->model('Category_model');
        $this->load->model('Issue_model');
        $this->load->model('User_model');
        $this->load->model('Request_model');
    }

    // ═══════════════════════════════════════════
    // DASHBOARD
    // ═══════════════════════════════════════════
    public function dashboard() {
        $user_id = $this->session->userdata('user_id');

        $data['title']         = 'My Dashboard';
        $data['borrowed_count'] = $this->Issue_model->count_issued_by_user($user_id);
        $data['recent_books']  = $this->Issue_model->get_by_user($user_id);

        $this->load->view('user/layout/header', $data);
        $this->load->view('user/dashboard', $data);
        $this->load->view('user/layout/footer');
    }

    // ═══════════════════════════════════════════
    // BROWSE BOOKS
    // ═══════════════════════════════════════════
    public function browse_books() {
        $keyword     = $this->input->get('keyword', TRUE);
        $category_id = $this->input->get('category_id', TRUE);

        $data['books'] = (!empty($keyword) || !empty($category_id))
            ? $this->Book_model->search($keyword, $category_id)
            : $this->Book_model->get_all();

        $data['title']             = 'Browse Books';
        $data['categories']        = $this->Category_model->get_all();
        $data['keyword']           = $keyword;
        $data['selected_category'] = $category_id;

        $this->load->view('user/layout/header', $data);
        $this->load->view('user/browse_books', $data);
        $this->load->view('user/layout/footer');
    }

    // ═══════════════════════════════════════════
    // MY BORROWED BOOKS
    // ═══════════════════════════════════════════
    public function my_books() {
        $user_id = $this->session->userdata('user_id');

        $data['title']        = 'My Borrowed Books';
        $data['issued_books'] = $this->Issue_model->get_by_user($user_id);

        $this->load->view('user/layout/header', $data);
        $this->load->view('user/my_books', $data);
        $this->load->view('user/layout/footer');
    }

    // ═══════════════════════════════════════════
    // PROFILE
    // ═══════════════════════════════════════════
    public function profile() {
        $user_id = $this->session->userdata('user_id');
        $user    = $this->User_model->get_by_id($user_id);

        $data['title'] = 'My Profile';
        $data['user']  = $user;

        if ($this->input->post()) {

            $this->form_validation->set_rules('name',  'Name',  'required|min_length[2]|max_length[100]');
            $this->form_validation->set_rules('email', 'Email', 'required|valid_email');

            // Only validate password if they typed something
            if ($this->input->post('new_password')) {
                $this->form_validation->set_rules(
                    'new_password',
                    'New Password',
                    'min_length[6]'
                );
                $this->form_validation->set_rules(
                    'confirm_password',
                    'Confirm Password',
                    'matches[new_password]'
                );
            }

            if ($this->form_validation->run() === FALSE) {
                $this->load->view('user/layout/header', $data);
                $this->load->view('user/profile', $data);
                $this->load->view('user/layout/footer');
            } else {

                $update_data = [
                    'name'  => $this->input->post('name', TRUE),
                    'email' => $this->input->post('email', TRUE),
                ];

                // Only update password if they provided one
                if ($this->input->post('new_password')) {
                    $update_data['password'] = password_hash(
                        $this->input->post('new_password', TRUE),
                        PASSWORD_DEFAULT
                    );
                }

                $this->User_model->update_user($user_id, $update_data);

                // Update session name in case it changed
                $this->session->set_userdata('user_name', $update_data['name']);
                $this->session->set_userdata('user_email', $update_data['email']);

                $this->session->set_flashdata('success', 'Profile updated successfully!');
                redirect('user/profile');
            }

        } else {
            $this->load->view('user/layout/header', $data);
            $this->load->view('user/profile', $data);
            $this->load->view('user/layout/footer');
        }
    }


    // ═══════════════════════════════════════════
    // REQUEST A BOOK
    // ═══════════════════════════════════════════
    public function request_book($book_id = NULL) {

        if (!$book_id) {
            redirect('user/browse_books');
        }

        $user_id = $this->session->userdata('user_id');
        $book    = $this->Book_model->get_by_id($book_id);

        // Book doesn't exist
        if (!$book) {
            $this->session->set_flashdata('error', 'Book not found.');
            redirect('user/browse_books');
        }

        // Book not available
        if ($book->available_quantity < 1) {
            $this->session->set_flashdata('error', 'Sorry, this book is currently not available.');
            redirect('user/browse_books');
        }

        // Already requested or currently issued
        if ($this->Request_model->already_requested($user_id, $book_id)) {
            $this->session->set_flashdata('error', 'You already have a pending or approved request for this book.');
            redirect('user/browse_books');
        }

        // Check if user already has this book issued
        if ($this->Issue_model->already_issued($user_id, $book_id)) {
            $this->session->set_flashdata('error', 'You already have this book issued.');
            redirect('user/browse_books');
        }

        // All checks passed — create the request
        $this->Request_model->create([
            'user_id'      => $user_id,
            'book_id'      => $book_id,
            'status'       => 'pending',
            'request_date' => date('Y-m-d'),
        ]);

        $this->session->set_flashdata('success', 'Request submitted! Please wait for admin approval.');
        redirect('user/my_requests');
    }

    // ═══════════════════════════════════════════
    // MY REQUESTS
    // ═══════════════════════════════════════════
    public function my_requests() {
        $user_id = $this->session->userdata('user_id');

        $data['title']    = 'My Book Requests';
        $data['requests'] = $this->Request_model->get_by_user($user_id);

        $this->load->view('user/layout/header', $data);
        $this->load->view('user/my_requests', $data);
        $this->load->view('user/layout/footer');
    }

    // ═══════════════════════════════════════════
    // CANCEL REQUEST (by user)
    // ═══════════════════════════════════════════
    public function cancel_request($id = NULL) {
        if (!$id) { redirect('user/my_requests'); }

        $user_id = $this->session->userdata('user_id');
        $request = $this->Request_model->get_by_id($id);

        // Security: make sure this request belongs to this user
        if (!$request || $request->user_id != $user_id) {
            $this->session->set_flashdata('error', 'Request not found.');
            redirect('user/my_requests');
        }

        // Can only cancel pending requests
        if ($request->status !== 'pending') {
            $this->session->set_flashdata('error', 'Only pending requests can be cancelled.');
            redirect('user/my_requests');
        }

        $this->Request_model->delete($id);
        $this->session->set_flashdata('success', 'Request cancelled successfully.');
        redirect('user/my_requests');
    }
}