<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('UserModel');
    }

    public function index()
    {
        if ($this->session->userdata('user_id')) {
            redirect('kategori');
        }
        $this->load->view('auth/login');
    }

    public function login()
    {
        if ($this->input->method() !== 'post') {
            redirect('auth');
        }

        $email = $this->input->post('user_email');
        $pass  = $this->input->post('user_password');

        $user = $this->UserModel->get_by_email($email);

        if ($user && password_verify($pass, $user->user_password)) {
            $this->session->sess_regenerate(TRUE);
            $this->session->set_userdata([
                'user_id'   => $user->user_id,
                'user_name' => $user->user_name
            ]);
            redirect('kategori');
        }

        $this->session->set_flashdata('error', 'Email atau password salah.');
        redirect('auth');
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('auth');
    }
}