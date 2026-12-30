<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//http://localhost/pweb-25010110081/
class Produk extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        // Muat semua dependensi secara eksplisit
        $this->load->library('session');
        $this->load->library('form_validation');
        $this->load->library('upload');
        $this->load->helper(['url', 'form', 'html', 'file', 'val']);

        // Proteksi halaman
        if (!$this->session->userdata('user_id')) {
            redirect('auth');
        }

        $this->load->model(['ProdukModel', 'KategoriModel']);

        if (function_exists('val_message_id')) {
            $this->form_validation->set_message(val_message_id());
        }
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
        if (!$row) {
            show_404();
        }

        $data['title'] = 'Detail Produk';
        $data['row']   = $row;

        $this->load->view('layout/header', $data);
        $this->load->view('produk/detail', $data);
        $this->load->view('layout/footer', $data);
    }

    private function _rules($old = NULL)
    {
        $kode_rule = 'required|alpha_numeric|max_length[10]';

        if (!$old || ($this->input->post('produk_kode') !== NULL && $this->input->post('produk_kode') !== $old->produk_kode)) {
            $kode_rule .= '|is_unique[produk.produk_kode]';
        }

        $this->form_validation->set_rules('produk_kode', 'Kode Produk', $kode_rule);
        $this->form_validation->set_rules('produk_name', 'Nama Produk', 'required|min_length[3]|max_length[100]');

        $kategori = $this->KategoriModel->get_all_with_count();
        $ids = array_map(function ($k) {
            return $k->kategori_id;
        }, $kategori);

        $this->form_validation->set_rules(
            'kategori_id',
            'Kategori',
            'required|in_list[' . implode(',', $ids) . ']'
        );

        $this->form_validation->set_rules('produk_harga', 'Harga', 'required|integer|greater_than[0]');
        $this->form_validation->set_rules('produk_stok', 'Stok', 'required|integer|greater_than_equal_to[0]');
        $this->form_validation->set_rules('produk_kondisi', 'Kondisi', 'required|in_list[baru,bekas]');
        $this->form_validation->set_rules('produk_deskripsi', 'Deskripsi', 'max_length[5000]');
        $this->form_validation->set_rules('produk_status', 'Status', 'required|in_list[0,1]');
    }

    public function create()
    {
        $this->_rules();
        $upload_error = NULL;

        if ($this->form_validation->run() === FALSE) {
            $this->_render_form(NULL, $upload_error);
        } else {
            $gambar = NULL;
            $upload = $this->_upload();

            if ($upload['status']) {
                $gambar = $upload['file'];
            } elseif ($upload['error']) {
                $upload_error = $upload['error'];
                $this->_render_form(NULL, $upload_error);
                return;
            }

            $this->ProdukModel->insert([
                'kategori_id'      => $this->input->post('kategori_id'),
                'produk_kode'      => $this->input->post('produk_kode', TRUE),
                'produk_name'      => $this->input->post('produk_name', TRUE),
                'produk_harga'     => (int) $this->input->post('produk_harga'),
                'produk_stok'      => (int) $this->input->post('produk_stok'),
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
        if (!$row) {
            show_404();
        }

        $this->_rules($row);
        $upload_error = NULL;

        if ($this->form_validation->run() === FALSE) {
            $this->_render_form($row, $upload_error);
        } else {
            $gambar = $row->produk_gambar;
            $upload = $this->_upload();

            if ($upload['status']) {
                // Hapus gambar lama jika ada dan bukan default
                if (!empty($row->produk_gambar) && $row->produk_gambar !== 'default.png') {
                    $old_path = FCPATH . 'assets/img/produk/' . $row->produk_gambar;
                    if (file_exists($old_path)) {
                        @unlink($old_path);
                    }
                }
                $gambar = $upload['file'];
            } elseif ($upload['error']) {
                $upload_error = $upload['error'];
                $this->_render_form($row, $upload_error);
                return;
            }

            $this->ProdukModel->update($id, [
                'kategori_id'      => $this->input->post('kategori_id'),
                'produk_kode'      => $this->input->post('produk_kode', TRUE),
                'produk_name'      => $this->input->post('produk_name', TRUE),
                'produk_harga'     => (int) $this->input->post('produk_harga'),
                'produk_stok'      => (int) $this->input->post('produk_stok'),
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
        if ($this->input->method() !== 'post') {
            show_404();
        }

        $row = $this->ProdukModel->get($id);
        if (!$row) {
            show_404();
        }

        if (!empty($row->produk_gambar) && $row->produk_gambar !== 'default.png') {
            $path = FCPATH . 'assets/img/produk/' . $row->produk_gambar;
            if (file_exists($path)) {
                @unlink($path);
            }
        }

        $this->ProdukModel->delete($id);
        $this->session->set_flashdata('success', 'Produk berhasil dihapus.');
        redirect('produk');
    }

    private function _render_form($row = NULL, $upload_error = NULL)
    {
        $data['title']        = $row ? 'Ubah Produk' : 'Tambah Produk';
        $data['row']          = $row;
        $data['kategori']     = $this->KategoriModel->get_all_with_count();
        $data['upload_error'] = $upload_error;

        $this->load->view('layout/header', $data);
        $this->load->view('produk/form', $data);
        $this->load->view('layout/footer', $data);
    }

    /**
     * Upload gambar produk menggunakan FCPATH (path absolut)
     * dan otomatis membuat folder jika belum ada.
     */
    private function _upload()
    {
        if (empty($_FILES['produk_gambar']['name'])) {
            return ['status' => FALSE, 'file' => NULL, 'error' => NULL];
        }

        // Path absolut: C:\xampp\htdocs\pweb-25010110081\assets\img\produk\
        $upload_path = FCPATH . 'assets' . DIRECTORY_SEPARATOR . 'img' . DIRECTORY_SEPARATOR . 'produk' . DIRECTORY_SEPARATOR;

        // Buat folder otomatis jika belum ada
        if (!is_dir($upload_path)) {
            @mkdir($upload_path, 0777, true);
        }

        // Cek apakah folder benar-benar ada dan bisa ditulis
        if (!is_dir($upload_path) || !is_writable($upload_path)) {
            return [
                'status' => FALSE,
                'file'   => NULL,
                'error'  => 'Folder upload tidak ditemukan atau tidak bisa ditulis: ' . $upload_path
            ];
        }

        $config = [
            'upload_path'   => $upload_path,
            'allowed_types' => 'jpg|jpeg|png',
            'max_size'      => 2048, // 2 MB
            'encrypt_name'  => TRUE,
            'remove_spaces' => TRUE
        ];

        // Reset konfigurasi upload library
        $this->upload->initialize($config, TRUE);

        if (!$this->upload->do_upload('produk_gambar')) {
            return [
                'status' => FALSE,
                'file'   => NULL,
                'error'  => strip_tags($this->upload->display_errors())
            ];
        }

        $upload_data = $this->upload->data();

        return [
            'status' => TRUE,
            'file'   => $upload_data['file_name'],
            'error'  => NULL
        ];
    }
}