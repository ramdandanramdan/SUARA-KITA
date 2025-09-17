<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Aspirasi_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }
    
    // Fungsi untuk mendapatkan aspirasi berdasarkan user_id
    public function get_aspirasi_by_user_id($user_id) {
        $this->db->where('user_id', $user_id);
        $this->db->order_by('created_at', 'DESC');
        $query = $this->db->get('aspirasi');
        return $query->result();
    }
    
    // Fungsi untuk menyimpan aspirasi
    public function submit_aspirasi($data) {
        return $this->db->insert('aspirasi', $data);
    }
    
    // Fungsi untuk mendapatkan semua aspirasi
    public function get_all_aspirasi() {
        $this->db->select('aspirasi.*, users.nama AS user_nama, users.username AS user_username');
        $this->db->from('aspirasi');
        $this->db->join('users', 'aspirasi.user_id = users.id');
        $this->db->order_by('aspirasi.created_at', 'DESC');
        $query = $this->db->get();
        return $query->result();
    }

    // Fungsi untuk mendapatkan detail aspirasi berdasarkan ID
    public function get_aspirasi_by_id($id) {
        $this->db->select('aspirasi.*, users.nama AS user_nama, users.email AS user_email, users.username AS user_username');
        $this->db->from('aspirasi');
        $this->db->join('users', 'aspirasi.user_id = users.id');
        $this->db->where('aspirasi.id', $id);
        $query = $this->db->get();
        return $query->row();
    }
    
    // Fungsi untuk memperbarui semua data aspirasi
    public function update_aspirasi($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('aspirasi', $data);
    }

    // Fungsi untuk menghapus aspirasi
    public function delete_aspirasi($id) {
        $this->db->where('id', $id);
        return $this->db->delete('aspirasi');
    }

    // Fungsi baru: Mendapatkan aspirasi berdasarkan ID dan ID Pengguna untuk keamanan
    public function get_aspirasi_by_id_and_user($id, $user_id) {
        $this->db->where('id', $id);
        $this->db->where('user_id', $user_id);
        return $this->db->get('aspirasi')->row();
    }

    // --- Fungsi-fungsi baru untuk Halaman Statistik ADMIN ---

    /**
     * Menghitung total seluruh aspirasi di sistem.
     * @return int Jumlah total aspirasi.
     */
    public function count_all_aspirasi() {
        return $this->db->count_all('aspirasi');
    }

    /**
     * Menghitung jumlah aspirasi berdasarkan status (contoh: 'diproses', 'selesai').
     * @param string $status Status aspirasi.
     * @return int Jumlah aspirasi dengan status tertentu.
     */
    public function count_aspirasi_by_status($status) {
        $this->db->where('status', $status);
        return $this->db->count_all_results('aspirasi');
    }

    // --- Fungsi-fungsi lama yang sudah ada ---
    // (Tidak diubah, hanya dipindahkan ke bawah agar lebih rapi)

    /**
     * Mengambil statistik aspirasi (total, diproses, selesai) untuk pengguna tertentu.
     * @param int $user_id ID pengguna
     * @return array Mengembalikan array asosiatif dengan total, diproses, dan selesai.
     */
    public function get_user_aspirasi_stats($user_id) {
        $stats = [
            'total_aspirasi'    => 0,
            'aspirasi_diproses' => 0,
            'aspirasi_selesai'  => 0,
        ];

        // Total aspirasi
        $this->db->where('user_id', $user_id);
        $stats['total_aspirasi'] = $this->db->count_all_results('aspirasi');

        // Aspirasi dengan status 'diproses'
        $this->db->where('user_id', $user_id);
        $this->db->where('status', 'diproses');
        $stats['aspirasi_diproses'] = $this->db->count_all_results('aspirasi');

        // Aspirasi dengan status 'selesai'
        $this->db->where('user_id', $user_id);
        $this->db->where('status', 'selesai');
        $stats['aspirasi_selesai'] = $this->db->count_all_results('aspirasi');
        
        return $stats;
    }

    /**
     * Mengambil jumlah aspirasi per kategori untuk pengguna tertentu.
     * @param int $user_id ID pengguna
     * @return array Mengembalikan array objek dengan 'sub_kategori' dan 'count'.
     */
    public function get_aspirasi_counts_by_category($user_id) {
        $this->db->select('sub_kategori, COUNT(*) as count');
        $this->db->from('aspirasi');
        $this->db->where('user_id', $user_id);
        $this->db->group_by('sub_kategori');
        $this->db->order_by('count', 'DESC');
        $query = $this->db->get();
        return $query->result();
    }

    /**
     * Mengambil daftar aspirasi terbaru untuk pengguna tertentu (limit 10).
     * @param int $user_id ID pengguna
     * @return array Mengembalikan array objek aspirasi terbaru.
     */
    public function get_latest_aspirasi_by_user($user_id, $limit = 10) {
        $this->db->where('user_id', $user_id);
        $this->db->order_by('created_at', 'DESC');
        $this->db->limit($limit);
        $query = $this->db->get('aspirasi');
        return $query->result();
    }
}