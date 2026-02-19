<?php

namespace App\Controllers;

use App\Models\StokMasukModel;
use App\Models\BarangModel;

class StokMasuk extends BaseController
{
    /**
     * Menampilkan data stok masuk dan form input
     */
    public function index()
    {
        $stokModel = new StokMasukModel();
        $barangModel = new BarangModel();

        // Mengambil data stok masuk + nama barang
        $data['stok_masuk'] = $stokModel
            ->select('stok_masuk.*, barang.nama_barang')
            ->join('barang', 'barang.id_barang = stok_masuk.id_barang')
            ->orderBy('stok_masuk.id_masuk', 'DESC')
            ->findAll();

        // Data barang untuk dropdown
        $data['barang'] = $barangModel->findAll();

        return view('stok_masuk/index', $data);
    }

    /**
     * Menyimpan data stok masuk dan menambah stok barang
     */
    public function store()
    {
        $stokModel = new StokMasukModel();
        $barangModel = new BarangModel();

        $id_barang = $this->request->getPost('id_barang');
        $jumlah    = (int) $this->request->getPost('jumlah');
        $tanggal   = $this->request->getPost('tanggal');
        $ket       = $this->request->getPost('keterangan');

        // Simpan ke tabel stok_masuk
        $stokModel->insert([
            'id_barang'  => $id_barang,
            'jumlah'     => $jumlah,
            'tanggal'    => $tanggal,
            'keterangan' => $ket,
        ]);

        // Ambil stok lama
        $barang = $barangModel->find($id_barang);

        // Update stok barang (ditambah)
        $barangModel->update($id_barang, [
            'stok' => $barang['stok'] + $jumlah
        ]);

        return redirect()->to(site_url('stok-masuk'));
    }
}
