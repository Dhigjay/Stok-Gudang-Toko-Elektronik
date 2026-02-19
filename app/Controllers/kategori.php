<?php

namespace App\Controllers;

use App\Models\KategoriModel;

class Kategori extends BaseController
{
    /**
     * Menampilkan halaman data kategori
     * Mengambil seluruh data kategori dari database
     */
    public function index()
    {
        $model = new KategoriModel();
        $data['kategori'] = $model->findAll();

        // Mengirim data kategori ke view
        return view('kategori/index', $data);
    }

    /**
     * Menampilkan form tambah kategori
     */
    public function create()
    {
        return view('kategori/create');
    }

    /**
     * Menyimpan data kategori baru ke database
     */
    public function store()
    {
        $model = new KategoriModel();

        // Mengambil input dari form dan menyimpannya ke database
        $model->insert([
            'nama_kategori' => $this->request->getPost('nama_kategori'),
        ]);

        // Setelah berhasil, kembali ke halaman kategori
        return redirect()->to(site_url('kategori'));
    }

    /**
     * Menampilkan form edit kategori berdasarkan ID
     */
    public function edit($id)
    {
        $model = new KategoriModel();
        $data['kategori'] = $model->find($id);

        return view('kategori/edit', $data);
    }

    /**
     * Memperbarui data kategori berdasarkan ID
     */
    public function update($id)
    {
        $model = new KategoriModel();

        $model->update($id, [
            'nama_kategori' => $this->request->getPost('nama_kategori'),
        ]);

        return redirect()->to(site_url('kategori'));
    }

    /**
     * Menghapus data kategori berdasarkan ID
     */
    public function delete($id)
    {
        $model = new KategoriModel();
        $model->delete($id);

        return redirect()->to(site_url('kategori'));
    }
}
