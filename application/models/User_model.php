<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    private $table = 'users';

    // Find a user by their email address
    public function get_user_by_email($email) {
        $query = $this->db->get_where($this->table, ['email' => $email]);
        return $query->row(); 
    }

    // Insert a new user into the database
    public function register_user($data) {
        return $this->db->insert($this->table, $data);
    }

    // Check if email already exists (for registration)
    public function email_exists($email) {
        $query = $this->db->get_where($this->table, ['email' => $email]);
        return $query->num_rows() > 0; 
    }


    // Get all regular users (not admins)
    public function get_all_users() {
        return $this->db
            ->where('role', 'user')
            ->order_by('created_at', 'DESC')
            ->get('users')
            ->result();
    }

    // Get one user by ID
    public function get_by_id($id) {
        return $this->db
            ->get_where('users', ['id' => $id])
            ->row();
    }

    // Delete user by ID
    public function delete_user($id) {
        return $this->db
            ->where('id', $id)
            ->delete('users');
    }

    // Update user profile
    public function update_user($id, $data) {
        return $this->db
            ->where('id', $id)
            ->update('users', $data);
    }

}