<?php

namespace App\Controllers;

use CodeIgniter\Controller;

use App\Models\Akun_Model;

class LoginController extends Controller
{
    public function __construct()
    {
        // Memanggil model Akun_Model
        $this->AkunModel = new Akun_Model();
    }

    // Halaman login
    public function index()
    {
        return view('login'); // Menampilkan form login
    }

    // Proses login
    public function login_process()
    {
        // Mendapatkan data dari input form
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $model = new Akun_Model();
        // Memanggil login dengan dua argumen: email dan password
        $user = $model->login($email, $password);

        // Mengecek email dan password
        $user = $this->AkunModel->login($email, $password);
        if ($user && password_verify($password, $user['password'])) {
            // Set session dan redirect ke halaman beranda setelah berhasil login
            session()->set('user_id', $user['id']);
            session()->set('user_email', $user['email']);
            return redirect()->to(base_url('/'));
        } else {
            return redirect()->back()->with('error', 'Login gagal!');
        }
    }

    // Halaman logout
    public function logout()
    {
        // Hapus session
        session()->destroy();
        return redirect()->to(base_url('/'));
    }
}
