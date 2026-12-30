<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class ProdukModel extends CI_Model
{
    public function get_all_with_kategori()
    {
        $this->db->select('p.*, k.kategori_name');
        $this->db->from('produk p');
        $this->db->join('kategori k', 'k.kategori_id = p.kategori_id', 'left');
        $this->db->order_by('p.produk_id', 'ASC');
        return $this->db->get()->result();
    }

    public function get_with_kategori($id)
    {
        $this->db->select('p.*, k.kategori_name');
        $this->db->from('produk p');
        $this->db->join('kategori k', 'k.kategori_id = p.kategori_id', 'left');
        $this->db->where('p.produk_id', $id);
        return $this->db->get()->row();
    }

    public function get($id)
    {
        return $this->db->get_where('produk', ['produk_id' => $id])->row();
    }

    public function insert($data)
    {
        return $this->db->insert('produk', $data);
    }

    public function update($id, $data)
    {
        $this->db->where('produk_id', $id);
        return $this->db->update('produk', $data);
    }

    public function delete($id)
    {
        return $this->db->delete('produk', ['produk_id' => $id]);
    }
}