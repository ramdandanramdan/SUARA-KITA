<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->library('form_validation');
        $this->load->library('session');
        
        // Memuat helper untuk URL dan Form (Sudah ditambahkan)
        $this->load->helper('url');
        $this->load->helper('form');
    }

    public function register() {
        // Aturan validasi
        $this->form_validation->set_rules('nama', 'Nama', 'required');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[users.email]');
        $this->form_validation->set_rules('username', 'Username', 'required|is_unique[users.username]'); // Perubahan: Tambah validasi username
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');

        if ($this->form_validation->run() === FALSE) {
            $this->load->view('auth/register_form');
        } else {
            $data = array(
                'nama'      => $this->input->post('nama'),
                'email'     => $this->input->post('email'),
                'username'  => $this->input->post('username'), // Perubahan: Simpan username
                'password'  => password_hash($this->input->post('password'), PASSWORD_BCRYPT),
                'role'      => 'user'
            );
            $this->User_model->register($data);
            redirect('auth/login');
        }
    }

    public function login() {
        // Aturan validasi
        $this->form_validation->set_rules('username', 'Username', 'required'); // Perubahan: Login pakai username
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run() === FALSE) {
            $this->load->view('auth/login_form');
        } else {
            $username = $this->input->post('username'); // Perubahan: Ambil input username
            $password = $this->input->post('password');

            $user = $this->User_model->login($username, $password); // Perubahan: Kirim username ke model

            if ($user) {
                $userdata = array(
                    'id'    => $user->id,
                    'nama'  => $user->nama,
                    'email' => $user->email,
                    'username' => $user->username,
                    'role'  => $user->role,
                    'logged_in' => TRUE
                );
                $this->session->set_userdata($userdata);

                if ($user->role == 'admin') {
                    redirect('admin');
                } else {
                    redirect('user');
                }
            } else {
                $this->session->set_flashdata('error', 'Username atau password salah.');
                $this->load->view('auth/login_form');
            }
        }
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('auth/login');
    }
}