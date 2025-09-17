<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Menghitung jumlah aspirasi per kategori.
     * @return array Hasil query dengan kategori dan jumlahnya.
     */
    public function get_aspirasi_per_kategori() {
        $this->db->select('kategori, COUNT(id) as total');
        $this->db->group_by('kategori');
        $this->db->order_by('total', 'desc');
        $query = $this->db->get('aspirasi');
        return $query->result_array();
    }

    /**
     * Menghitung jumlah aspirasi per bulan.
     * @return array Hasil query dengan bulan dan jumlahnya.
     */
    public function get_aspirasi_per_bulan() {
        // Mengganti 'tanggal_dibuat' dengan 'created_at' sesuai perbaikan sebelumnya
        $this->db->select("DATE_FORMAT(created_at, '%Y-%m') as bulan, COUNT(id) as total");
        $this->db->group_by('bulan');
        $this->db->order_by('bulan', 'asc');
        $query = $this->db->get('aspirasi');
        return $query->result_array();
    }
    
    // --- Metode Tambahan untuk Fitur Baru ---

    /**
     * Menghitung jumlah aspirasi berdasarkan status (diproses, selesai, etc.).
     * @return array Hasil query dengan status dan jumlahnya.
     */
    public function get_aspirasi_per_status() {
        $this->db->select('status, COUNT(id) as total');
        $this->db->group_by('status');
        $query = $this->db->get('aspirasi');
        return $query->result_array();
    }
    
    /**
     * Mengambil 5 aspirasi terbaru.
     * @return array Hasil query dengan judul dan tanggal.
     */
    public function get_latest_aspirasi($limit = 5) {
        $this->db->select('judul, created_at');
        $this->db->order_by('created_at', 'desc');
        $this->db->limit($limit);
        $query = $this->db->get('aspirasi');
        return $query->result_array();
    }
    
    /**
     * Menghitung jumlah pengguna yang terdaftar per bulan.
     * Asumsi: Kolom tanggal dibuat di tabel 'users' adalah 'created_at'.
     * @return array Hasil query dengan bulan dan jumlahnya.
     */
    public function get_users_per_bulan() {
        $this->db->select("DATE_FORMAT(created_at, '%Y-%m') as bulan, COUNT(id) as total");
        $this->db->group_by('bulan');
        $this->db->order_by('bulan', 'asc');
        $query = $this->db->get('users');
        return $query->result_array();
    }
    
    /**
     * Menghitung jumlah pengguna berdasarkan status (misalnya aktif, ditangguhkan).
     * @return array Hasil query dengan status dan jumlahnya.
     */
    public function get_users_per_status() {
        $this->db->select('status, COUNT(id) as total');
        $this->db->group_by('status');
        $query = $this->db->get('users');
        return $query->result_array();
    }

    /**
     * Mengambil 5 kategori aspirasi terpopuler.
     * @return array Hasil query dengan kategori dan jumlahnya.
     */
    public function get_top_kategori($limit = 5) {
        $this->db->select('kategori, COUNT(id) as total');
        $this->db->group_by('kategori');
        $this->db->order_by('total', 'desc');
        $this->db->limit($limit);
        $query = $this->db->get('aspirasi');
        return $query->result_array();
    }

    /**
     * Mengambil aspirasi terpopuler berdasarkan jumlah tanggapan.
     * Asumsi: ada tabel 'tanggapan' dengan kolom 'aspirasi_id'.
     * @return array Hasil query dengan judul aspirasi dan jumlah tanggapan.
     */
    public function get_aspirasi_terpopuler() {
        // Memastikan tabel 'tanggapan' ada
        $this->db->select('aspirasi.judul, COUNT(tanggapan.id) as total_interaksi');
        $this->db->from('aspirasi');
        $this->db->join('tanggapan', 'aspirasi.id = tanggapan.aspirasi_id', 'left');
        $this->db->group_by('aspirasi.id');
        $this->db->order_by('total_interaksi', 'desc');
        $this->db->limit(5);
        $query = $this->db->get();
        return $query->result_array();
    }
}