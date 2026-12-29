<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kategori extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('user_id')) {
            redirect('auth');
        }
        $this->load->model('KategoriModel');
        $this->form_validation->set_message(val_message_id());
    }

    public function index()
    {
        $data['title']    = 'Kategori';
        $data['kategori'] = $this->KategoriModel->get_all_with_count();

        $this->load->view('layout/header', $data);
        $this->load->view('kategori/index', $data);
        $this->load->view('layout/footer', $data);
    }

    public function create()
    {
        $this->form_validation->set_rules('kategori_name', 'Nama Kategori',
            'required|min_length[3]|max_length[50]|is_unique[kategori.kategori_name]');
        $this->form_validation->set_rules('kategori_keterangan', 'Keterangan', 'max_length[255]');

        if ($this->form_validation->run() === FALSE) {
            $data['title'] = 'Tambah Kategori';
            $data['row']   = NULL;
            $this->load->view('layout/header', $data);
            $this->load->view('kategori/form', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $this->KategoriModel->insert([
                'kategori_name'       => $this->input->post('kategori_name'),
                'kategori_keterangan' => $this->input->post('kategori_keterangan')
            ]);
            $this->session->set_flashdata('success', 'Kategori berhasil ditambahkan.');
            redirect('kategori');
        }
    }

    public function edit($id)
    {
        $row = $this->KategoriModel->get($id);
        if (!$row) show_404();

        $rules = 'required|min_length[3]|max_length[50]';
        if ($this->input->post('kategori_name') && $this->input->post('kategori_name') !== $row->kategori_name) {
            $rules .= '|is_unique[kategori.kategori_name]';
        }
        $this->form_validation->set_rules('kategori_name', 'Nama Kategori', $rules);
        $this->form_validation->set_rules('kategori_keterangan', 'Keterangan', 'max_length[255]');

        if ($this->form_validation->run() === FALSE) {
            $data['title'] = 'Ubah Kategori';
            $data['row']   = $row;
            $this->load->view('layout/header', $data);
            $this->load->view('kategori/form', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $this->KategoriModel->update($id, [
                'kategori_name'       => $this->input->post('kategori_name'),
                'kategori_keterangan' => $this->input->post('kategori_keterangan')
            ]);
            $this->session->set_flashdata('success', 'Kategori berhasil diubah.');
            redirect('kategori');
        }
    }

    public function delete($id)
    {
        if ($this->input->method() !== 'post') {
            show_404();
        }

        $row = $this->KategoriModel->get($id);
        if (!$row) show_404();

        $jumlah = $this->KategoriModel->count_produk($id);
        if ($jumlah > 0) {
            $this->session->set_flashdata('error', "Kategori masih dipakai {$jumlah} produk.");
            redirect('kategori');
        }

        $this->KategoriModel->delete($id);
        $this->session->set_flashdata('success', 'Kategori berhasil dihapus.');
        redirect('kategori');
    }
}