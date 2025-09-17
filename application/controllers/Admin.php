<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper(['url', 'form']);
        $this->load->library('session');
        $this->load->model('Aspirasi_model');
        $this->load->model('User_model');
        $this->load->model('Laporan_model'); // Pastikan model ini sudah dimuat
        $this->load->library('form_validation');
        
        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') !== 'admin') {
            redirect('auth/login');
        }
    }

    public function index() {
        // Ambil data statistik dari model
        $data['total_aspirasi'] = $this->Aspirasi_model->count_all_aspirasi();
        $data['aspirasi_diproses'] = $this->Aspirasi_model->count_aspirasi_by_status('diproses');
        $data['aspirasi_selesai'] = $this->Aspirasi_model->count_aspirasi_by_status('selesai');
        $data['total_pengguna'] = $this->User_model->count_all_users(); 

        // Ambil daftar aspirasi terbaru untuk tabel
        $data['all_aspirasi'] = $this->Aspirasi_model->get_all_aspirasi();
        
        $this->load->view('admin/admin_dashboard', $data);
    }
    
    // Fungsi untuk halaman manajemen aspirasi
    public function manajemen_aspirasi() {
        $data['all_aspirasi'] = $this->Aspirasi_model->get_all_aspirasi();
        $this->load->view('admin/manajemen_aspirasi', $data);
    }

    // Fungsi untuk manajemen pengguna
    public function manajemen_pengguna() {
        // Mengambil semua data pengguna dari model
        $data['all_users'] = $this->User_model->get_all_users();
        
        // Memuat tampilan manajemen pengguna dan mengirimkan data
        $this->load->view('admin/manajemen_pengguna', $data);
    }

    // FUNGSI BARU: Manajemen Laporan
    public function manajemen_laporan() {
        // Mengambil data untuk laporan dari model
        $data['laporan_kategori'] = $this->Laporan_model->get_aspirasi_per_kategori();
        $data['laporan_bulan'] = $this->Laporan_model->get_aspirasi_per_bulan();
        
        // --- Tambahan untuk 10 Fitur Baru ---
        $data['laporan_status'] = $this->Laporan_model->get_aspirasi_per_status();
        $data['latest_aspirasi'] = $this->Laporan_model->get_latest_aspirasi();
        $data['users_per_bulan'] = $this->Laporan_model->get_users_per_bulan();
        $data['users_per_status'] = $this->Laporan_model->get_users_per_status();
        $data['top_kategori'] = $this->Laporan_model->get_top_kategori();
        
        // Panggil metode ini jika Anda memiliki tabel 'tanggapan'
        // Jika tidak, Anda bisa menghapus baris ini untuk menghindari error
        $data['aspirasi_terpopuler'] = $this->Laporan_model->get_aspirasi_terpopuler();
        // --- Akhir Tambahan ---
        
        // Mengirimkan data ke tampilan laporan
        $this->load->view('admin/manajemen_laporan', $data);
    }

    public function view_aspirasi($id) {
        $data['aspirasi'] = $this->Aspirasi_model->get_aspirasi_by_id($id);
        
        if (empty($data['aspirasi'])) {
            show_404();
        }
        
        $this->load->view('admin/aspirasi_detail', $data);
    }

    public function update_aspirasi_data() {
        $this->form_validation->set_rules('id', 'ID Aspirasi', 'required');
        $this->form_validation->set_rules('judul', 'Judul', 'required');
        $this->form_validation->set_rules('isi_pesan', 'Isi Pesan', 'required');
        $this->form_validation->set_rules('kategori', 'Kategori', 'required');
        $this->form_validation->set_rules('status', 'Status', 'required');

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', 'Gagal memperbarui data. Pastikan semua kolom terisi.');
            redirect('admin/view_aspirasi/' . $this->input->post('id'));
        } else {
            $id = $this->input->post('id');
            $data = array(
                'judul' => $this->input->post('judul'),
                'isi_pesan' => $this->input->post('isi_pesan'),
                'kategori' => $this->input->post('kategori'),
                'status' => $this->input->post('status')
            );
            $this->Aspirasi_model->update_aspirasi($id, $data);
            $this->session->set_flashdata('success', 'Data aspirasi berhasil diperbarui.');
            redirect('admin/view_aspirasi/' . $id);
        }
    }

    public function delete_aspirasi($id) {
        $this->Aspirasi_model->delete_aspirasi($id);
        $this->session->set_flashdata('success', 'Aspirasi berhasil dihapus.');
        redirect('admin');
    }
}