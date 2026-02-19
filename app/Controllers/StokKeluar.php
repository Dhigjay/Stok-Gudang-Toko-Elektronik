<?php

namespace App\Controllers;

use App\Models\StokKeluarModel;
use App\Models\BarangModel;

class StokKeluar extends BaseController
{
    /**
     * Menampilkan data stok keluar dan form input
     */
    public function index()
    {
        $stokModel = new StokKeluarModel();
        $barangModel = new BarangModel();

        // Mengambil data stok keluar + nama barang
        $data['stok_keluar'] = $stokModel
            ->select('stok_keluar.*, barang.nama_barang')
            ->join('barang', 'barang.id_barang = stok_keluar.id_barang')
            ->orderBy('stok_keluar.id_keluar', 'DESC')
            ->findAll();

        // Data barang untuk dropdown
        $data['barang'] = $barangModel->findAll();

        return view('stok_keluar/index', $data);
    }

    /**
     * Menyimpan data stok keluar dan mengurangi stok barang
     */
    public function store()
    {
        $stokModel = new StokKeluarModel();
        $barangModel = new BarangModel();

        $id_barang = $this->request->getPost('id_barang');
        $jumlah    = (int) $this->request->getPost('jumlah');
        $tanggal   = $this->request->getPost('tanggal');
        $ket       = $this->request->getPost('keterangan');

        $barang = $barangModel->find($id_barang);

        // Validasi: stok tidak boleh minus
        if ($jumlah > $barang['stok']) {
            return redirect()->back()->with('error', 'Stok tidak mencukupi!');
        }

        // Simpan ke tabel stok_keluar
        $stokModel->insert([
            'id_barang'  => $id_barang,
            'jumlah'     => $jumlah,
            'tanggal'    => $tanggal,
            'keterangan' => $ket,
        ]);

        // Update stok barang (dikurangi)
        $barangModel->update($id_barang, [
            'stok' => $barang['stok'] - $jumlah
        ]);

        return redirect()->to(site_url('stok-keluar'));
    }
}
