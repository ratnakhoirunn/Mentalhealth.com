<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class BerandaController extends BaseController
{
    public function index()
    {
        // Cek apakah user sudah login
        $isLoggedIn = session()->has('user_id');

        // Ambil data pengguna jika sudah login
        $userData = [];
        if ($isLoggedIn) {
            $userData = [
                'id' => session()->get('user_id'),
                'email' => session()->get('user_email'),
            ];
        }

        // Kirim data ke view
        echo view('layout/header', ['isLoggedIn' => $isLoggedIn, 'userData' => $userData]);
        echo view('home/Beranda');
        echo view('layout/footer');
    }

    public function logout()
    {
        // Hapus semua data di session
        session()->destroy();

        // Redirect ke halaman beranda
        return redirect()->to(base_url('/'));
    }
}
