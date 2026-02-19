<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    /**
     * Menampilkan halaman login
     */
    public function index()
    {
        return view('auth/login');
    }

    /**
     * Memproses login user
     * Mengecek username dan password ke database
     */
    public function process()
    {
        $model = new \App\Models\UserModel();

        // Mengambil input dari form login
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        // Mencari user berdasarkan username
        $user = $model->where('username', $username)->first();

        // Jika user ditemukan dan password cocok
        if ($user && password_verify($password, $user['password'])) {
            // Menyimpan data user ke dalam session
            session()->set([
                'id_user'   => $user['id_user'],
                'username'  => $user['username'],
                'role'      => $user['role'],
                'logged_in' => true
            ]);

            // Redirect ke halaman home
            return redirect()->to(site_url('/'));
        }

        // Jika gagal login, kembali ke halaman login dengan pesan error
        return redirect()->back()->with('error', 'Username atau Password salah');
    }

    /**
     * Logout user dan menghapus session
     */
    public function logout()
    {
        session()->destroy();
        return redirect()->to(site_url('login'));
    }
}
