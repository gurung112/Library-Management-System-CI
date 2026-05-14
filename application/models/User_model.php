<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    private $table = 'users';


    public function get_user_by_email($email) {
        $query = $this->db->get_where($this->table, ['email' => $email]);
        return $query->row(); 
    }


    public function register_user($data) {
        return $this->db->insert($this->table, $data);
    }


    public function email_exists($email) {
        $query = $this->db->get_where($this->table, ['email' => $email]);
        return $query->num_rows() > 0; 
    }



    public function get_all_users() {
        return $this->db
            ->where('role', 'user')
            ->order_by('created_at', 'DESC')
            ->get('users')
            ->result();
    }


    public function get_by_id($id) {
        return $this->db
            ->get_where('users', ['id' => $id])
            ->row();
    }

    public function delete_user($id) {
        return $this->db
            ->where('id', $id)
            ->delete('users');
    }


    public function update_user($id, $data) {
        return $this->db
            ->where('id', $id)
            ->update('users', $data);
    }

}