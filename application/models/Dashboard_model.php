<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard_model extends CI_Model {

    // Total number of books
    public function total_books() {
        return $this->db->count_all('books');
    }

    // Total registered users (excluding admins)
    public function total_users() {
        return $this->db->where('role', 'user')
                        ->count_all_results('users');
    }

    // Total issued books (currently out)
    public function total_issued() {
        return $this->db->where('status', 'issued')
                        ->count_all_results('issued_books');
    }

    // Total available books (sum of available_quantity)
    public function total_available() {
        $query = $this->db->select_sum('available_quantity')
                          ->get('books');
        $row = $query->row();
        return $row->available_quantity ?? 0;
    }

}