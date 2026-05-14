<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

    public function __construct() {
        parent::__construct();

        if (!$this->session->userdata('logged_in') ||
             $this->session->userdata('user_role') !== 'admin') {
            redirect('auth/login');
        }

        $this->load->model('Dashboard_model');
        $this->load->model('Category_model');
        $this->load->model('Book_model');
        $this->load->model('User_model');
        $this->load->model('Issue_model');
        $this->load->model('Request_model');   
    }

    // ═══════════════════════════════════════════
    // DASHBOARD
    // ═══════════════════════════════════════════
    public function dashboard() {
        $data['title']           = 'Dashboard';
        $data['total_books']     = $this->Dashboard_model->total_books();
        $data['total_users']     = $this->Dashboard_model->total_users();
        $data['total_issued']    = $this->Dashboard_model->total_issued();
        $data['total_available'] = $this->Dashboard_model->total_available();
        $data['recent_issued']   = $this->Issue_model->get_recent(5);

        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/dashboard', $data);
        $this->load->view('admin/layout/footer');
    }

    // ═══════════════════════════════════════════
    // CATEGORIES
    // ═══════════════════════════════════════════
    public function categories() {
        $data['title']      = 'Categories';
        $data['categories'] = $this->Category_model->get_all();

        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/categories/index', $data);
        $this->load->view('admin/layout/footer');
    }

    public function add_category() {
        $data['title'] = 'Add Category';

        if ($this->input->post()) {
            $this->form_validation->set_rules('name', 'Category Name', 'required|min_length[2]|max_length[100]');

            if ($this->form_validation->run() === FALSE) {
                $this->load->view('admin/layout/header', $data);
                $this->load->view('admin/categories/add', $data);
                $this->load->view('admin/layout/footer');
            } else {
                $this->Category_model->insert([
                    'name' => $this->input->post('name', TRUE)
                ]);
                $this->session->set_flashdata('success', 'Category added successfully!');
                redirect('admin/categories');
            }
        } else {
            $this->load->view('admin/layout/header', $data);
            $this->load->view('admin/categories/add', $data);
            $this->load->view('admin/layout/footer');
        }
    }

    public function edit_category($id = NULL) {
        if (!$id) { redirect('admin/categories'); }

        $category = $this->Category_model->get_by_id($id);
        if (!$category) {
            $this->session->set_flashdata('error', 'Category not found.');
            redirect('admin/categories');
        }

        $data['title']    = 'Edit Category';
        $data['category'] = $category;

        if ($this->input->post()) {
            $this->form_validation->set_rules('name', 'Category Name', 'required|min_length[2]|max_length[100]');

            if ($this->form_validation->run() === FALSE) {
                $this->load->view('admin/layout/header', $data);
                $this->load->view('admin/categories/edit', $data);
                $this->load->view('admin/layout/footer');
            } else {
                $this->Category_model->update($id, [
                    'name' => $this->input->post('name', TRUE)
                ]);
                $this->session->set_flashdata('success', 'Category updated successfully!');
                redirect('admin/categories');
            }
        } else {
            $this->load->view('admin/layout/header', $data);
            $this->load->view('admin/categories/edit', $data);
            $this->load->view('admin/layout/footer');
        }
    }

    public function delete_category($id = NULL) {
        if (!$id) { redirect('admin/categories'); }
        $this->Category_model->delete($id);
        $this->session->set_flashdata('success', 'Category deleted.');
        redirect('admin/categories');
    }

    // ═══════════════════════════════════════════
    // BOOKS
    // ═══════════════════════════════════════════
    public function books() {
        $keyword     = $this->input->get('keyword', TRUE);
        $category_id = $this->input->get('category_id', TRUE);

        $data['books'] = (!empty($keyword) || !empty($category_id))
            ? $this->Book_model->search($keyword, $category_id)
            : $this->Book_model->get_all();

        $data['title']             = 'Books';
        $data['categories']        = $this->Category_model->get_all();
        $data['keyword']           = $keyword;
        $data['selected_category'] = $category_id;

        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/books/index', $data);
        $this->load->view('admin/layout/footer');
    }

    public function add_book() {
        $data['title']      = 'Add Book';
        $data['categories'] = $this->Category_model->get_all();

        if ($this->input->post()) {
            $this->form_validation->set_rules('title',       'Title',    'required|max_length[200]');
            $this->form_validation->set_rules('author',      'Author',   'required|max_length[100]');
            $this->form_validation->set_rules('category_id', 'Category', 'required|is_natural_no_zero');
            $this->form_validation->set_rules('quantity',    'Quantity', 'required|is_natural_no_zero');

            if ($this->form_validation->run() === FALSE) {
                $this->load->view('admin/layout/header', $data);
                $this->load->view('admin/books/add', $data);
                $this->load->view('admin/layout/footer');
            } else {
                $qty = (int) $this->input->post('quantity', TRUE);
                $this->Book_model->insert([
                    'category_id'        => $this->input->post('category_id', TRUE),
                    'title'              => $this->input->post('title', TRUE),
                    'author'             => $this->input->post('author', TRUE),
                    'isbn'               => $this->input->post('isbn', TRUE),
                    'quantity'           => $qty,
                    'available_quantity' => $qty,
                ]);
                $this->session->set_flashdata('success', 'Book added successfully!');
                redirect('admin/books');
            }
        } else {
            $this->load->view('admin/layout/header', $data);
            $this->load->view('admin/books/add', $data);
            $this->load->view('admin/layout/footer');
        }
    }

    public function edit_book($id = NULL) {
        if (!$id) { redirect('admin/books'); }

        $book = $this->Book_model->get_by_id($id);
        if (!$book) {
            $this->session->set_flashdata('error', 'Book not found.');
            redirect('admin/books');
        }

        $data['title']      = 'Edit Book';
        $data['book']       = $book;
        $data['categories'] = $this->Category_model->get_all();

        if ($this->input->post()) {
            $this->form_validation->set_rules('title',       'Title',    'required|max_length[200]');
            $this->form_validation->set_rules('author',      'Author',   'required|max_length[100]');
            $this->form_validation->set_rules('category_id', 'Category', 'required|is_natural_no_zero');
            $this->form_validation->set_rules('quantity',    'Quantity', 'required|is_natural_no_zero');

            if ($this->form_validation->run() === FALSE) {
                $this->load->view('admin/layout/header', $data);
                $this->load->view('admin/books/edit', $data);
                $this->load->view('admin/layout/footer');
            } else {
                $new_qty      = (int) $this->input->post('quantity', TRUE);
                $issued_count = $book->quantity - $book->available_quantity;
                $new_available = max(0, $new_qty - $issued_count);

                $this->Book_model->update($id, [
                    'category_id'        => $this->input->post('category_id', TRUE),
                    'title'              => $this->input->post('title', TRUE),
                    'author'             => $this->input->post('author', TRUE),
                    'isbn'               => $this->input->post('isbn', TRUE),
                    'quantity'           => $new_qty,
                    'available_quantity' => $new_available,
                ]);
                $this->session->set_flashdata('success', 'Book updated successfully!');
                redirect('admin/books');
            }
        } else {
            $this->load->view('admin/layout/header', $data);
            $this->load->view('admin/books/edit', $data);
            $this->load->view('admin/layout/footer');
        }
    }

    public function delete_book($id = NULL) {
        if (!$id) { redirect('admin/books'); }
        $this->Book_model->delete($id);
        $this->session->set_flashdata('success', 'Book deleted.');
        redirect('admin/books');
    }

    // ═══════════════════════════════════════════
    // USER MANAGEMENT
    // ═══════════════════════════════════════════
    public function users() {
        $data['title'] = 'Users';
        $data['users'] = $this->User_model->get_all_users();

        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/users/index', $data);
        $this->load->view('admin/layout/footer');
    }

    public function delete_user($id = NULL) {
        if (!$id) { redirect('admin/users'); }

        // Prevent deleting yourself
        if ($id == $this->session->userdata('user_id')) {
            $this->session->set_flashdata('error', 'You cannot delete your own account.');
            redirect('admin/users');
        }

        $this->User_model->delete_user($id);
        $this->session->set_flashdata('success', 'User deleted successfully.');
        redirect('admin/users');
    }

    // ═══════════════════════════════════════════
    // ISSUE BOOK
    // ═══════════════════════════════════════════
    public function issue_book() {
        $data['title'] = 'Issue Book';
        $data['users'] = $this->User_model->get_all_users();
        $data['books'] = $this->Book_model->get_all();

        if ($this->input->post()) {
            $this->form_validation->set_rules('user_id',    'User',       'required|is_natural_no_zero');
            $this->form_validation->set_rules('book_id',    'Book',       'required|is_natural_no_zero');
            $this->form_validation->set_rules('issue_date', 'Issue Date', 'required');
            $this->form_validation->set_rules('due_date',   'Due Date',   'required');

            if ($this->form_validation->run() === FALSE) {
                $this->load->view('admin/layout/header', $data);
                $this->load->view('admin/issue/index', $data);
                $this->load->view('admin/layout/footer');
            } else {
                $user_id = $this->input->post('user_id', TRUE);
                $book_id = $this->input->post('book_id', TRUE);

                // Check 1: Is the book available?
                $book = $this->Book_model->get_by_id($book_id);
                if ($book->available_quantity < 1) {
                    $this->session->set_flashdata('error', 'Sorry, this book is not available.');
                    redirect('admin/issue_book');
                }

                // Check 2: Has user already borrowed this book?
                if ($this->Issue_model->already_issued($user_id, $book_id)) {
                    $this->session->set_flashdata('error', 'This user already has this book issued.');
                    redirect('admin/issue_book');
                }

                // All checks passed — issue the book
                $this->Issue_model->issue_book([
                    'book_id'    => $book_id,
                    'user_id'    => $user_id,
                    'issue_date' => $this->input->post('issue_date', TRUE),
                    'due_date'   => $this->input->post('due_date', TRUE),
                    'status'     => 'issued'
                ]);

                // Reduce available quantity
                $this->Book_model->decrease_quantity($book_id);

                $this->session->set_flashdata('success', 'Book issued successfully!');
                redirect('admin/issued_books');
            }
        } else {
            $this->load->view('admin/layout/header', $data);
            $this->load->view('admin/issue/index', $data);
            $this->load->view('admin/layout/footer');
        }
    }

    // ═══════════════════════════════════════════
    // ISSUED BOOKS LIST
    // ═══════════════════════════════════════════
    public function issued_books() {
        $data['title']         = 'Issued Books';
        $data['issued_books']  = $this->Issue_model->get_all_issued();

        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/issue/issued_books', $data);
        $this->load->view('admin/layout/footer');
    }

    // ═══════════════════════════════════════════
    // RETURN BOOK
    // ═══════════════════════════════════════════
    public function return_book($id = NULL) {
        if (!$id) { redirect('admin/issued_books'); }

        $record = $this->Issue_model->get_by_id($id);

        if (!$record) {
            $this->session->set_flashdata('error', 'Record not found.');
            redirect('admin/issued_books');
        }

        // Only return if currently issued
        if ($record->status === 'returned') {
            $this->session->set_flashdata('error', 'This book has already been returned.');
            redirect('admin/issued_books');
        }

        // Mark as returned
        $this->Issue_model->return_book($id);

        // Increase available quantity back
        $this->Book_model->increase_quantity($record->book_id);

        $this->session->set_flashdata('success', 'Book returned successfully!');
        redirect('admin/issued_books');
    }

    // ═══════════════════════════════════════════
    // BOOK REQUESTS — LIST
    // ═══════════════════════════════════════════
    public function book_requests() {
        $data['title']    = 'Book Requests';
        $data['requests'] = $this->Request_model->get_all();

        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/requests/index', $data);
        $this->load->view('admin/layout/footer');
    }

    // ═══════════════════════════════════════════
    // APPROVE REQUEST
    // ═══════════════════════════════════════════
    public function approve_request($id = NULL) {
        if (!$id) { redirect('admin/book_requests'); }

        $request = $this->Request_model->get_by_id($id);

        if (!$request) {
            $this->session->set_flashdata('error', 'Request not found.');
            redirect('admin/book_requests');
        }

        if ($request->status !== 'pending') {
            $this->session->set_flashdata('error', 'This request has already been processed.');
            redirect('admin/book_requests');
        }

        // Check availability again at approval time
        if ($request->available_quantity < 1) {
            $this->session->set_flashdata('error', 'Cannot approve — book is no longer available.');
            redirect('admin/book_requests');
        }

        // Check if already issued to this user
        if ($this->Issue_model->already_issued($request->user_id, $request->book_id)) {
            $this->session->set_flashdata('error', 'This user already has this book issued.');
            redirect('admin/book_requests');
        }

        // ── Approve: create issue record ──
        $this->Issue_model->issue_book([
            'book_id'    => $request->book_id,
            'user_id'    => $request->user_id,
            'issue_date' => date('Y-m-d'),
            'due_date'   => date('Y-m-d', strtotime('+14 days')),
            'status'     => 'issued'
        ]);

        // Reduce available quantity
        $this->Book_model->decrease_quantity($request->book_id);

        // Mark request as approved
        $this->Request_model->update_status($id, 'approved');

        $this->session->set_flashdata('success', 'Request approved! Book has been issued to the user.');
        redirect('admin/book_requests');
    }

    // ═══════════════════════════════════════════
    // REJECT REQUEST
    // ═══════════════════════════════════════════
    public function reject_request($id = NULL) {
        if (!$id) { redirect('admin/book_requests'); }

        $request = $this->Request_model->get_by_id($id);

        if (!$request) {
            $this->session->set_flashdata('error', 'Request not found.');
            redirect('admin/book_requests');
        }

        if ($request->status !== 'pending') {
            $this->session->set_flashdata('error', 'This request has already been processed.');
            redirect('admin/book_requests');
        }

        $this->Request_model->update_status($id, 'rejected');
        $this->session->set_flashdata('success', 'Request rejected.');
        redirect('admin/book_requests');
    }

}