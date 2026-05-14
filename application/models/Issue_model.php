<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Issue_model extends CI_Model {

    private $table = 'issued_books';

    // ─────────────────────────────────────────
    // Get all issued books with user + book info
    // ─────────────────────────────────────────
    public function get_all_issued() {
        return $this->db
            ->select('issued_books.*,
                      users.name   as user_name,
                      users.email  as user_email,
                      books.title  as book_title,
                      books.author as book_author')
            ->from($this->table)
            ->join('users', 'users.id = issued_books.user_id', 'left')
            ->join('books', 'books.id = issued_books.book_id', 'left')
            ->order_by('issued_books.created_at', 'DESC')
            ->get()
            ->result();
    }

    // ─────────────────────────────────────────
    // Get issued books for one specific user
    // ─────────────────────────────────────────
    public function get_by_user($user_id) {
        return $this->db
            ->select('issued_books.*,
                      books.title     as book_title,
                      books.author    as book_author,
                      categories.name as category_name')
            ->from($this->table)
            ->join('books', 'books.id = issued_books.book_id', 'left')
            ->join('categories', 'categories.id = books.category_id', 'left')
            ->where('issued_books.user_id', $user_id)
            ->order_by('issued_books.created_at', 'DESC')
            ->get()
            ->result();
    }

    // ─────────────────────────────────────────
    // Get single issue record by ID
    // ─────────────────────────────────────────
    public function get_by_id($id) {
        return $this->db
            ->select('issued_books.*,
                      users.name   as user_name,
                      books.title  as book_title,
                      books.author as book_author')
            ->from($this->table)
            ->join('users', 'users.id = issued_books.user_id', 'left')
            ->join('books', 'books.id = issued_books.book_id', 'left')
            ->where('issued_books.id', $id)
            ->get()
            ->row();
    }

    // ─────────────────────────────────────────
    // Check if user already has this book issued
    // ─────────────────────────────────────────
    public function already_issued($user_id, $book_id) {
        return $this->db
            ->where('user_id', $user_id)
            ->where('book_id', $book_id)
            ->where('status', 'issued')
            ->count_all_results($this->table) > 0;
    }

    // ─────────────────────────────────────────
    // Issue a book (create new record)
    // ─────────────────────────────────────────
    public function issue_book($data) {
        return $this->db->insert($this->table, $data);
    }

    // ─────────────────────────────────────────
    // Return a book (update record)
    // ─────────────────────────────────────────
    public function return_book($id) {
        return $this->db
            ->where('id', $id)
            ->update($this->table, [
                'status'      => 'returned',
                'return_date' => date('Y-m-d')
            ]);
    }

    // ─────────────────────────────────────────
    // Count currently issued books for a user
    // ─────────────────────────────────────────
    public function count_issued_by_user($user_id) {
        return $this->db
            ->where('user_id', $user_id)
            ->where('status', 'issued')
            ->count_all_results($this->table);
    }

    // ─────────────────────────────────────────
    // Get recent issued books (for dashboard)
    // ─────────────────────────────────────────
    public function get_recent($limit = 5) {
        return $this->db
            ->select('issued_books.*,
                      users.name  as user_name,
                      books.title as book_title')
            ->from($this->table)
            ->join('users', 'users.id = issued_books.user_id', 'left')
            ->join('books', 'books.id = issued_books.book_id', 'left')
            ->order_by('issued_books.created_at', 'DESC')
            ->limit($limit)
            ->get()
            ->result();
    }
}