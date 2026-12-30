<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class KategoriModel extends CI_Model
{
    public function get_all_with_count()
    {
        $this->db->select('k.*, COUNT(p.produk_id) AS jumlah_produk');
        $this->db->from('kategori k');
        $this->db->join('produk p', 'p.kategori_id = k.kategori_id', 'left');
        $this->db->group_by('k.kategori_id');
        $this->db->order_by('k.kategori_id', 'ASC');
        return $this->db->get()->result();
    }

    public function get($id)
    {
        return $this->db->get_where('kategori', ['kategori_id' => $id])->row();
    }

    public function insert($data)
    {
        return $this->db->insert('kategori', $data);
    }

    public function update($id, $data)
    {
        $this->db->where('kategori_id', $id);
        return $this->db->update('kategori', $data);
    }

    public function delete($id)
    {
        return $this->db->delete('kategori', ['kategori_id' => $id]);
    }

    public function count_produk($id)
    {
        return $this->db->where('kategori_id', $id)->count_all_results('produk');
    }
}