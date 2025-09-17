<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Memuat helper dan library
        $this->load->helper(['url', 'form']);
        $this->load->library('session');
        $this->load->library('form_validation'); 
        $this->load->library('upload'); // Memuat library upload

        // Memuat model yang dibutuhkan
        $this->load->model('Aspirasi_model');
        
        // Cek apakah pengguna sudah login dan role-nya adalah 'user'
        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') !== 'user') {
            redirect('auth/login');
        }
    }

    public function index() {
        $user_id = $this->session->userdata('id');
        // Menggunakan nama variabel yang konsisten dengan view
        $data['my_aspirasi'] = $this->Aspirasi_model->get_aspirasi_by_user_id($user_id);
        
        $this->load->view('user/user_dashboard', $data);
    }
    
    // Fungsi untuk menampilkan form pengiriman aspirasi
    public function submit_aspirasi() {
        $this->load->view('user/submit_aspirasi');
    }
    
    // Fungsi untuk memproses data form aspirasi
    public function submit_aspirasi_process() {
        // Aturan validasi untuk kolom baru dan yang sudah ada
        $this->form_validation->set_rules('judul', 'Judul Aspirasi', 'required|trim');
        $this->form_validation->set_rules('kategori', 'Kategori', 'required|trim');
        $this->form_validation->set_rules('sub_kategori', 'Detail Tujuan', 'required|trim');
        $this->form_validation->set_rules('sifat_aspirasi', 'Sifat Aspirasi', 'required|trim');
        $this->form_validation->set_rules('isi_pesan', 'Isi Aspirasi', 'required|trim');
        $this->form_validation->set_rules('lokasi_kejadian', 'Lokasi Kejadian', 'trim');
        $this->form_validation->set_rules('tanggal_kejadian', 'Tanggal Kejadian', 'trim');

        if ($this->form_validation->run() === FALSE) {
            // Jika validasi gagal, kembali ke halaman form
            $this->load->view('user/submit_aspirasi');
        } else {
            // Konfigurasi upload file
            $config['upload_path']   = './uploads/';
            $config['allowed_types'] = 'gif|jpg|jpeg|png|pdf';
            $config['max_size']      = 2048; // 2MB
            $config['encrypt_name']  = TRUE; // Enkripsi nama file

            $this->upload->initialize($config);
            $bukti_pendukung = '';

            // Lakukan proses upload
            if (!empty($_FILES['bukti_pendukung']['name'])) {
                if ($this->upload->do_upload('bukti_pendukung')) {
                    $upload_data = $this->upload->data();
                    $bukti_pendukung = $upload_data['file_name'];
                } else {
                    // Jika upload gagal, tambahkan error ke flashdata dan kembali ke form
                    $this->session->set_flashdata('error_upload', $this->upload->display_errors());
                    $this->load->view('user/submit_aspirasi');
                    return;
                }
            }
            
            // Simpan data ke database
            $data = array(
                'user_id'          => $this->session->userdata('id'),
                'judul'            => $this->input->post('judul'),
                'kategori'         => $this->input->post('kategori'),
                'sub_kategori'     => $this->input->post('sub_kategori'),
                'sifat_aspirasi'   => $this->input->post('sifat_aspirasi'),
                'isi_pesan'        => $this->input->post('isi_pesan'),
                'lokasi_kejadian'  => $this->input->post('lokasi_kejadian'),
                'tanggal_kejadian' => $this->input->post('tanggal_kejadian'),
                'bukti_pendukung'  => $bukti_pendukung, // Simpan nama file
                'status'           => 'menunggu'
            );
            
            $this->Aspirasi_model->submit_aspirasi($data);
            
            $this->session->set_flashdata('success', 'Aspirasi Anda berhasil dikirim.');
            redirect('user');
        }
    }
    
    // Fungsi untuk menampilkan detail aspirasi
    public function view_aspirasi($id) {
        // Memastikan aspirasi yang diakses adalah milik pengguna yang sedang login
        $user_id = $this->session->userdata('id');
        $data['aspirasi'] = $this->Aspirasi_model->get_aspirasi_by_id_and_user($id, $user_id);
        
        if (empty($data['aspirasi'])) {
            show_404(); // Tampilkan halaman 404 jika aspirasi tidak ditemukan atau bukan milik pengguna
        }
        
        $this->load->view('user/view_aspirasi', $data);
    }

    // Fungsi untuk menampilkan halaman statistik
    public function statistik() {
        $user_id = $this->session->userdata('id');

        // Mengambil semua data statistik dengan satu panggilan ke model
        $stats = $this->Aspirasi_model->get_user_aspirasi_stats($user_id);
        
        // Mengambil data untuk grafik dan daftar terbaru
        $data['aspirasi_kategori'] = $this->Aspirasi_model->get_aspirasi_counts_by_category($user_id);
        $data['aspirasi_terbaru']  = $this->Aspirasi_model->get_latest_aspirasi_by_user($user_id, 5);

        // Memecah data statistik dan menyimpannya ke variabel terpisah
        $data['total_aspirasi']    = $stats['total_aspirasi'];
        $data['aspirasi_diproses'] = $stats['aspirasi_diproses'];
        $data['aspirasi_selesai']  = $stats['aspirasi_selesai'];

        $this->load->view('user/user_stats', $data); // Memuat view statistik
    }
    
    /**
     * @brief Menampilkan halaman profil pengguna
     *
     * Metode ini mengambil data pengguna dan aspirasi mereka untuk ditampilkan di halaman profil.
     * Menggunakan `user_id` dari sesi untuk mengambil data yang relevan.
     */
    public function profile() {
        $user_id = $this->session->userdata('id');
        
        // Mengambil data pengguna dari model (asumsi Anda memiliki metode di model)
        // Jika tidak ada, Anda bisa mengambilnya dari sesi
        $this->load->model('Auth_model'); // Asumsi model Auth_model memiliki data pengguna
        $data['user_data'] = $this->Auth_model->get_user_by_id($user_id);
        
        // Mengambil riwayat aspirasi pengguna
        $data['my_aspirasi'] = $this->Aspirasi_model->get_aspirasi_by_user_id($user_id);

        $this->load->view('user/user_profile', $data);
    }

    // Fungsi baru untuk menampilkan halaman detail layanan publik
    public function layanan_detail($layanan) {
        // Anda dapat menambahkan logika di sini untuk memuat data spesifik layanan
        // Untuk saat ini, kita akan langsung memuat view dengan data layanan yang dikirimkan
        $data['layanan'] = $layanan;
        $this->load->view('user/layanan_detail', $data);
    }
}