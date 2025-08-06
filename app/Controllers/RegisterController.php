<?php

namespace App\Controllers;

use App\Models\Akun_Model;
use CodeIgniter\Controller;

class RegisterController extends Controller
{
    protected $akunModel;

    public function __construct()
    {
        $this->akunModel = new Akun_Model();
    }

    public function index()
    {
        return view('register');
    }

    public function register_process()
    {
        // Validasi input
        $rules = [
            'nama'     => 'required|min_length[3]|max_length[50]',
            'kota'     => 'required',
            'alamat'   => 'required|max_length[255]',
            'email'    => 'required|valid_email|is_unique[akun_konsumen.email]',
            'password' => 'required|min_length[6]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Masukkan data ke database
        $this->akunModel->insert([
            'nama'     => $this->request->getPost('nama'),
            'kota'     => $this->request->getPost('kota'),
            'alamat'   => $this->request->getPost('alamat'),
            'email'    => $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT)
        ]);

        return redirect()->to(base_url('/login'))->with('success', 'Akun berhasil dibuat! Silakan login.');
    }
}
