<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard_model extends CI_Model {


    public function total_books() {
        return $this->db->count_all('books');
    }

    public function total_users() {
        return $this->db->where('role', 'user')
                        ->count_all_results('users');
    }


    public function total_issued() {
        return $this->db->where('status', 'issued')
                        ->count_all_results('issued_books');
    }


    public function total_available() {
        $query = $this->db->select_sum('available_quantity')
                          ->get('books');
        $row = $query->row();
        return $row->available_quantity ?? 0;
    }

}