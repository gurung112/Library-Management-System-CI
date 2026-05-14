<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Request_model extends CI_Model {

    private $table = 'book_requests';

    // ─────────────────────────────────────────
    // Get all requests (for admin)
    // ─────────────────────────────────────────
    public function get_all() {
        return $this->db
            ->select('book_requests.*,
                      users.name    as user_name,
                      users.email   as user_email,
                      books.title   as book_title,
                      books.author  as book_author,
                      books.available_quantity')
            ->from($this->table)
            ->join('users', 'users.id = book_requests.user_id', 'left')
            ->join('books', 'books.id = book_requests.book_id', 'left')
            ->order_by('book_requests.created_at', 'DESC')
            ->get()
            ->result();
    }

    // ─────────────────────────────────────────
    // Get requests by user (for user panel)
    // ─────────────────────────────────────────
    public function get_by_user($user_id) {
        return $this->db
            ->select('book_requests.*,
                      books.title  as book_title,
                      books.author as book_author,
                      categories.name as category_name')
            ->from($this->table)
            ->join('books', 'books.id = book_requests.book_id', 'left')
            ->join('categories', 'categories.id = books.category_id', 'left')
            ->where('book_requests.user_id', $user_id)
            ->order_by('book_requests.created_at', 'DESC')
            ->get()
            ->result();
    }

    // ─────────────────────────────────────────
    // Get single request by ID
    // ─────────────────────────────────────────
    public function get_by_id($id) {
        return $this->db
            ->select('book_requests.*,
                      users.name   as user_name,
                      books.title  as book_title,
                      books.author as book_author,
                      books.available_quantity')
            ->from($this->table)
            ->join('users', 'users.id = book_requests.user_id', 'left')
            ->join('books', 'books.id = book_requests.book_id', 'left')
            ->where('book_requests.id', $id)
            ->get()
            ->row();
    }

    // ─────────────────────────────────────────
    // Check if user already has pending/approved
    // request for this book
    // ─────────────────────────────────────────
    public function already_requested($user_id, $book_id) {
        return $this->db
            ->where('user_id', $user_id)
            ->where('book_id', $book_id)
            ->where_in('status', ['pending', 'approved'])
            ->count_all_results($this->table) > 0;
    }

    // ─────────────────────────────────────────
    // Create new request
    // ─────────────────────────────────────────
    public function create($data) {
        return $this->db->insert($this->table, $data);
    }

    // ─────────────────────────────────────────
    // Update request status
    // ─────────────────────────────────────────
    public function update_status($id, $status) {
        return $this->db
            ->where('id', $id)
            ->update($this->table, ['status' => $status]);
    }

    // ─────────────────────────────────────────
    // Count pending requests (for admin badge)
    // ─────────────────────────────────────────
    public function count_pending() {
        return $this->db
            ->where('status', 'pending')
            ->count_all_results($this->table);
    }

    // ─────────────────────────────────────────
    // Delete a request
    // ─────────────────────────────────────────
    public function delete($id) {
        return $this->db
            ->where('id', $id)
            ->delete($this->table);
    }
}