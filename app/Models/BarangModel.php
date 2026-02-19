<?php

namespace App\Models;

use CodeIgniter\Model;

class BarangModel extends Model
{
    protected $table      = 'barang';
    protected $primaryKey = 'id_barang';

    protected $allowedFields = [
        'nama_barang',
        'id_kategori',
        'stok',
        'harga'
    ];

    protected $useTimestamps = true;

    /**
     * Mengambil seluruh data barang beserta nama kategorinya
     * Digunakan pada halaman /barang
     */
    public function getBarangWithKategori()
    {
        return $this->db->table('barang')
            ->select('barang.*, kategori.nama_kategori')
            ->join('kategori', 'kategori.id_kategori = barang.id_kategori', 'left')
            ->orderBy('barang.id_barang', 'DESC')
            ->get()
            ->getResultArray();
    }

    /**
     * Mengambil data barang + kategori berdasarkan keyword (search)
     */
    public function searchBarangWithKategori($keyword)
    {
        return $this->db->table('barang')
            ->select('barang.*, kategori.nama_kategori')
            ->join('kategori', 'kategori.id_kategori = barang.id_kategori', 'left')
            ->groupStart()
                ->like('barang.nama_barang', $keyword)
                ->orLike('barang.harga', $keyword)
            ->groupEnd()
            ->orderBy('barang.id_barang', 'DESC')
            ->get()
            ->getResultArray();
    }
}
