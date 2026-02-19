<?php

namespace App\Controllers;

use App\Models\BarangModel;
use App\Models\KategoriModel;

class Barang extends BaseController
{
    /**
     * Menampilkan halaman data barang
     * Mendukung fitur pencarian (search)
     */
    public function index()
    {
        $model = new BarangModel();
        $keyword = $this->request->getGet('keyword');

        // Jika ada keyword (pencarian)
        if ($keyword) {
            $barang = $model->db->table('barang')
                ->select('barang.*, kategori.nama_kategori')
                ->join('kategori', 'kategori.id_kategori = barang.id_kategori', 'left')
                ->like('barang.nama_barang', $keyword)
                ->orLike('barang.harga', $keyword)
                ->get()
                ->getResultArray();
        }
        // Jika tidak ada pencarian, tampilkan semua data
        else {
            $barang = $model->getBarangWithKategori();
        }

        return view('barang/index', [
            'barang' => $barang
        ]);
    }

    /**
     * Menampilkan form tambah barang
     * Data kategori dikirim untuk dropdown
     */
    public function create()
    {
        $kategoriModel = new KategoriModel();
        $data['kategori'] = $kategoriModel->findAll();

        return view('barang/create', $data);
    }

    /**
     * Menyimpan data barang baru
     */
    public function store()
    {
        $model = new BarangModel();

        $model->insert([
            'nama_barang' => $this->request->getPost('nama_barang'),
            'id_kategori' => $this->request->getPost('id_kategori'),
            'stok'        => $this->request->getPost('stok'),
            'harga'       => $this->request->getPost('harga'),
        ]);

        return redirect()->to(site_url('barang'));
    }

    /**
     * Menampilkan form edit barang berdasarkan ID
     */
    public function edit($id)
    {
        $model = new BarangModel();
        $kategoriModel = new KategoriModel();

        $data['barang']   = $model->find($id);
        $data['kategori'] = $kategoriModel->findAll();

        return view('barang/edit', $data);
    }

    /**
     * Memperbarui data barang
     */
    public function update($id)
    {
        $model = new BarangModel();

        $model->update($id, [
            'nama_barang' => $this->request->getPost('nama_barang'),
            'id_kategori' => $this->request->getPost('id_kategori'),
            'stok'        => $this->request->getPost('stok'),
            'harga'       => $this->request->getPost('harga'),
        ]);

        return redirect()->to(site_url('barang'));
    }

    /**
     * Menghapus data barang berdasarkan ID
     */
    public function delete($id)
    {
        $model = new BarangModel();
        $model->delete($id);

        return redirect()->to(site_url('barang'));
    }
}
