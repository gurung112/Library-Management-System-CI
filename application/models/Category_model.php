<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Category_model extends CI_Model {

    private $table = 'categories';

    // Get all categories (newest first)
    public function get_all() {
        return $this->db->order_by('created_at', 'DESC')
                        ->get($this->table)
                        ->result();
    }

    // Get one category by ID
    public function get_by_id($id) {
        return $this->db->get_where($this->table, ['id' => $id])
                        ->row();
    }

    // Insert new category
    public function insert($data) {
        return $this->db->insert($this->table, $data);
    }

    // Update existing category
    public function update($id, $data) {
        return $this->db->where('id', $id)
                        ->update($this->table, $data);
    }

    // Delete category
    public function delete($id) {
        return $this->db->where('id', $id)
                        ->delete($this->table);
    }

    // Count total categories
    public function count_all() {
        return $this->db->count_all($this->table);
    }
}