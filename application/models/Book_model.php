<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Book_model extends CI_Model {

    private $table = 'books';


    public function get_all() {
        return $this->db
            ->select('books.*, categories.name as category_name')
            ->from('books')
            ->join('categories', 'categories.id = books.category_id', 'left')
            ->order_by('books.created_at', 'DESC')
            ->get()
            ->result();
    }


    public function search($keyword = '', $category_id = '') {
        $this->db
            ->select('books.*, categories.name as category_name')
            ->from('books')
            ->join('categories', 'categories.id = books.category_id', 'left');

        if (!empty($keyword)) {
            $this->db->group_start()
                     ->like('books.title', $keyword)
                     ->or_like('books.author', $keyword)
                     ->or_like('books.isbn', $keyword)
                     ->group_end();
        }

        if (!empty($category_id)) {
            $this->db->where('books.category_id', $category_id);
        }

        return $this->db->order_by('books.created_at', 'DESC')
                        ->get()
                        ->result();
    }

    public function get_by_id($id) {
        return $this->db
            ->select('books.*, categories.name as category_name')
            ->from('books')
            ->join('categories', 'categories.id = books.category_id', 'left')
            ->where('books.id', $id)
            ->get()
            ->row();
    }


    public function insert($data) {
        return $this->db->insert($this->table, $data);
    }


    public function update($id, $data) {
        return $this->db->where('id', $id)
                        ->update($this->table, $data);
    }


    public function delete($id) {
        return $this->db->where('id', $id)
                        ->delete($this->table);
    }


    public function decrease_quantity($id) {
        return $this->db->set('available_quantity', 'available_quantity - 1', FALSE)
                        ->where('id', $id)
                        ->where('available_quantity >', 0)
                        ->update($this->table);
    }


    public function increase_quantity($id) {
        return $this->db->set('available_quantity', 'available_quantity + 1', FALSE)
                        ->where('id', $id)
                        ->update($this->table);
    }
}