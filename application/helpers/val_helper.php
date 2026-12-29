<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('val_message_id')) {
    function val_message_id()
    {
        return array(
            'required'              => 'Kolom {field} wajib diisi.',
            'min_length'            => 'Kolom {field} minimal {param} karakter.',
            'max_length'            => 'Kolom {field} maksimal {param} karakter.',
            'is_unique'             => 'Kolom {field} sudah digunakan.',
            'alpha_numeric'         => 'Kolom {field} hanya boleh huruf dan angka.',
            'integer'               => 'Kolom {field} harus berupa bilangan bulat.',
            'greater_than'          => 'Kolom {field} harus lebih besar dari {param}.',
            'greater_than_equal_to' => 'Kolom {field} harus lebih besar atau sama dengan {param}.',
            'in_list'               => 'Kolom {field} tidak valid.',
            'upload'                => 'Upload gagal.'
        );
    }
}

if (!function_exists('rupiah')) {
    function rupiah($angka)
    {
        return 'Rp ' . number_format((int) $angka, 0, ',', '.');
    }
}

if (!function_exists('gambar_url')) {
    function gambar_url($nama)
    {
        if ($nama && file_exists(FCPATH . 'assets/img/produk/' . $nama)) {
            return base_url('assets/img/produk/' . $nama);
        }
        return base_url('assets/img/produk/default.png');
    }
}