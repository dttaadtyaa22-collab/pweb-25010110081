<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Produk extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('user_id')) redirect('auth');
        $this->load->model(['ProdukModel', 'KategoriModel']);
        $this->form_validation->set_message(val_message_id());
    }

    public function index()
    {
        $data['title']  = 'Produk';
        $data['produk'] = $this->ProdukModel->get_all_with_kategori();
        $this->load->view('layout/header', $data);
        $this->load->view('produk/index', $data);
        $this->load->view('layout/footer', $data);
    }

    public function detail($id)
    {
        $row = $this->ProdukModel->get_with_kategori($id);
        if (!$row) show_404();
        $data['title'] = 'Detail Produk';
        $data['row']   = $row;
        $this->load->view('layout/header', $data);
        $this->load->view('produk/detail', $data);
        $this->load->view('layout/footer', $data);
    }

    private function _rules($old = NULL)
    {
        $kode_rule = 'required|alpha_numeric|max_length[10]';
        if (!$old || ($this->input->post('produk_kode') && $this->input->post('produk_kode') !== $old->produk_kode)) {
            $kode_rule .= '|is_unique[produk.produk_kode]';
        }
        $this->form_validation->set_rules('produk_kode', 'Kode Produk', $kode_rule);
        $this->form_validation->set_rules('produk_name', 'Nama Produk', 'required|min_length[3]|max_length[100]');

        $ids = array_column($this->KategoriModel->get_all_with_count(), 'kategori_id');
        $this->form_validation->set_rules('kategori_id', 'Kategori',
            'required|in_list[' . implode(',', $ids) . ']');

        $this->form_validation->set_rules('produk_harga', 'Harga', 'required|integer|greater_than[0]');
        $this->form_validation->set_rules('produk_stok', 'Stok', 'required|integer|greater_than_equal_to[0]');
        $this->form_validation->set_rules('produk_kondisi', 'Kondisi', 'required|in_list[baru,bekas]');
        $this->form_validation->set_rules('produk_deskripsi', 'Deskripsi', 'max_length[5000]');
        $this->form_validation->set_rules('produk_status', 'Status', 'required|in_list[0,1]');
    }

    public function create()
    {
        $this->_rules();

        if ($this->form_validation->run() === FALSE) {
            $data['title']    = 'Tambah Produk';
            $data['row']      = NULL;
            $data['kategori'] = $this->KategoriModel->get_all_with_count();
            $this->load->view('layout/header', $data);
            $this->load->view('produk/form', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $gambar = NULL;
            $upload = $this->_upload();
            if ($upload['status']) {
                $gambar = $upload['file'];
            } elseif ($upload['error']) {
                $this->session->set_flashdata('error', $upload['error']);
                redirect('produk/create');
            }

            $this->ProdukModel->insert([
                'kategori_id'      => $this->input->post('kategori_id'),
                'produk_kode'      => $this->input->post('produk_kode'),
                'produk_name'      => $this->input->post('produk_name'),
                'produk_harga'     => $this->input->post('produk_harga'),
                'produk_stok'      => $this->input->post('produk_stok'),
                'produk_kondisi'   => $this->input->post('produk_kondisi'),
                'produk_deskripsi' => $this->input->post('produk_deskripsi'),
                'produk_gambar'    => $gambar,
                'produk_status'    => (int) $this->input->post('produk_status')
            ]);
            $this->session->set_flashdata('success', 'Produk berhasil ditambahkan.');
            redirect('produk');
        }
    }

    public function edit($id)
    {
        $row = $this->ProdukModel->get($id);
        if (!$row) show_404();

        $this->_rules($row);

        if ($this->form_validation->run() === FALSE) {
            $data['title']    = 'Ubah Produk';
            $data['row']      = $row;
            $data['kategori'] = $this->KategoriModel->get_all_with_count();
            $this->load->view('layout/header', $data);
            $this->load->view('produk/form', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $gambar = $row->produk_gambar;
            $upload = $this->_upload();
            if ($upload['status']) {
                if ($row->produk_gambar && file_exists(FCPATH . 'assets/img/produk/' . $row->produk_gambar)) {
                    @unlink(FCPATH . 'assets/img/produk/' . $row->produk_gambar);
                }
                $gambar = $upload['file'];
            } elseif ($upload['error']) {
                $this->session->set_flashdata('error', $upload['error']);
                redirect('produk/edit/' . $id);
            }

            $this->ProdukModel->update($id, [
                'kategori_id'      => $this->input->post('kategori_id'),
                'produk_kode'      => $this->input->post('produk_kode'),
                'produk_name'      => $this->input->post('produk_name'),
                'produk_harga'     => $this->input->post('produk_harga'),
                'produk_stok'      => $this->input->post('produk_stok'),
                'produk_kondisi'   => $this->input->post('produk_kondisi'),
                'produk_deskripsi' => $this->input->post('produk_deskripsi'),
                'produk_gambar'    => $gambar,
                'produk_status'    => (int) $this->input->post('produk_status')
            ]);
            $this->session->set_flashdata('success', 'Produk berhasil diubah.');
            redirect('produk');
        }
    }

    public function delete($id)
    {
        if ($this->input->method() !== 'post') show_404();

        $row = $this->ProdukModel->get($id);
        if (!$row) show_404();

        if ($row->produk_gambar && file_exists(FCPATH . 'assets/img/produk/' . $row->produk_gambar)) {
            @unlink(FCPATH . 'assets/img/produk/' . $row->produk_gambar);
        }

        $this->ProdukModel->delete($id);
        $this->session->set_flashdata('success', 'Produk berhasil dihapus.');
        redirect('produk');
    }

    private function _upload()
    {
        if (empty($_FILES['produk_gambar']['name'])) {
            return ['status' => FALSE, 'file' => NULL, 'error' => NULL];
        }

        $config = [
            'upload_path'   => './assets/img/produk/',
            'allowed_types' => 'jpg|jpeg|png',
            'max_size'      => 2048,
            'encrypt_name'  => TRUE
        ];
        $this->load->library('upload', $config);

        if (!$this->upload->do_upload('produk_gambar')) {
            return ['status' => FALSE, 'file' => NULL, 'error' => strip_tags($this->upload->display_errors())];
        }
        return ['status' => TRUE, 'file' => $this->upload->data('file_name'), 'error' => NULL];
    }
}