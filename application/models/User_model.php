<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function register($data) {
        return $this->db->insert('users', $data);
    }

    public function login($username, $password) {
        $this->db->where('username', $username);
        $query = $this->db->get('users');

        if ($query->num_rows() == 1) {
            $user = $query->row();
            // Verifikasi password menggunakan password_verify
            if (password_verify($password, $user->password)) {
                return $user;
            }
        }
        return false;
    }

    /**
     * Menghitung total seluruh pengguna yang terdaftar.
     * Fungsi ini akan digunakan oleh dashboard admin untuk menampilkan statistik.
     * @return int Jumlah total pengguna.
     */
    public function count_all_users() {
        return $this->db->count_all('users');
    }

    /**
     * Mengambil semua data pengguna dari database.
     * Fungsi ini akan digunakan oleh halaman manajemen pengguna di dashboard admin.
     * @return array|null Objek array berisi data pengguna atau null jika tidak ada.
     */
    public function get_all_users() {
        $query = $this->db->get('users');
        return $query->result();
    }
}